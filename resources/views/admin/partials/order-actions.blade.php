{{-- Edit opens the order page. Only a pending order can be deleted. --}}
<div class="d-flex gap-2">
    @include('admin.partials.row-actions', [
        'edit' => route('admin.order.show', $order->id),
        'delete' => $order->order_status === 'pending' ? route('admin.order.destroy', $order->id) : null,
        'name' => $order->order_code ?: '#' . $order->id,
    ])
    @if($order->order_status === 'pending')
        <form action="{{ route('admin.start_order', $order->id) }}" method="POST" data-confirm="{{ trans('main.start_order_confirm') }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-play"></i> {{ trans('main.start_order') }}</button>
        </form>
    @endif
</div>
