@extends('admin.layout')

@section('content')

@php
    $user = $cart->user;

    $totalQuantity = $cart->items->sum('quantity');

    $cartTotal = $cart->items->sum(function($item) {
        return ($item->product->price ?? 0) * $item->quantity;
    });
@endphp

<!-- PAGE HEADER -->
<div class="page-header">
    <div>
        <h1 class="page-title">Cart Details</h1>
        <p class="text-muted mb-0">Abandoned cart information and products.</p>
    </div>

    <div class="ms-auto">
        <a href="{{ route('admin.abandoned-carts.index') }}"
           class="btn btn-light">
            <i class="zmdi zmdi-arrow-left"></i> Back
        </a>
    </div>
</div>

<!-- USER INFORMATION -->
<div class="row">

    <div class="col-xl-8 col-lg-7">
        <div class="card">
            <div class="card-header border-bottom">
                <h3 class="card-title">Customer Information</h3>
            </div>

            <div class="card-body">

                <div class="d-flex align-items-center mb-4">

                    @if($user && $user->image)
                        <img src="{{ $user->image_url }}"
                             width="65"
                             height="65"
                             class="rounded-circle me-3"
                             style="object-fit:cover;">
                    @else
                        <div class="avatar avatar-xl bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center">
                            <i class="zmdi zmdi-account fs-24"></i>
                        </div>
                    @endif

                    <div>
                        <h4 class="mb-1">
                            {{ $user->name ?? 'Unknown User' }}
                        </h4>
                        <span class="text-muted">Customer</span>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Email</label>
                        <p class="fw-semibold mb-0">
                            {{ $user->email ?? '-' }}
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Phone</label>
                        <p class="fw-semibold mb-0">
                            {{ $user->phone ?? '-' }}
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Cart Created At</label>
                        <p class="fw-semibold mb-0">
                            {{ optional($cart->created_at)->format('Y-m-d h:i A') }}
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Last Activity</label>
                        <p class="fw-semibold mb-0">
                            {{ optional($cart->updated_at)->format('Y-m-d h:i A') }}
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- CART SUMMARY -->
    <div class="col-xl-4 col-lg-5">

        <div class="card">
            <div class="card-header border-bottom">
                <h3 class="card-title">Cart Summary</h3>
            </div>

            <div class="card-body">

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Products</span>
                    <strong>{{ $cart->items->count() }}</strong>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Total Quantity</span>
                    <strong>{{ $totalQuantity }}</strong>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <h5>Potential Total</h5>
                    <h4 class="text-success">
                        {{ number_format($cartTotal, 2) }} LE
                    </h4>
                </div>

            </div>
        </div>

    </div>

</div>

<!-- PRODUCTS -->
<div class="row">
    <div class="col-xl-12">

        <div class="card">

            <div class="card-header border-bottom">
                <h3 class="card-title">Cart Products</h3>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover text-nowrap">

                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Product ID</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($cart->items as $item)

                                @php
                                    $product = $item->product;

                                    $images = $product->images_urls ?? [];

                                    $image = count($images) ? $images[0] : null;

                                    $price = $product->price ?? 0;

                                    $subtotal = $price * $item->quantity;
                                @endphp

                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <div class="d-flex align-items-center">

                                            @if($image)
                                                <img src="{{ $image }}"
                                                     width="55"
                                                     height="55"
                                                     class="rounded me-3"
                                                     style="object-fit:cover;">
                                            @else
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center"
                                                     style="width:55px;height:55px;">
                                                    <i class="zmdi zmdi-image fs-24 text-muted"></i>
                                                </div>
                                            @endif

                                            <div>
                                                <strong>
                                                    {{ $product->name_ar ?? $product->name ?? 'Unknown Product' }}
                                                </strong>

                                                @if($product)
                                                    <br>
                                                    <small class="text-muted">
                                                        {{ $product->name_en ?? '' }}
                                                    </small>
                                                @endif
                                            </div>

                                        </div>
                                    </td>

                                    <td>{{ $item->product_id }}</td>

                                    <td>
                                        {{ number_format($price, 2) }} LE
                                    </td>

                                    <td>
                                        <span class="badge bg-info">
                                            {{ $item->quantity }}
                                        </span>
                                    </td>

                                    <td>
                                        <strong class="text-success">
                                            {{ number_format($subtotal, 2) }} LE
                                        </strong>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        No products found in this cart.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                        @if($cart->items->count())
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-end">
                                        <strong>Total</strong>
                                    </td>
                                    <td>
                                        <strong class="text-success">
                                            {{ number_format($cartTotal, 2) }} LE
                                        </strong>
                                    </td>
                                </tr>
                            </tfoot>
                        @endif

                    </table>

                </div>

            </div>
        </div>

    </div>
</div>

@endsection
