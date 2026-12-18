@extends('admin.layout')

@section('content')

<!-- PAGE HEADER -->
<div class="page-header">
    <div>
        <h1 class="page-title">Abandoned Carts</h1>
        <p class="text-muted mb-0">
            Users who added products to their cart but didn't complete checkout.
        </p>
    </div>

    <div class="ms-auto pageheader-btn">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ url('/admin/dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item active">Abandoned Carts</li>
        </ol>
    </div>
</div>

<!-- STATISTICS -->
<div class="row">

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
        <div class="card overflow-hidden">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Abandoned Carts</p>
                        <h3 class="fw-bold mb-0">{{ number_format($totalCarts) }}</h3>
                    </div>
                    <div class="counter-icon bg-primary text-white">
                        <i class="zmdi zmdi-shopping-cart"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
        <div class="card overflow-hidden">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Users</p>
                        <h3 class="fw-bold mb-0">{{ number_format($totalUsers) }}</h3>
                    </div>
                    <div class="counter-icon bg-success text-white">
                        <i class="zmdi zmdi-accounts"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
        <div class="card overflow-hidden">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Products Quantity</p>
                        <h3 class="fw-bold mb-0">{{ number_format($totalItems) }}</h3>
                    </div>
                    <div class="counter-icon bg-warning text-white">
                        <i class="zmdi zmdi-shopping-basket"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
        <div class="card overflow-hidden">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Potential Revenue</p>
                        <h3 class="fw-bold mb-0">
                            {{ number_format($potentialRevenue, 2) }}
                            <small class="fs-12">LE</small>
                        </h3>
                    </div>
                    <div class="counter-icon bg-info text-white">
                        <i class="zmdi zmdi-money"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- ABANDONED CARTS TABLE -->
<div class="row">
    <div class="col-xl-12 col-md-12">

        <div class="card">

            <div class="card-header border-bottom">
                <div>
                    <h3 class="card-title">Abandoned Carts List</h3>
                    <span class="text-muted fs-12">
                        Manage users with uncompleted shopping carts.
                    </span>
                </div>
            </div>

            <div class="card-body">

                <!-- SEARCH -->
                <form action="{{ route('admin.abandoned-carts.index') }}"
                      method="GET"
                      class="row mb-4">

                    <div class="col-md-5">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search by user name, email or phone..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fe fe-search"></i> Search
                        </button>
                    </div>

                    <div class="col-md-2">
                        <a href="{{ route('admin.abandoned-carts.index') }}"
                           class="btn btn-light w-100">
                            Reset
                        </a>
                    </div>

                </form>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover text-nowrap mb-0">

                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Products</th>
                                <th>Total Quantity</th>
                                <th>Cart Value</th>
                                <th>Last Activity</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($carts as $cart)

                                @php
                                    $user = $cart->user;

                                    $itemsCount = $cart->items->count();

                                    $totalQuantity = $cart->items->sum('quantity');

                                    $cartTotal = $cart->items->sum(function($item) {
                                        return ($item->product->price ?? 0) * $item->quantity;
                                    });
                                @endphp

                                <tr>

                                    <td>{{ $carts->firstItem() + $loop->index }}</td>

                                    <td>
                                        <div class="d-flex align-items-center">

                                            @if($user && $user->image)
                                                <img src="{{ $user->image_url }}"
                                                     class="rounded-circle me-2"
                                                     width="35"
                                                     height="35"
                                                     style="object-fit:cover;">
                                            @else
                                                <div class="avatar avatar-md me-2 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="zmdi zmdi-account"></i>
                                                </div>
                                            @endif

                                            <strong>
                                                {{ $user->name ?? 'Unknown User' }}
                                            </strong>

                                        </div>
                                    </td>

                                    <td>{{ $user->email ?? '-' }}</td>

                                    <td>{{ $user->phone ?? '-' }}</td>

                                    <td>
                                        <span class="badge bg-info">
                                            {{ $itemsCount }} Products
                                        </span>
                                    </td>

                                    <td>
                                        {{ $totalQuantity }}
                                    </td>

                                    <td>
                                        <strong class="text-success">
                                            {{ number_format($cartTotal, 2) }} LE
                                        </strong>
                                    </td>

                                    <td>
                                        {{ optional($cart->updated_at)->format('Y-m-d h:i A') }}
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.abandoned-carts.show', $cart->id) }}"
                                           class="btn btn-sm btn-primary">
                                            <i class="zmdi zmdi-eye"></i>
                                            View Details
                                        </a>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <i class="zmdi zmdi-shopping-cart fs-40 text-muted"></i>

                                        <h5 class="mt-3">No Abandoned Carts Found</h5>

                                        <p class="text-muted mb-0">
                                            There are currently no users with uncompleted carts.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- PAGINATION -->
                <div class="mt-4">
                    {{ $carts->links() }}
                </div>

            </div>

        </div>

    </div>
</div>

@endsection
