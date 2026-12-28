```php
@extends('admin.layout')

@section('content')

<div class="vv-head">
    <div>
        <h1>{{ trans('main.abandoned_carts') }}</h1>
        <p>{{ trans('main.abandoned_carts_desc') }}</p>
    </div>
</div>

<div class="vv-stats">
    <div class="vv-card"><span>{{ trans('main.total_abandoned_carts') }}</span><strong>{{ number_format($totalCarts) }}</strong></div>
    <div class="vv-card"><span>{{ trans('main.total_users') }}</span><strong>{{ number_format($totalUsers) }}</strong></div>
    <div class="vv-card"><span>{{ trans('main.products_quantity') }}</span><strong>{{ number_format($totalItems) }}</strong></div>
    <div class="vv-card"><span>{{ trans('main.potential_revenue') }}</span><strong>{{ number_format($potentialRevenue, 2) }} {{ trans('main.le') }}</strong></div>
</div>

<div class="vv-card">
    <form action="{{ route('admin.abandoned-carts.index') }}" method="GET" class="vv-search">
        <input type="search" name="search" class="form-control" placeholder="{{ trans('main.search_user_cart') }}" value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> {{ trans('main.search') }}</button>
        <a href="{{ route('admin.abandoned-carts.index') }}" class="btn btn-light d-inline-flex align-items-center">{{ trans('main.reset') }}</a>
    </form>

    <div class="table-responsive">
        <table class="table text-nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ trans('main.customer') }}</th>
                    <th>{{ trans('main.products') }}</th>
                    <th>{{ trans('main.total_quantity') }}</th>
                    <th>{{ trans('main.cart_value') }}</th>
                    <th>{{ trans('main.last_activity') }}</th>
                    <th class="vv-col-actions">{{ trans('main.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($carts as $cart)
                    @php
                        $user = $cart->user;
                        $cartTotal = $cart->items->sum(function ($item) {
                            return (float) ($item->product->price ?? 0) * $item->quantity;
                        });
                    @endphp
                    <tr>
                        <td>{{ $carts->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="vv-person">
                                <span class="vv-avatar">{{ mb_strtoupper(mb_substr($user->name ?? '?', 0, 1)) }}</span>
                                <div>
                                    <b>{{ $user->name ?? trans('main.unknown_user') }}</b>
                                    <small dir="ltr">{{ collect([$user->phone ?? null, $user->email ?? null])->filter()->implode(' · ') }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $cart->items->count() }}</td>
                        <td>{{ $cart->items->sum('quantity') }}</td>
                        <td class="fw-bold">{{ number_format($cartTotal, 2) }} {{ trans('main.le') }}</td>
                        <td dir="ltr">{{ optional($cart->updated_at)->format('Y-m-d h:i A') }}</td>
                        <td class="vv-col-actions">@include('admin.partials.row-actions', ['resource' => 'abandoned-carts', 'editRoute' => 'admin.abandoned-carts.show', 'edit' => route('admin.abandoned-carts.show', $cart->id), 'delete' => route('admin.abandoned-carts.destroy', $cart->id), 'name' => $user->name ?? ''])</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="vv-empty">
                            <b class="d-block">{{ trans('main.no_abandoned_carts') }}</b>
                            {{ trans('main.no_abandoned_carts_desc') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $carts->links('pagination::bootstrap-4') }}</div>
</div>

@endsection
