@extends('admin.layout')

@section('content')
@php
    $locale = app()->getLocale() === 'ar' ? 'name_ar' : 'name_en';
    $other = $locale === 'name_ar' ? 'name_en' : 'name_ar';
    // A record named in only one language must not show as blank
    $named = function ($model) use ($locale, $other) {
        return optional($model)->$locale ?: optional($model)->$other;
    };
    $pending = $order->order_status === 'pending';
    $account = auth()->guard('admin')->user();
    $canEdit = $pending && $account->canRoute('admin.order.updateQuantity');
    $canStart = $pending && $account->canRoute('admin.start_order');
    $itemsTotal = $order->details->sum(function ($detail) {
        return (float) $detail->quantity * (float) $detail->price;
    });
    $total = (float) $order->total;
    $afterCoupon = (float) $order->total_after_coupon;
    $toPay = $afterCoupon > 0 ? $afterCoupon : $total;
    $customer = $order->user;
    $address = $order->address;
    $delivered = $order->details->where('transefer', 'delivered');
    $canSaveReturns = $canReturn && $account->canRoute('admin.order.returns');
@endphp

<div class="vv-head">
    <div>
        <a href="{{ route('admin.order.index') }}" class="vv-back"><i class="fa fa-arrow-left"></i> {{ trans('main.orders') }}</a>
        <div class="vv-title">
            <h1>{{ trans('main.order') }} <span dir="ltr">{{ $order->order_code ?: '#' . $order->id }}</span></h1>
            @include('admin.partials.order-status', ['status' => $order->order_status])
        </div>
        <p dir="ltr">{{ optional($order->created_at)->format('d M Y, h:i A') }}</p>
    </div>
    <div class="vv-actions">
        <button type="button" class="btn btn-light" onclick="window.print()"><i class="fa fa-print"></i> {{ trans('main.print') }}</button>
        @if($canStart)
            <form action="{{ route('admin.start_order', $order->id) }}" method="POST" data-confirm="{{ trans('main.start_order_confirm') }}">
                @csrf
                <button type="submit" class="btn btn-primary"><i class="fa fa-play"></i> {{ trans('main.start_order') }}</button>
            </form>
        @endif
    </div>
</div>

<div class="vv-detail">
    <div>
    <div class="vv-card">
        <h2>{{ trans('main.order_items') }} <span class="badge bg-primary-transparent">{{ $order->details->count() }}</span></h2>

        @if($canEdit)
            <form action="{{ route('admin.order.updateQuantity', $order->id) }}" method="POST">
                @csrf
                @method('PUT')
        @endif

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ trans('main.product') }}</th>
                        <th>{{ trans('main.supplier') }}</th>
                        <th>{{ trans('main.unit_price') }}</th>
                        <th>{{ trans('main.quantity') }}</th>
                        <th class="text-end">{{ trans('main.line_total') }}</th>
                        @if($canEdit)<th class="vv-col-actions">{{ trans('main.action') }}</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($order->details as $detail)
                        @php
                            $product = $detail->product;
                            $image = $product ? ($product->clean_image_link_1 ?: ($product->images_urls[0] ?? null)) : null;
                        @endphp
                        <tr>
                            <td style="width:auto">
                                <div class="vv-product">
                                    <img src="{{ $image ?: asset('admin/vv/logo-mark.png') }}" class="vv-thumb" alt="">
                                    <div>
                                        <b>{{ $named($product) ?: '-' }}</b>
                                        <small>{{ $named($detail->category) }}</small>
                                        @if($detail->slider_id)
                                            <span class="status-badge neutral-status">{{ trans('main.offer') }}: {{ $named($detail->slider) ?: '#' . $detail->slider_id }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="mb-1">{{ $detail->supplier->name ?? '-' }}</div>
                                @include('admin.partials.order-status', ['status' => $detail->transefer])
                            </td>
                            <td dir="ltr">{{ number_format((float) $detail->price, 2) }}</td>
                            <td>
                                @if($canEdit)
                                    <input type="number" name="quantities[{{ $detail->id }}]" value="{{ old('quantities.' . $detail->id, $detail->quantity) }}" min="1" required class="form-control vv-qty" aria-label="{{ trans('main.quantity') }}">
                                @else
                                    <b>&times; {{ $detail->quantity }}</b>
                                @endif
                            </td>
                            <td class="text-end fw-bold" dir="ltr">{{ number_format((float) $detail->quantity * (float) $detail->price, 2) }}</td>
                            @if($canEdit)
                                <td class="vv-col-actions">
                                    <div class="d-flex gap-2">
                                        <button type="button" class="vv-icon-btn" title="{{ trans('main.edit') }}" aria-label="{{ trans('main.edit') }}" onclick="this.closest('tr').querySelector('.vv-qty').select()"><i class="fa fa-pencil"></i></button>
                                        @if($order->details->count() > 1)
                                            <button type="submit" form="remove-line-{{ $detail->id }}" class="vv-icon-btn vv-icon-btn--danger" title="{{ trans('main.delete') }}" aria-label="{{ trans('main.delete') }}"><i class="fa fa-trash"></i></button>
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="5" class="vv-empty">{{ trans('main.no_items') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <dl class="vv-totals">
            <div><dt>{{ trans('main.items_total') }}</dt><dd dir="ltr">{{ number_format($itemsTotal, 2) }}</dd></div>
            @if($total - $toPay > 0.005)
                <div><dt>{{ trans('main.coupon_discount') }}</dt><dd dir="ltr">−{{ number_format($total - $toPay, 2) }}</dd></div>
            @endif
            <div><dt>{{ trans('main.total_to_pay') }}</dt><dd dir="ltr">{{ number_format($toPay, 2) }}</dd></div>
        </dl>

        @if($canEdit)
                <div class="vv-actions justify-content-end mt-3">
                    <button type="submit" class="btn btn-outline-primary"><i class="fa fa-save"></i> {{ trans('main.save_quantities') }}</button>
                </div>
            </form>
            @foreach($order->details as $detail)
                <form id="remove-line-{{ $detail->id }}" action="{{ route('admin.order.removeItem', [$order->id, $detail->id]) }}" method="POST" data-confirm="{{ trans('main.confirm_delete') }} {{ $named($detail->product) }}">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        @else
            <small class="text-muted d-block mt-3"><i class="fa fa-info-circle"></i> {{ trans('main.only_pending_editable') }}</small>
        @endif
    </div>

    @if($delivered->count() && $canReturn)
        <div class="vv-card vv-returns">
            <h2>{{ trans('main.returns') }}</h2>
            <form action="{{ route('admin.order.returns', $order->id) }}" method="POST">
                @csrf
                @method('PUT')
                <dl class="vv-totals">
                    @foreach($delivered as $detail)
                        <div>
                            <dt>{{ $named($detail->product) ?: '-' }} &times; {{ $detail->quantity }}</dt>
                            <dd>
                                @if($canSaveReturns)
                                    <input type="number" name="returns[{{ $detail->id }}]" value="{{ old('returns.' . $detail->id, (int) $detail->returned_quantity) }}" min="0" max="{{ $detail->quantity }}" required class="form-control vv-qty" aria-label="{{ trans('main.returned_items') }}">
                                @else
                                    <b>{{ (int) $detail->returned_quantity }}</b>
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
                @if($canSaveReturns)
                    <div class="vv-actions justify-content-end mt-3">
                        <button type="submit" class="btn btn-outline-primary"><i class="fa fa-undo"></i> {{ trans('main.save_returns') }}</button>
                    </div>
                @endif
            </form>
        </div>
    @endif
    </div>

    <aside>
        <div class="vv-card">
            <h2>{{ trans('main.customer') }}</h2>
            @if($customer)
                <div class="vv-person mb-2">
                    <span class="vv-avatar">{{ mb_strtoupper(mb_substr($customer->name, 0, 1)) }}</span>
                    <div><b>{{ $customer->name }} {{ $customer->last_name }}</b><small>#{{ $customer->id }}</small></div>
                </div>
                <dl class="vv-facts">
                    <div><dt>{{ trans('main.phone') }}</dt><dd dir="ltr">@if($customer->phone)<a href="tel:{{ $customer->phone }}">{{ $customer->phone }}</a>@else - @endif</dd></div>
                    <div><dt>{{ trans('main.email') }}</dt><dd>{{ $customer->email ?: '-' }}</dd></div>
                </dl>

                <dl class="vv-facts">
                    <div><dt>{{ trans('main.total_orders') }}</dt><dd>{{ $customerItems['orders'] }}</dd></div>
                    <div><dt>{{ trans('main.ordered_items') }}</dt><dd>{{ $customerItems['ordered'] }}</dd></div>
                </dl>
                @foreach($canReturn ? ['received', 'returned'] : ['received'] as $key)
                    @php($percent = $customerItems['ordered'] ? round($customerItems[$key] * 100 / $customerItems['ordered']) : 0)
                    <div class="vv-bar">
                        <div class="vv-bar__text"><span>{{ trans('main.' . $key . '_items') }}</span><b dir="ltr">{{ $customerItems[$key] }} / {{ $customerItems['ordered'] }} ({{ $percent }}%)</b></div>
                        <div class="vv-bar__track"><i style="width: {{ min($percent, 100) }}%"></i></div>
                    </div>
                @endforeach
                <small class="text-muted d-block">{{ trans('main.customer_items_note') }}</small>
            @else
                <p class="text-muted mb-0">{{ trans('main.unknown_user') }}</p>
            @endif
        </div>

        <div class="vv-card">
            <h2>{{ trans('main.delivery_address') }}</h2>
            @if($address)
                <p class="fw-bold mb-1">{{ collect([$named($address->governorate), $named($address->city)])->filter()->implode(' · ') }}</p>
                <p class="mb-2">{{ $address->address }}</p>
                <dl class="vv-facts">
                    <div><dt>{{ trans('main.building') }}</dt><dd>{{ $address->building_no ?: '-' }}</dd></div>
                    <div><dt>{{ trans('main.floor') }}</dt><dd>{{ $address->floor_no ?: '-' }}</dd></div>
                    <div><dt>{{ trans('main.flat') }}</dt><dd>{{ $address->flat_no ?: '-' }}</dd></div>
                    @if($address->phone)
                        <div><dt>{{ trans('main.phone') }}</dt><dd dir="ltr">{{ $address->phone }}</dd></div>
                    @endif
                </dl>
            @else
                <p class="text-muted mb-0">{{ trans('main.no_address') }}</p>
            @endif
        </div>

        <div class="vv-card">
            <h2>{{ trans('main.payment') }}</h2>
            <dl class="vv-facts">
                <div><dt>{{ trans('main.payment_method') }}</dt><dd>{{ $order->status == 1 ? trans('main.visa') : trans('main.cash') }}</dd></div>
                <div><dt>{{ trans('main.coupon') }}</dt><dd>{{ $order->coupon->code ?? '-' }}</dd></div>
            </dl>
        </div>
    </aside>
</div>
@endsection
