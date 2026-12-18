<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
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

        return view('admin.abandoned-carts.show', compact('cart'));
    }
}
