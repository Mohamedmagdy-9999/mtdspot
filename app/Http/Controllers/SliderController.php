<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\Product;
use App\Models\Category;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::withCount('products')->latest()->get();
        $products = Product::with('category')->latest()->get();
        $categories = Category::latest()->get();

        return view('admin.slider.index', compact('sliders', 'products', 'categories'));
    }

    public function store(Request $request)
    {
        $this->save($request, new Slider());
        $this->log('اضافة عرض');

        return back()->with('message', trans('main.inserted_successfully'));
    }

    public function edit($id)
    {
        $slider = Slider::with('products')->findOrFail($id);
        $products = Product::with('category')->latest()->get();
        $categories = Category::latest()->get();

        return view('admin.slider.edit', compact('slider', 'products', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $this->save($request, Slider::findOrFail($id));
        $this->log('تعديل عرض');

        return redirect()->route('admin.slider.index')->with('message', trans('main.updated_successfully'));
    }

    // Stop or resume an offer
    public function toggle($id)
    {
        $this->requireOfferColumns();
        $slider = Slider::findOrFail($id);
        $slider->is_active = !$slider->is_active;
        $slider->save();
        $this->log($slider->is_active ? 'تشغيل عرض' : 'ايقاف عرض');

        return back()->with('message', trans('main.updated_successfully'));
    }

    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);
        $slider->products()->detach();
        $slider->delete();
        $this->log('حذف عرض');

        return back()->with('message', trans('main.deleted_successfully'));
    }

    // For hosting without a terminal. Runs the two new migrations, then adds any offer column still missing
    // (for example when the migration files were not uploaded). Nothing existing is changed.
    public function updateDatabase()
    {
        $errorCode = null;
        $migrations = [
            '2026_12_28_000001_add_reviews_and_missing_product_columns',
            '2026_12_28_000002_add_offer_fields_to_sliders',
            '2026_12_28_000003_add_offers_to_bag_wishlist_and_orders',
            '2026_12_28_000004_allow_reviews_added_by_admin',
            '2026_12_28_000005_add_linkedin_to_settings',
            '2026_12_28_000006_create_support_chats',
            '2026_12_28_000007_create_positions_and_team',
            '2026_12_28_000008_create_team_logs',
            '2026_12_28_000009_create_supplier_invoices',
            '2026_12_28_000010_add_user_to_notifications',
            '2026_12_28_000011_add_returns_to_order_items',
            '2026_12_28_000012_add_shipping_to_orders',
            '2026_12_28_000013_add_stock_taken_to_orders',
        ];

        // Each step is tried on its own, so one failure does not block the others
        foreach ($migrations as $migration) {
            try {
                Artisan::call('migrate', ['--path' => 'database/migrations/' . $migration . '.php', '--force' => true]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $tables = [
            'sliders' => [
                'name_ar' => 'string', 'name_en' => 'string', 'desc_ar' => 'text', 'desc_en' => 'text',
                'price' => 'decimal', 'discount' => 'decimal', 'expire_date' => 'dateTime', 'is_active' => 'boolean',
            ],
            'slider_products' => ['slider_id' => 'unsignedBigInteger', 'product_id' => 'unsignedBigInteger'],
        ];

        foreach ($tables as $tableName => $columns) {
            foreach ($columns as $column => $type) {
                try {
                    if (!Schema::hasColumn($tableName, $column)) {
                        Schema::table($tableName, function (Blueprint $table) use ($column, $type) {
                            $definition = $table->{$type}($column);
                            $column === 'is_active' ? $definition->default(true) : $definition->nullable();
                        });
                    }
                } catch (\Throwable $e) {
                    report($e);
                    // MySQL error number only, for example 1142 (no permission to alter the table)
                    $errorCode = $e instanceof QueryException ? ($e->errorInfo[1] ?? null) : null;
                }
            }
        }

        if (!Slider::hasOfferColumns() || !Slider::hasShopTables() || !\App\Models\Comment::canAddManually() || !Schema::hasColumn('settings', 'linkedin') || !\App\Models\SupportChat::ready() || !\App\Models\Position::ready() || !\App\Models\TeamLog::ready() || !\App\Models\SupplierInvoice::ready() || !\App\Models\Notification::canTarget() || !\App\Models\UserPurchaseDetail::canReturn() || !\App\Models\UserPurchase::hasShipping() || !Schema::hasColumn('user_purchases', 'stock_taken')) {
            return back()->with('error', trans('main.database_update_failed') . ($errorCode ? " (MySQL $errorCode)" : ''));
        }

        $this->log('تحديث قاعدة البيانات');

        return back()->with('message', trans('main.database_updated'));
    }

    private function requireOfferColumns()
    {
        if (!Slider::hasOfferColumns()) {
            throw ValidationException::withMessages(['database' => trans('main.database_update_needed')]);
        }
    }

    private function save(Request $request, Slider $slider)
    {
        $this->requireOfferColumns();

        $data = $request->validate([
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'name_ar'      => 'nullable|string|max:255',
            'name_en'      => 'nullable|string|max:255',
            'desc_ar'      => 'nullable|string|max:2000',
            'desc_en'      => 'nullable|string|max:2000',
            'price'        => 'nullable|numeric|min:0',
            'discount'     => 'nullable|numeric|min:0',
            // A new offer cannot already be over
            'expire_date'  => 'nullable|date' . ($slider->exists ? '' : '|after:now'),
            'product_id'   => 'nullable|array',
            'product_id.*' => 'integer|exists:products,id',
        ]);

        unset($data['image'], $data['product_id']);
        $slider->fill($data);

        if ($file = $request->file('image')) {
            $name = time() . '_' . Str::random(12) . '.' . $file->extension();
            $file->move(public_path('sliders'), $name);
            $slider->image = $name;
        }

        // The image column does not accept NULL, so a slide without a picture stores an empty name
        $slider->image = $slider->image ?? '';

        $slider->save();
        $slider->products()->sync($request->input('product_id', []));
    }

    private function log($details)
    {
        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = $details;
        $log->save();
    }
}
