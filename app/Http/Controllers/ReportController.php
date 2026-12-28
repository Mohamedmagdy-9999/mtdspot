<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Coupon;
use App\Models\Log;
use App\Models\Product;
use App\Models\Slider;
use App\Models\Supplier;
use App\Models\SupportChat;
use App\Models\User;
use App\Models\UserPurchase;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Admin dashboard and reports. Read only.
 * Money figures come from the totals saved on each order; shipping is not part of them.
 */
class ReportController extends Controller
{
    const TYPES = [
        'sales'      => 'fa-line-chart',
        'products'   => 'fa-cube',
        'categories' => 'fa-th-large',
        'inventory'  => 'fa-archive',
        'customers'  => 'fa-users',
        'suppliers'  => 'fa-truck',
        'locations'  => 'fa-map-marker',
        'coupons'    => 'fa-ticket',
        'offers'     => 'fa-picture-o',
        'carts'      => 'fa-shopping-basket',
        'reviews'    => 'fa-star',
        'messages'   => 'fa-comments',
        'activity'   => 'fa-history',
    ];

    // Reports that show the situation now, so dates do not apply
    const UNDATED = ['inventory', 'carts'];

    const PRESETS = ['today', '7_days', '30_days', 'this_month', 'last_month', 'this_year', 'all_time'];

    // At or below this many pieces a product counts as low on stock
    const LOW_STOCK = 5;

    /* ---------------------------------------------------------------- Dashboard */

    public function dashboard()
    {
        $orders = UserPurchase::with('user', 'details.product.category')->latest()->get();

        $now = now();
        $recent = $this->between($orders, $now->copy()->subDays(29)->startOfDay(), $now);
        $before = $this->between($orders, $now->copy()->subDays(59)->startOfDay(), $now->copy()->subDays(30)->endOfDay());
        $today = $this->between($orders, $now->copy()->startOfDay(), $now);
        $yesterday = $this->between($orders, $now->copy()->subDay()->startOfDay(), $now->copy()->subDay()->endOfDay());

        $users = User::get(['id', 'created_at']);
        $newUsers = $users->filter(function ($u) use ($now) {
            return $u->created_at && $u->created_at >= $now->copy()->subDays(29)->startOfDay();
        })->count();
        $previousUsers = $users->filter(function ($u) use ($now) {
            return $u->created_at && $u->created_at >= $now->copy()->subDays(59)->startOfDay()
                && $u->created_at < $now->copy()->subDays(29)->startOfDay();
        })->count();

        $average = function ($set) {
            return $set->count() ? $this->netTotal($set) / $set->count() : 0;
        };

        // [label, value shown, this period, previous period]
        $kpis = [
            ['rp_sales_today', $this->money($this->netTotal($today)), $this->netTotal($today), $this->netTotal($yesterday), 'rp_vs_yesterday'],
            ['rp_sales_30', $this->money($this->netTotal($recent)), $this->netTotal($recent), $this->netTotal($before), 'rp_vs_previous'],
            ['rp_orders_30', number_format($recent->count()), $recent->count(), $before->count(), 'rp_vs_previous'],
            ['rp_average_order', $this->money($average($recent)), $average($recent), $average($before), 'rp_vs_previous'],
            ['rp_new_customers', number_format($newUsers), $newUsers, $previousUsers, 'rp_vs_previous'],
        ];

        $products = Product::get();
        $stocked = $products->filter(function ($p) { return is_numeric($p->stock); });
        $lowStock = $stocked->filter(function ($p) { return $p->stock <= self::LOW_STOCK; })->sortBy(function ($p) { return (float) $p->stock; });

        $openItems = CartItem::where('type', 0)->with('product')->get();

        $attention = [
            ['rp_pending_orders', $orders->where('order_status', 'pending')->count(), route('admin.order.index'), 'fa-clock-o'],
            ['rp_out_of_stock', $stocked->filter(function ($p) { return $p->stock <= 0; })->count(), route('admin.report.index', 'inventory'), 'fa-ban'],
            ['rp_low_stock', $stocked->filter(function ($p) { return $p->stock > 0 && $p->stock <= self::LOW_STOCK; })->count(), route('admin.report.index', 'inventory'), 'fa-exclamation-triangle'],
            ['rp_unread_messages', SupportChat::ready() ? (int) SupportChat::sum('admin_unread') : 0, route('admin.support.index'), 'fa-comments'],
            ['rp_open_carts', $openItems->pluck('cart_id')->unique()->count(), route('admin.abandoned-carts.index'), 'fa-shopping-basket'],
        ];

        $buyers = $orders->groupBy('user_id');
        $rating = Comment::whereNotNull('rate')->avg('rate');
        $margin = $recent->flatMap->details->sum(function ($d) { return $this->margin($d); });

        $totals = [
            'rp_total_sales'    => $this->money($this->netTotal($orders)),
            'rp_total_orders'   => number_format($orders->count()),
            'rp_total_customers' => number_format($users->count()),
            'rp_buyers_rate'    => $this->percent($buyers->count(), $users->count()),
            'rp_repeat_rate'    => $this->percent($buyers->filter(function ($set) { return $set->count() > 1; })->count(), $buyers->count()),
            'rp_margin_30'      => $this->money($margin),
            'rp_cart_value'     => $this->money($openItems->sum(function ($i) { return (float) $i->quantity * (float) optional($i->product)->price; })),
            'rp_products_count' => number_format($products->count()),
            'rp_categories_count' => number_format(Category::count()),
            'rp_suppliers_count' => number_format(Supplier::count()),
            'rp_average_rating' => $rating ? number_format($rating, 1) . ' / 5' : '-',
        ];

        $trend = $this->trend($recent, $now->copy()->subDays(29)->startOfDay(), $now);

        $breakdowns = [
            'rp_top_products'   => $this->bars($recent->flatMap->details->groupBy('product_id')->map(function ($set) {
                return [$this->productName($set->first()->product), $this->lineValue($set)];
            }), 5),
            'rp_top_categories' => $this->bars($recent->flatMap->details->groupBy(function ($d) {
                return (int) optional($d->product)->category_id;
            })->map(function ($set) {
                return [$this->localName(optional($set->first()->product)->category), $this->lineValue($set)];
            }), 5),
            'rp_order_status'   => $this->bars($orders->groupBy('order_status')->map(function ($set, $status) {
                return [$this->statusName($status), $set->count()];
            }), 6, false),
            'rp_payment_methods' => $this->bars($recent->groupBy(function ($o) { return $this->paymentName($o); })->map(function ($set, $name) {
                return [$name, $set->count()];
            }), 3, false),
        ];

        return view('admin.index', [
            'kpis' => $kpis,
            'attention' => $attention,
            'totals' => $totals,
            'trend' => $trend,
            'breakdowns' => $breakdowns,
            'lowStock' => $lowStock->take(6),
            'recentOrders' => $orders->take(6),
        ]);
    }

    /* ---------------------------------------------------------------- Reports */

    public function index(Request $request, $type = 'sales')
    {
        abort_unless(array_key_exists($type, self::TYPES), 404);

        $request->validate([
            'preset' => 'nullable|in:' . implode(',', self::PRESETS),
            'from'   => 'nullable|date',
            'to'     => 'nullable|date|after_or_equal:from',
        ]);

        [$from, $to, $preset] = $this->range($request);

        $report = $this->{$type . 'Report'}($from, $to) + ['cards' => [], 'charts' => [], 'trend' => null, 'note' => null];

        return view('admin.report.index', $report + [
            'type' => $type,
            'types' => self::TYPES,
            'presets' => self::PRESETS,
            'dated' => !in_array($type, self::UNDATED),
            'preset' => $preset,
            'from' => $from,
            'to' => $to,
        ]);
    }

    // Typed dates win over a preset; with neither, the last 30 days
    private function range(Request $request)
    {
        if ($request->filled('from') || $request->filled('to')) {
            return [
                $request->filled('from') ? Carbon::parse($request->from)->startOfDay() : null,
                $request->filled('to') ? Carbon::parse($request->to)->endOfDay() : now(),
                null,
            ];
        }

        $preset = $request->input('preset', '30_days');
        $ranges = [
            'today'      => [now()->startOfDay(), now()],
            '7_days'     => [now()->subDays(6)->startOfDay(), now()],
            '30_days'    => [now()->subDays(29)->startOfDay(), now()],
            'this_month' => [now()->startOfMonth(), now()],
            'last_month' => [now()->startOfMonth()->subMonth(), now()->startOfMonth()->subSecond()],
            'this_year'  => [now()->startOfYear(), now()],
            'all_time'   => [null, now()],
        ];

        return array_merge($ranges[$preset], [$preset]);
    }

    private function salesReport($from, $to)
    {
        $orders = $this->orders($from, $to, ['user', 'details']);
        $gross = $orders->sum(function ($o) { return (float) $o->total; });
        $net = $this->netTotal($orders);
        $start = $from ?: optional($orders->last())->created_at;

        return [
            'cards' => [
                'rp_orders' => number_format($orders->count()),
                'rp_gross' => $this->money($gross),
                'rp_discounts' => $this->money($gross - $net),
                'rp_net' => $this->money($net),
                'rp_average_order' => $this->money($orders->count() ? $net / $orders->count() : 0),
                'rp_items_sold' => number_format($orders->flatMap->details->sum(function ($d) { return (float) $d->quantity; })),
            ],
            'trend' => $start ? $this->trend($orders, $start->copy()->startOfDay(), $to) : null,
            'charts' => [
                'rp_payment_methods' => $this->bars($orders->groupBy(function ($o) { return $this->paymentName($o); })->map(function ($set, $name) {
                    return [$name, $this->netTotal($set)];
                }), 3),
                'rp_order_status' => $this->bars($orders->groupBy('order_status')->map(function ($set, $status) {
                    return [$this->statusName($status), $set->count()];
                }), 6, false),
            ],
            'note' => 'rp_note_sales',
            'columns' => ['order', 'time', 'customer', 'phone', 'rp_items', 'rp_gross', 'rp_discounts', 'rp_net', 'payment', 'status'],
            'rows' => $orders->map(function ($o) {
                return [
                    $o->order_code ?: '#' . $o->id,
                    $this->date($o->created_at),
                    optional($o->user)->name ?: '-',
                    optional($o->user)->phone ?: '-',
                    $o->details->sum(function ($d) { return (float) $d->quantity; }),
                    $this->number($o->total),
                    $this->number((float) $o->total - $this->net($o)),
                    $this->number($this->net($o)),
                    $this->paymentName($o),
                    $this->statusName($o->order_status),
                ];
            }),
        ];
    }

    private function productsReport($from, $to)
    {
        $lines = $this->orders($from, $to, ['details'])->flatMap->details->groupBy('product_id');
        $products = Product::with('category', 'supplier')->get();
        $favorites = Schema::hasTable('favorites')
            ? DB::table('favorites')->select('product_id', DB::raw('count(*) as total'))->groupBy('product_id')->pluck('total', 'product_id')
            : collect();
        $carts = CartItem::where('type', 0)->get()->groupBy('product_id');
        $ratings = Comment::whereNotNull('rate')->get(['product_id', 'rate'])->groupBy('product_id');

        $rows = $products->map(function ($p) use ($lines, $favorites, $carts, $ratings) {
            $sold = $lines->get($p->id, collect());
            $sold->each->setRelation('product', $p);
            $rates = $ratings->get($p->id);

            return [
                'name' => $this->productName($p),
                'revenue' => $this->lineValue($sold),
                'units' => $sold->sum(function ($d) { return (float) $d->quantity; }),
                'cells' => [
                    $this->productName($p),
                    $this->localName($p->category),
                    optional($p->supplier)->name ?: '-',
                    $this->number($p->price),
                    $sold->sum(function ($d) { return (float) $d->quantity; }),
                    $this->number($this->lineValue($sold)),
                    $this->number($sold->sum(function ($d) { return $this->margin($d); })),
                    is_numeric($p->stock) ? (float) $p->stock : '-',
                    (int) $favorites->get($p->id, 0),
                    $carts->get($p->id, collect())->sum(function ($i) { return (float) $i->quantity; }),
                    $rates ? number_format($rates->avg('rate'), 1) . ' (' . $rates->count() . ')' : '-',
                ],
            ];
        })->sortByDesc('revenue')->values();

        return [
            'cards' => [
                'rp_products_count' => number_format($products->count()),
                'rp_products_sold' => number_format($rows->where('units', '>', 0)->count()),
                'rp_products_unsold' => number_format($rows->where('units', '<=', 0)->count()),
                'rp_items_sold' => number_format($rows->sum('units')),
                'rp_line_sales' => $this->money($rows->sum('revenue')),
            ],
            'charts' => [
                'rp_top_products' => $this->bars($rows->where('revenue', '>', 0)->map(function ($r) { return [$r['name'], $r['revenue']]; }), 10),
                'rp_top_units' => $this->bars($rows->where('units', '>', 0)->map(function ($r) { return [$r['name'], $r['units']]; }), 10, false),
            ],
            'note' => 'rp_note_margin',
            'columns' => ['product', 'category', 'supplier', 'price', 'rp_units_sold', 'rp_line_sales', 'rp_margin', 'rp_stock', 'rp_in_wishlists', 'rp_in_carts', 'rp_rating'],
            'rows' => $rows->pluck('cells'),
        ];
    }

    private function categoriesReport($from, $to)
    {
        $lines = $this->orders($from, $to, ['details.product'])->flatMap->details
            ->groupBy(function ($d) { return (int) optional($d->product)->category_id; });
        $categories = Category::withCount('products')->get();
        $all = $lines->sum(function ($set) { return $this->lineValue($set); });

        $rows = $categories->map(function ($c) use ($lines, $all) {
            $sold = $lines->get($c->id, collect());
            $value = $this->lineValue($sold);

            return [
                'name' => $this->localName($c),
                'value' => $value,
                'cells' => [
                    $this->localName($c),
                    $c->products_count,
                    $sold->sum(function ($d) { return (float) $d->quantity; }),
                    $this->number($value),
                    $this->number($sold->sum(function ($d) { return $this->margin($d); })),
                    $this->percent($value, $all),
                ],
            ];
        })->sortByDesc('value')->values();

        return [
            'cards' => [
                'rp_categories_count' => number_format($categories->count()),
                'rp_line_sales' => $this->money($rows->sum('value')),
            ],
            'charts' => [
                'rp_top_categories' => $this->bars($rows->where('value', '>', 0)->map(function ($r) { return [$r['name'], $r['value']]; }), 10),
            ],
            'note' => 'rp_note_margin',
            'columns' => ['category', 'rp_products_count', 'rp_units_sold', 'rp_line_sales', 'rp_margin', 'rp_share'],
            'rows' => $rows->pluck('cells'),
        ];
    }

    private function inventoryReport()
    {
        $products = Product::with('category', 'supplier')->get()->sortBy(function ($p) {
            return is_numeric($p->stock) ? (float) $p->stock : PHP_INT_MAX;
        })->values();

        $state = function ($p) {
            if (!is_numeric($p->stock)) {
                return 'rp_not_tracked';
            }

            return $p->stock <= 0 ? 'rp_out_of_stock' : ($p->stock <= self::LOW_STOCK ? 'rp_low_stock' : 'rp_in_stock');
        };
        $pieces = function ($p) { return is_numeric($p->stock) ? max(0, (float) $p->stock) : 0; };
        $count = function ($key) use ($products, $state) {
            return number_format($products->filter(function ($p) use ($state, $key) { return $state($p) === $key; })->count());
        };

        return [
            'cards' => [
                'rp_stock_pieces' => number_format($products->sum($pieces)),
                'rp_stock_cost' => $this->money($products->sum(function ($p) use ($pieces) { return $pieces($p) * (float) $p->supplier_price; })),
                'rp_stock_retail' => $this->money($products->sum(function ($p) use ($pieces) { return $pieces($p) * (float) $p->price; })),
                'rp_out_of_stock' => $count('rp_out_of_stock'),
                'rp_low_stock' => $count('rp_low_stock'),
                'rp_not_tracked' => $count('rp_not_tracked'),
            ],
            'columns' => ['product', 'category', 'supplier', 'rp_stock', 'price', 'rp_cost', 'rp_stock_cost', 'rp_stock_retail', 'status'],
            'rows' => $products->map(function ($p) use ($state, $pieces) {
                return [
                    $this->productName($p),
                    $this->localName($p->category),
                    optional($p->supplier)->name ?: '-',
                    is_numeric($p->stock) ? (float) $p->stock : '-',
                    $this->number($p->price),
                    $this->number($p->supplier_price),
                    $this->number($pieces($p) * (float) $p->supplier_price),
                    $this->number($pieces($p) * (float) $p->price),
                    trans('main.' . $state($p)),
                ];
            }),
        ];
    }

    private function customersReport($from, $to)
    {
        // Only the columns shown: passwords never leave the database
        $users = User::get(['id', 'name', 'email', 'phone', 'status', 'created_at']);
        $all = UserPurchase::latest()->get()->groupBy('user_id');
        $period = $this->orders($from, $to)->groupBy('user_id');

        $rows = $users->map(function ($u) use ($all, $period) {
            $mine = $period->get($u->id, collect());
            $spent = $this->netTotal($mine);

            return [
                'name' => $u->name,
                'spent' => $spent,
                'cells' => [
                    $u->name,
                    $u->phone ?: '-',
                    $u->email,
                    $this->date($u->created_at),
                    $mine->count(),
                    $this->number($spent),
                    $all->has($u->id) ? $this->date($all[$u->id]->first()->created_at) : '-',
                    $all->has($u->id) ? $all[$u->id]->count() : 0,
                    trans($u->status == 0 ? 'main.active' : 'main.not_active'),
                ],
            ];
        })->sortByDesc('spent')->values();

        $new = $users->filter(function ($u) use ($from, $to) {
            return (!$from || $u->created_at >= $from) && $u->created_at <= $to;
        })->count();

        return [
            'cards' => [
                'rp_total_customers' => number_format($users->count()),
                'rp_new_customers' => number_format($new),
                'rp_buyers' => number_format($period->count()),
                'rp_repeat_customers' => number_format($all->filter(function ($set) { return $set->count() > 1; })->count()),
                'rp_average_spend' => $this->money($period->count() ? $rows->sum('spent') / $period->count() : 0),
            ],
            'charts' => [
                'rp_top_customers' => $this->bars($rows->where('spent', '>', 0)->map(function ($r) { return [$r['name'], $r['spent']]; }), 10),
            ],
            'columns' => ['name', 'phone', 'email', 'rp_registered', 'rp_orders', 'rp_spent', 'rp_last_order', 'rp_all_orders', 'status'],
            'rows' => $rows->pluck('cells'),
        ];
    }

    private function suppliersReport($from, $to)
    {
        $lines = $this->orders($from, $to, ['details.product'])->flatMap->details->groupBy('supplier_id');
        $counts = Product::select('supplier_id', DB::raw('count(*) as total'))->groupBy('supplier_id')->pluck('total', 'supplier_id');

        $rows = Supplier::get()->map(function ($s) use ($lines, $counts) {
            $sold = $lines->get($s->id, collect());
            $cost = $sold->sum(function ($d) { return (float) $d->quantity * (float) optional($d->product)->supplier_price; });

            return [
                'name' => $s->name,
                'value' => $this->lineValue($sold),
                'cost' => $cost,
                'cells' => [
                    $s->name,
                    $s->phone ?: '-',
                    (int) $counts->get($s->id, 0),
                    $sold->sum(function ($d) { return (float) $d->quantity; }),
                    $this->number($this->lineValue($sold)),
                    $this->number($cost),
                    $this->number($sold->sum(function ($d) { return $this->margin($d); })),
                    $sold->where('transefer', 'delivered')->count(),
                    $sold->where('transefer', '!=', 'delivered')->count(),
                ],
            ];
        })->sortByDesc('value')->values();

        return [
            'cards' => [
                'rp_suppliers_count' => number_format($rows->count()),
                'rp_line_sales' => $this->money($rows->sum('value')),
                'rp_supplier_cost' => $this->money($rows->sum('cost')),
            ],
            'charts' => [
                'rp_top_suppliers' => $this->bars($rows->where('value', '>', 0)->map(function ($r) { return [$r['name'], $r['value']]; }), 10),
            ],
            'note' => 'rp_note_margin',
            'columns' => ['supplier', 'phone', 'rp_products_count', 'rp_units_sold', 'rp_line_sales', 'rp_supplier_cost', 'rp_margin', 'rp_delivered_lines', 'rp_waiting_lines'],
            'rows' => $rows->pluck('cells'),
        ];
    }

    private function locationsReport($from, $to)
    {
        $groups = $this->orders($from, $to, ['address.governorate', 'address.city'])->groupBy(function ($o) {
            return optional($o->address)->governorate_id . '-' . optional($o->address)->city_id;
        });

        $rows = $groups->map(function ($set) {
            $address = $set->first()->address;

            return [
                'governorate' => $this->localName(optional($address)->governorate),
                'value' => $this->netTotal($set),
                'cells' => [
                    $this->localName(optional($address)->governorate),
                    $this->localName(optional($address)->city),
                    $set->count(),
                    $set->pluck('user_id')->unique()->count(),
                    $this->number($this->netTotal($set)),
                    $this->number($this->netTotal($set) / $set->count()),
                ],
            ];
        })->sortByDesc('value')->values();

        return [
            'cards' => [
                'rp_governorates_reached' => number_format($rows->pluck('governorate')->reject(function ($n) { return $n === '-'; })->unique()->count()),
                'rp_net' => $this->money($rows->sum('value')),
            ],
            'charts' => [
                'rp_top_governorates' => $this->bars($rows->groupBy('governorate')->map(function ($set, $name) { return [$name, $set->sum('value')]; }), 10),
            ],
            'columns' => ['governorate', 'city', 'rp_orders', 'rp_buyers', 'rp_net', 'rp_average_order'],
            'rows' => $rows->pluck('cells'),
        ];
    }

    private function couponsReport($from, $to)
    {
        $orders = $this->orders($from, $to)->whereNotNull('coupon_id')->groupBy('coupon_id');

        $rows = Coupon::latest()->get()->map(function ($c) use ($orders) {
            $used = $orders->get($c->id, collect());
            $gross = $used->sum(function ($o) { return (float) $o->total; });

            return [
                'uses' => $used->count(),
                'discount' => $gross - $this->netTotal($used),
                'cells' => [
                    $c->code,
                    $c->value,
                    optional($c->end_date)->format('Y-m-d') ?: '-',
                    trans($c->end_date && $c->end_date->endOfDay()->isPast() ? 'main.rp_expired' : 'main.active'),
                    $used->count(),
                    $this->number($gross - $this->netTotal($used)),
                    $this->number($this->netTotal($used)),
                ],
            ];
        });

        return [
            'cards' => [
                'rp_coupons_count' => number_format($rows->count()),
                'rp_coupon_uses' => number_format($rows->sum('uses')),
                'rp_discounts' => $this->money($rows->sum('discount')),
            ],
            'columns' => ['coupon', 'rp_value', 'rp_end_date', 'status', 'rp_coupon_uses', 'rp_discounts', 'rp_net'],
            'rows' => $rows->pluck('cells'),
        ];
    }

    private function offersReport($from, $to)
    {
        $shop = Slider::hasShopTables();
        $lines = $shop ? $this->orders($from, $to, ['details'])->flatMap->details->whereNotNull('slider_id')->groupBy('slider_id') : collect();
        $count = function ($table) use ($shop) {
            return $shop ? DB::table($table)->select('slider_id', DB::raw('count(*) as total'))->groupBy('slider_id')->pluck('total', 'slider_id') : collect();
        };
        $bags = $count('cart_offers');
        $saved = $count('favorite_offers');

        $rows = Slider::with('products')->latest()->get()->map(function ($s) use ($lines, $bags, $saved) {
            $sold = $lines->get($s->id, collect());
            $status = !Slider::hasOfferColumns() ? '-' : trans($s->isExpired() ? 'main.rp_expired' : ($s->is_active ? 'main.active' : 'main.not_active'));

            return [
                'name' => $this->localName($s),
                'value' => $this->lineValue($sold),
                'live' => $s->is_active && !$s->isExpired(),
                'cells' => [
                    $this->localName($s),
                    $this->number($s->bagPrice()),
                    $status,
                    $s->expire_date ? $s->expire_date->format('Y-m-d') : '-',
                    $s->products->count(),
                    $sold->pluck('user_purchase_id')->unique()->count(),
                    $this->number($this->lineValue($sold)),
                    (int) $bags->get($s->id, 0),
                    (int) $saved->get($s->id, 0),
                ],
            ];
        });

        return [
            'cards' => [
                'rp_offers_count' => number_format($rows->count()),
                'rp_live_offers' => number_format($rows->where('live', true)->count()),
                'rp_line_sales' => $this->money($rows->sum('value')),
            ],
            'charts' => [
                'rp_top_offers' => $this->bars($rows->where('value', '>', 0)->map(function ($r) { return [$r['name'], $r['value']]; }), 10),
            ],
            'columns' => ['rp_offer', 'price', 'status', 'rp_end_date', 'rp_products_count', 'rp_orders', 'rp_line_sales', 'rp_in_carts', 'rp_in_wishlists'],
            'rows' => $rows->pluck('cells'),
        ];
    }

    private function cartsReport()
    {
        $carts = CartItem::where('type', 0)->with('product', 'cart.user')->get()->groupBy('cart_id');

        $rows = $carts->map(function ($items) {
            $user = optional($items->first()->cart)->user;
            $last = $items->max('updated_at');
            $value = $items->sum(function ($i) { return (float) $i->quantity * (float) optional($i->product)->price; });

            return [
                'value' => $value,
                'pieces' => $items->sum(function ($i) { return (float) $i->quantity; }),
                'cells' => [
                    optional($user)->name ?: '-',
                    optional($user)->phone ?: '-',
                    optional($user)->email ?: '-',
                    $items->map(function ($i) { return $this->productName($i->product) . ' × ' . $i->quantity; })->implode(', '),
                    $items->sum(function ($i) { return (float) $i->quantity; }),
                    $this->number($value),
                    $this->date($last),
                    $last ? Carbon::parse($last)->diffInDays(now()) : '-',
                ],
            ];
        })->sortByDesc('value')->values();

        return [
            'cards' => [
                'rp_open_carts' => number_format($rows->count()),
                'rp_items' => number_format($rows->sum('pieces')),
                'rp_cart_value' => $this->money($rows->sum('value')),
            ],
            'charts' => [
                'rp_waiting_products' => $this->bars($carts->flatten(1)->groupBy('product_id')->map(function ($set) {
                    return [$this->productName($set->first()->product), $set->sum(function ($i) { return (float) $i->quantity; })];
                }), 10, false),
            ],
            'columns' => ['customer', 'phone', 'email', 'products', 'rp_items', 'rp_value', 'rp_last_change', 'rp_days_idle'],
            'rows' => $rows->pluck('cells'),
        ];
    }

    private function reviewsReport($from, $to)
    {
        $reviews = $this->dated(Comment::with('user', 'product'), $from, $to)->latest()->get();
        $rated = $reviews->whereNotNull('rate');

        return [
            'cards' => [
                'rp_reviews_count' => number_format($reviews->count()),
                'rp_average_rating' => $rated->count() ? number_format($rated->avg('rate'), 1) . ' / 5' : '-',
                'rp_low_ratings' => number_format($rated->where('rate', '<=', 2)->count()),
            ],
            'charts' => [
                'rp_rating_spread' => collect([5, 4, 3, 2, 1])->map(function ($star) use ($rated) {
                    $count = $rated->where('rate', $star)->count();

                    return ['label' => str_repeat('★', $star), 'value' => $count, 'display' => number_format($count)];
                })->all(),
            ],
            'columns' => ['time', 'product', 'customer', 'rp_rating', 'rp_comment'],
            'rows' => $reviews->map(function ($r) {
                return [$this->date($r->created_at), $this->productName($r->product), $r->user_name ?: '-', (int) $r->rate, $r->comment ?: '-'];
            }),
        ];
    }

    private function messagesReport($from, $to)
    {
        $chats = SupportChat::ready()
            ? $this->dated(SupportChat::with('user', 'messages'), $from, $to)->latest()->get()
            : collect();

        $rows = $chats->map(function ($chat) {
            $messages = $chat->messages->sortBy('id')->values();
            $asked = $messages->firstWhere('from_admin', 0);
            $answer = $asked ? $messages->first(function ($m) use ($asked) { return $m->from_admin && $m->id > $asked->id; }) : null;
            $minutes = $answer ? $asked->created_at->diffInMinutes($answer->created_at) : null;
            $last = $messages->last();
            $waiting = $last && !$last->from_admin;

            return [
                'minutes' => $minutes,
                'waiting' => $waiting,
                'cells' => [
                    $this->date($chat->created_at),
                    $chat->displayName(),
                    $chat->displayContact() ?: '-',
                    $messages->where('from_admin', 0)->count(),
                    $messages->where('from_admin', 1)->count(),
                    $minutes === null ? '-' : $minutes,
                    trans($waiting ? 'main.waiting_reply' : 'main.answered'),
                ],
            ];
        });

        $timed = $rows->whereNotNull('minutes');

        return [
            'cards' => [
                'rp_conversations' => number_format($rows->count()),
                'waiting_reply' => number_format($rows->where('waiting', true)->count()),
                'rp_reply_minutes' => $timed->count() ? number_format($timed->avg('minutes')) : '-',
            ],
            'columns' => ['time', 'customer', 'phone', 'rp_customer_messages', 'rp_team_messages', 'rp_reply_minutes', 'status'],
            'rows' => $rows->pluck('cells'),
        ];
    }

    private function activityReport($from, $to)
    {
        $logs = $this->dated(Log::query(), $from, $to)->latest()->get();

        return [
            'cards' => ['rp_actions' => number_format($logs->count())],
            'charts' => [
                'rp_by_admin' => $this->bars($logs->groupBy('username')->map(function ($set, $name) { return [$name, $set->count()]; }), 10, false),
            ],
            'columns' => ['time', 'name', 'rp_action'],
            'rows' => $logs->map(function ($l) { return [$this->date($l->created_at), $l->username, $l->details]; }),
        ];
    }

    /* ---------------------------------------------------------------- Helpers */

    private function dated($query, $from, $to)
    {
        if ($from) {
            $query->where('created_at', '>=', $from);
        }

        return $query->where('created_at', '<=', $to);
    }

    private function orders($from, $to, array $with = [])
    {
        return $this->dated(UserPurchase::with($with), $from, $to)->latest()->get();
    }

    private function between($orders, $from, $to)
    {
        return $orders->filter(function ($o) use ($from, $to) {
            return $o->created_at >= $from && $o->created_at <= $to;
        });
    }

    // What the customer pays for an order, after any coupon
    private function net($order)
    {
        return (float) $order->total_after_coupon > 0 ? (float) $order->total_after_coupon : (float) $order->total;
    }

    private function netTotal($orders)
    {
        return $orders->sum(function ($o) { return $this->net($o); });
    }

    private function lineValue($lines)
    {
        return $lines->sum(function ($d) { return (float) $d->quantity * (float) $d->price; });
    }

    // Sale price minus today's supplier price
    private function margin($line)
    {
        if (!$line->product) {
            return 0;
        }

        return (float) $line->quantity * ((float) $line->price - (float) $line->product->supplier_price);
    }

    // Sales per day, or per month for long periods, with the empty ones kept
    private function trend($orders, $from, $to)
    {
        $monthly = $from->diffInDays($to) > 62;
        $format = $monthly ? 'Y-m' : 'Y-m-d';
        $sums = $orders->groupBy(function ($o) use ($format) { return $o->created_at->format($format); })
            ->map(function ($set) { return $this->netTotal($set); });

        $points = [];
        $cursor = $monthly ? $from->copy()->startOfMonth() : $from->copy();
        while ($cursor <= $to) {
            $value = $sums->get($cursor->format($format), 0);
            $points[] = [
                'label' => $cursor->format($monthly ? 'M Y' : 'd M'),
                'value' => $value,
                'display' => $this->money($value),
            ];
            $monthly ? $cursor->addMonth() : $cursor->addDay();
        }

        return $points;
    }

    // [[name, value]] sorted, largest first, ready for the bar list
    private function bars($pairs, $limit, $isMoney = true)
    {
        return collect($pairs)->values()->sortByDesc(function ($pair) { return $pair[1]; })->take($limit)
            ->map(function ($pair) use ($isMoney) {
                return ['label' => $pair[0], 'value' => $pair[1], 'display' => $isMoney ? $this->money($pair[1]) : number_format($pair[1])];
            })->values()->all();
    }

    private function money($value)
    {
        return $this->number($value) . ' ' . trans('main.le');
    }

    private function number($value)
    {
        return number_format((float) $value, 2);
    }

    private function percent($part, $whole)
    {
        return $whole > 0 ? number_format($part / $whole * 100, 1) . '%' : '-';
    }

    private function date($value)
    {
        return $value ? Carbon::parse($value)->format('Y-m-d H:i') : '-';
    }

    private function localName($model)
    {
        if (!$model) {
            return '-';
        }
        $first = app()->isLocale('ar') ? 'name_ar' : 'name_en';

        return $model->$first ?: ($model->name_en ?: ($model->name_ar ?: '-'));
    }

    private function productName($product)
    {
        return $this->localName($product);
    }

    private function statusName($status)
    {
        $key = 'main.status_' . strtolower((string) $status);

        return trans()->has($key) ? trans($key) : ($status ?: '-');
    }

    // The method chosen at checkout (a card choice is not proof that money arrived)
    private function paymentName($order)
    {
        return trans($order->status == 1 ? 'main.visa' : 'main.cash');
    }
}
