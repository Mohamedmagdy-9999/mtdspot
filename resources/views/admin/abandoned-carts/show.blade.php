@extends('admin.layout')

@section('content')

@php
    $user = $cart->user;

    $totalQuantity = $cart->items->sum('quantity') + $offers->sum('quantity');

    $cartTotal = $cart->items->sum(function($item) {
        return ($item->product->price ?? 0) * $item->quantity;
    }) + $offers->sum(function($item) {
        return $item->slider->bagPrice() * $item->quantity;
    });

    $localName = function ($model) {
        if (!$model) return null;
        return app()->isLocale('ar') ? ($model->name_ar ?: $model->name_en) : ($model->name_en ?: $model->name_ar);
    };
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
        <h2>{{ trans('main.cart_products') }} <span class="badge bg-primary-transparent">{{ $cart->items->count() + $offers->count() }}</span></h2>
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
                    @foreach($cart->items as $item)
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
                                        <b>{{ $localName($product) ?: trans('main.unknown_product') }}</b>
                                        <small>#{{ $item->product_id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td dir="ltr">{{ number_format($price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="text-end fw-bold" dir="ltr">{{ number_format($price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                    @foreach($offers as $item)
                        <tr>
                            <td style="width:auto">
                                <div class="vv-product">
                                    <img src="{{ $item->slider->image_url ?: asset('admin/vv/logo-mark.png') }}" class="vv-thumb" alt="">
                                    <div>
                                        <b>{{ $localName($item->slider) ?: '#' . $item->slider_id }}</b>
                                        <span class="status-badge neutral-status">{{ trans('main.offer') }}</span>
                                    </div>
                                </div>
                            </td>
                            <td dir="ltr">{{ number_format($item->slider->bagPrice(), 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="text-end fw-bold" dir="ltr">{{ number_format($item->slider->bagPrice() * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                    @if($cart->items->isEmpty() && $offers->isEmpty())
                        <tr><td colspan="4" class="vv-empty">{{ trans('main.no_products_in_cart') }}</td></tr>
                    @endif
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

        @allowed('admin.abandoned-carts.notify')
            @if(!$canTarget)
                @include('admin.partials.team-update-needed', ['text' => 'notify_update_needed'])
            @elseif($user)
                <form action="{{ route('admin.abandoned-carts.notify', $cart->id) }}" method="POST" class="vv-card">
                    @csrf
                    <h2>{{ trans('main.send_notification') }}</h2>
                    <p class="text-muted">{{ trans('main.only_this_customer') }}</p>
                    <label class="form-label" for="name">{{ trans('main.notification_title') }}</label>
                    <input type="text" id="name" name="name" class="form-control mb-3" value="{{ old('name', 'Your cart is waiting') }}" maxlength="150" dir="auto" required>
                    <label class="form-label" for="desc">{{ trans('main.notification_message') }}</label>
                    <textarea id="desc" name="desc" class="form-control" rows="4" maxlength="1000" dir="auto" required>{{ old('desc', 'You still have items in your cart. Complete your order whenever you are ready.') }}</textarea>
                    <div class="vv-actions justify-content-end mt-3">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane"></i> {{ trans('main.send') }}</button>
                    </div>
                </form>
            @endif
        @endallowed

        @if($sent->isNotEmpty())
            <div class="vv-card">
                <h2>{{ trans('main.sent_notifications') }}</h2>
                @foreach($sent as $note)
                    <div class="mb-3" dir="auto">
                        <b class="d-block">{{ $note->name }}</b>
                        <span class="d-block">{{ $note->desc }}</span>
                        <small class="text-muted" dir="ltr">{{ optional($note->created_at)->format('Y-m-d h:i A') }}</small>
                    </div>
                @endforeach
            </div>
        @endif
    </aside>
</div>

@endsection
