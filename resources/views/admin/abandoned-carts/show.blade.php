@extends('admin.layout')

@section('content')

@php
    $user = $cart->user;

    $totalQuantity = $cart->items->sum('quantity');

    $cartTotal = $cart->items->sum(function($item) {
        return ($item->product->price ?? 0) * $item->quantity;
    });
@endphp

<div class="vv-head">
    <div>
        <a href="{{ route('admin.abandoned-carts.index') }}" class="vv-back"><i class="fa fa-arrow-left"></i> {{ trans('main.abandoned_carts') }}</a>
        <h1>{{ trans('main.cart_details') }}</h1>
        <p>{{ trans('main.cart_details_desc') }}</p>
    </div>
</div>

<div class="vv-detail">
    <div class="vv-card">
        <h2>{{ trans('main.cart_products') }} <span class="badge bg-primary-transparent">{{ $cart->items->count() }}</span></h2>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ trans('main.product') }}</th>
                        <th>{{ trans('main.unit_price') }}</th>
                        <th>{{ trans('main.quantity') }}</th>
                        <th class="text-end">{{ trans('main.subtotal') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cart->items as $item)
                        @php
                            $product = $item->product;
                            $image = $product ? ($product->clean_image_link_1 ?: ($product->images_urls[0] ?? null)) : null;
                            $price = (float) ($product->price ?? 0);
                        @endphp
                        <tr>
                            <td style="width:auto">
                                <div class="vv-product">
                                    <img src="{{ $image ?: asset('admin/vv/logo-mark.png') }}" class="vv-thumb" alt="">
                                    <div>
                                        <b>{{ $product->name_ar ?? trans('main.unknown_product') }}</b>
                                        <small>{{ $product->name_en ?? '' }} · #{{ $item->product_id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td dir="ltr">{{ number_format($price, 2) }}</td>
                            <td><b>&times; {{ $item->quantity }}</b></td>
                            <td class="text-end fw-bold" dir="ltr">{{ number_format($price * $item->quantity, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="vv-empty">{{ trans('main.no_products_in_cart') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <dl class="vv-totals">
            <div><dt>{{ trans('main.total_quantity') }}</dt><dd>{{ $totalQuantity }}</dd></div>
            <div><dt>{{ trans('main.potential_total') }}</dt><dd>{{ number_format($cartTotal, 2) }} {{ trans('main.le') }}</dd></div>
        </dl>
    </div>

    <aside>
        <div class="vv-card">
            <h2>{{ trans('main.customer_information') }}</h2>
            <div class="vv-person mb-2">
                @if($user && $user->image)
                    <img src="{{ $user->image_url }}" class="vv-avatar" alt="">
                @else
                    <span class="vv-avatar">{{ mb_strtoupper(mb_substr($user->name ?? '?', 0, 1)) }}</span>
                @endif
                <div><b>{{ $user->name ?? trans('main.unknown_user') }}</b></div>
            </div>
            <dl class="vv-facts">
                <div><dt>{{ trans('main.email') }}</dt><dd>{{ $user->email ?? '-' }}</dd></div>
                <div><dt>{{ trans('main.phone') }}</dt><dd dir="ltr">{{ $user->phone ?? '-' }}</dd></div>
                <div><dt>{{ trans('main.cart_created_at') }}</dt><dd dir="ltr">{{ optional($cart->created_at)->format('Y-m-d h:i A') }}</dd></div>
                <div><dt>{{ trans('main.last_activity') }}</dt><dd dir="ltr">{{ optional($cart->updated_at)->format('Y-m-d h:i A') }}</dd></div>
            </dl>
        </div>
    </aside>
</div>

@endsection
