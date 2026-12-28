@extends('admin.layout')

@section('content')
<div class="vv-head">
    <div>
        <h1>{{ trans('main.orders') }}</h1>
        <p>{{ trans('main.orders_desc') }}</p>
    </div>
</div>

<div class="vv-stats">
    <div class="vv-card"><span>{{ trans('main.total_orders') }}</span><strong>{{ $orders->count() }}</strong></div>
    <div class="vv-card"><span>{{ trans('main.pending_orders') }}</span><strong>{{ $orders->where('order_status', 'pending')->count() }}</strong></div>
    <div class="vv-card"><span>{{ trans('main.other_orders') }}</span><strong>{{ $orders->where('order_status', '!=', 'pending')->count() }}</strong></div>
</div>

<div class="vv-card">
    <div class="table-responsive">
        <table id="file-datatable" class="table text-nowrap">
            <thead>
                <tr>
                    <th>{{ trans('main.order') }}</th>
                    <th>{{ trans('main.customer') }}</th>
                    <th>{{ trans('main.total') }}</th>
                    <th>{{ trans('main.payment') }}</th>
                    <th>{{ trans('main.status') }}</th>
                    <th>{{ trans('main.coupon') }}</th>
                    <th>{{ trans('main.time') }}</th>
                    <th>{{ trans('main.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td><a href="{{ route('admin.order.show', $order->id) }}" class="fw-bold" dir="ltr">{{ $order->order_code ?: '#' . $order->id }}</a></td>
                        <td>
                            <div class="vv-person">
                                <span class="vv-avatar">{{ mb_strtoupper(mb_substr($order->user->name ?? '?', 0, 1)) }}</span>
                                <div><b>{{ $order->user->name ?? '-' }} {{ $order->user->last_name ?? '' }}</b><small dir="ltr">{{ $order->user->phone ?? '' }}</small></div>
                            </div>
                        </td>
                        <td class="fw-bold" data-order="{{ (float) ($order->total_after_coupon ?: $order->total) }}" dir="ltr">{{ number_format((float) ($order->total_after_coupon ?: $order->total), 2) }}</td>
                        <td>{{ $order->status == 1 ? trans('main.visa') : trans('main.cash') }}</td>
                        <td>@include('admin.partials.order-status', ['status' => $order->order_status])</td>
                        <td>{{ $order->coupon->code ?? '-' }}</td>
                        <td data-order="{{ optional($order->created_at)->timestamp }}" dir="ltr">
                            {{ optional($order->created_at)->format('Y-m-d') }}
                            <small class="text-muted d-block">{{ optional($order->created_at)->format('h:i A') }}</small>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.order.show', $order->id) }}" class="vv-icon-btn" title="{{ trans('main.details') }}" aria-label="{{ trans('main.details') }}"><i class="fa fa-eye"></i></a>
                                @if($order->order_status == 'pending')
                                    <form action="{{ route('admin.start_order', $order->id) }}" method="POST" data-confirm="{{ trans('main.start_order_confirm') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-play"></i> {{ trans('main.start_order') }}</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
