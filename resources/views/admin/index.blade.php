@extends('admin.layout')

@section('content')
@php
    $thisMonth = App\Models\UserPurchase::whereYear('created_at', now()->year)->whereMonth('created_at', now()->month);
    $stats = [
        ['total_sales', number_format((float) App\Models\UserPurchase::sum('total'), 2) . ' ' . trans('main.le'), 'fa-money'],
        ['sales_this_month', number_format((float) (clone $thisMonth)->sum('total'), 2) . ' ' . trans('main.le'), 'fa-calendar'],
        ['total_orders', number_format(App\Models\UserPurchase::count()), 'fa-shopping-cart'],
        ['total_users', number_format(App\Models\User::count()), 'fa-users'],
    ];
    $pending = App\Models\UserPurchase::where('order_status', 'pending')->count();
    $recentOrders = App\Models\UserPurchase::with('user')->latest()->take(6)->get();
    $shortcuts = [
        ['admin.product.create', 'fa-plus', 'add_new_product'],
        ['admin.order.index', 'fa-shopping-cart', 'orders'],
        ['admin.abandoned-carts.index', 'fa-shopping-basket', 'abandoned_carts'],
        ['admin.coupon.index', 'fa-ticket', 'coupon'],
        ['admin.slider.index', 'fa-picture-o', 'slider'],
    ];
@endphp

<div class="vv-head">
    <div>
        <h1>{{ trans('main.dashboard') }}</h1>
        <p>{{ now()->format('d M Y') }}</p>
    </div>
    <div class="vv-actions">
        @foreach($shortcuts as [$route, $icon, $label])
            <a href="{{ route($route) }}" class="btn {{ $loop->first ? 'btn-primary' : 'btn-light' }}"><i class="fa {{ $icon }}"></i> {{ trans('main.' . $label) }}</a>
        @endforeach
    </div>
</div>

@if($pending)
    <div class="alert alert-warning d-flex justify-content-between align-items-center">
        <span><i class="fa fa-clock-o"></i> {{ trans('main.pending_orders_notice', ['count' => $pending]) }}</span>
        <a href="{{ route('admin.order.index') }}" class="btn btn-sm btn-primary">{{ trans('main.view_details') }}</a>
    </div>
@endif

<div class="vv-stats">
    @foreach($stats as [$label, $value, $icon])
        <div class="vv-card d-flex justify-content-between align-items-center">
            <div><span>{{ trans('main.' . $label) }}</span><strong>{{ $value }}</strong></div>
            <div class="counter-icon bg-primary-transparent"><i class="fa {{ $icon }} text-primary"></i></div>
        </div>
    @endforeach
</div>

<div class="vv-card">
    <h2>{{ trans('main.recent_orders') }}</h2>
    <div class="table-responsive">
        <table class="table text-nowrap w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ trans('main.user') }}</th>
                    <th>{{ trans('main.total') }}</th>
                    <th>{{ trans('main.status') }}</th>
                    <th>{{ trans('main.time') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->user->name ?? '-' }}</td>
                        <td>{{ number_format((float) $order->total, 2) }}</td>
                        <td><span class="badge bg-primary-transparent">{{ ucfirst($order->order_status ?? '-') }}</span></td>
                        <td>{{ optional($order->created_at)->format('Y-m-d h:i A') }}</td>
                        <td><a href="{{ route('admin.order.show', $order->id) }}" class="btn btn-sm btn-light"><i class="fa fa-eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="vv-empty">{{ trans('main.no_orders_yet') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
