@extends('admin.layout')

@section('content')
@php
    $shortcuts = [
        ['admin.product.create', 'fa-plus', 'add_new_product'],
        ['admin.report.index', 'fa-bar-chart', 'reports'],
        ['admin.order.index', 'fa-shopping-cart', 'orders'],
        ['admin.coupon.index', 'fa-ticket', 'coupon'],
        ['admin.slider.index', 'fa-picture-o', 'slider'],
    ];
    $shortcuts = array_values(array_filter($shortcuts, function ($s) { return auth()->guard('admin')->user()->canRoute($s[0]); }));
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

<div class="vv-stats">
    @foreach($kpis as [$label, $value, $current, $previous, $compare])
        <div class="vv-card">
            <span>{{ trans('main.' . $label) }}</span>
            <strong>{{ $value }}</strong>
            @if($previous > 0)
                @php($change = ($current - $previous) / $previous * 100)
                <small class="vv-change {{ $change >= 0 ? 'vv-change--up' : 'vv-change--down' }}">
                    <i class="fa {{ $change >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i> <bdi>{{ number_format(abs($change), 1) }}%</bdi> {{ trans('main.' . $compare) }}
                </small>
            @else
                <small class="vv-change">{{ trans('main.rp_no_comparison') }}</small>
            @endif
        </div>
    @endforeach
</div>

<h2 class="vv-section-title">{{ trans('main.rp_needs_attention') }}</h2>
<div class="vv-stats">
    @foreach($attention as [$label, $count, $url, $icon])
        <a href="{{ $url }}" class="vv-card vv-todo {{ $count ? 'vv-todo--active' : '' }}">
            <i class="fa {{ $icon }}"></i>
            <div><span>{{ trans('main.' . $label) }}</span><strong>{{ number_format($count) }}</strong></div>
        </a>
    @endforeach
</div>

@include('admin.partials.chart-columns', ['title' => trans('main.rp_sales_chart_30'), 'points' => $trend])

<div class="vv-grid">
    @foreach($breakdowns as $title => $items)
        @include('admin.partials.chart-bars', ['title' => trans('main.' . $title), 'items' => $items])
    @endforeach
</div>

<h2 class="vv-section-title">{{ trans('main.rp_store_totals') }}</h2>
<div class="vv-stats">
    @foreach($totals as $label => $value)
        <div class="vv-card"><span>{{ trans('main.' . $label) }}</span><strong>{{ $value }}</strong></div>
    @endforeach
</div>

@if($lowStock->count())
    <div class="vv-card">
        <h2>{{ trans('main.rp_low_stock_list') }}</h2>
        <div class="table-responsive">
            <table class="table w-100">
                <thead><tr><th>{{ trans('main.product') }}</th><th>{{ trans('main.rp_stock') }}</th><th></th></tr></thead>
                <tbody>
                    @foreach($lowStock as $product)
                        <tr>
                            <td dir="auto">{{ app()->isLocale('ar') ? $product->name_ar : $product->name_en }}</td>
                            <td><span class="status-badge {{ $product->stock <= 0 ? 'inactive-status' : 'warning-status' }}">{{ (float) $product->stock }}</span></td>
                            @allowed('admin.product.edit')
                            <td class="text-end"><a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-sm btn-light">{{ trans('main.edit') }}</a></td>
                            @endallowed
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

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
                        <td>@include('admin.partials.order-status', ['status' => $order->order_status])</td>
                        <td>{{ optional($order->created_at)->format('Y-m-d h:i A') }}</td>
                        <td>@include('admin.partials.order-actions')</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="vv-empty">{{ trans('main.no_orders_yet') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
