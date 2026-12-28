<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\CartOffer;
use App\Models\Notification;
use App\Models\Slider;
use Illuminate\Http\Request;

class AbandonedCartController extends Controller
{
    public function index(Request $request)
    {
        $carts = Cart::with([
            'user',
            'items.product'
        ])
        ->whereHas('items')
        ->when($request->search, function ($query) use ($request) {
            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        })
        ->latest('updated_at')
        ->paginate(15)
        ->withQueryString();

        $totalCarts = Cart::whereHas('items')->count();

        $totalUsers = Cart::whereHas('items')
            ->distinct('user_id')
            ->count('user_id');

        $totalItems = CartItem::where('type', 0)->sum('quantity');

        $potentialRevenue = CartItem::where('type', 0)
            ->join('products', 'products.id', '=', 'cart_items.product_id')
            ->selectRaw('SUM(cart_items.quantity * products.price) as total')
            ->value('total') ?? 0;

        return view('admin.abandoned-carts.index', compact(
            'carts',
            'totalCarts',
            'totalUsers',
            'totalItems',
            'potentialRevenue'
        ));
    }

    public function show($id)
    {
        $cart = Cart::with([
            'user',
            'items.product'
        ])->findOrFail($id);

        // Whole offers in the bag belong to the cart too
        $offers = Slider::hasShopTables()
            ? CartOffer::with('slider.products')->where('user_id', $cart->user_id)->get()->filter(function ($item) { return $item->slider; })
            : collect();
        $canTarget = Notification::canTarget();
        $sent = $canTarget && $cart->user_id
            ? Notification::where('user_id', $cart->user_id)->latest()->take(5)->get()
            : collect();

        return view('admin.abandoned-carts.show', compact('cart', 'offers', 'canTarget', 'sent'));
    }

    // Empties the bag. Items already ordered are kept.
    public function destroy($id)
    {
        $cart = Cart::findOrFail($id);
        $cart->items()->delete();
        $this->log('حذف سلة رقم ' . $cart->id);

        return redirect()->route('admin.abandoned-carts.index')->with('message', trans('main.deleted_successfully'));
    }

    // A notification only this cart's owner can read
    public function notify(Request $request, $id)
    {
        abort_unless(Notification::canTarget(), 404);
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'desc' => 'required|string|max:1000',
        ]);
        $cart = Cart::with('user')->findOrFail($id);
        // Without a user it would be saved for everyone
        abort_unless($cart->user, 404);

        Notification::create($data + ['user_id' => $cart->user->id]);
        $this->log('ارسال اشعار للعميل ' . $cart->user->name . ': ' . $data['name']);

        return back()->with('message', trans('main.notification_sent'));
    }

    private function log($details)
    {
        $log = new \App\Models\Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = $details;
        $log->save();
    }
}
