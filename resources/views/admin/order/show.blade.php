@extends('admin.layout')

@section('content')

<div class="app-content main-content mt-0">
    <div class="side-app">
        <div class="main-container container-fluid">

            {{-- PAGE HEADER --}}
            <div class="page-header">
                <div>
                    <h1 class="page-title">Order Details</h1>
                    <p class="text-muted mb-0">
                        View customer information and order details.
                    </p>
                </div>

                <div class="ms-auto pageheader-btn">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.order.index') }}">Orders</a>
                        </li>
                        <li class="breadcrumb-item active">Order Details</li>
                    </ol>
                </div>
            </div>

            {{-- ALERTS --}}
            @if(session()->has('message'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fe fe-check-circle me-2"></i>
                    {{ session('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fe fe-alert-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- ORDER INFORMATION --}}
            <div class="row mb-4">

                <div class="col-xl-4 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Order ID</p>
                                    <h3 class="fw-bold mb-0">#{{ $order->id }}</h3>
                                </div>
                                <div class="avatar avatar-lg bg-primary-transparent rounded-circle">
                                    <i class="fe fe-shopping-bag fs-24 text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Order Status</p>
                                    <h4 class="fw-bold mb-0">
                                        {{ ucfirst($order->order_status) }}
                                    </h4>
                                </div>
                                <div class="avatar avatar-lg bg-warning-transparent rounded-circle">
                                    <i class="fe fe-clock fs-24 text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Order Date</p>
                                    <h5 class="fw-bold mb-0">
                                        {{ $order->created_at->format('Y-m-d') }}
                                    </h5>
                                    <small class="text-muted">
                                        {{ $order->created_at->format('h:i A') }}
                                    </small>
                                </div>
                                <div class="avatar avatar-lg bg-info-transparent rounded-circle">
                                    <i class="fe fe-calendar fs-24 text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- CUSTOMER AND ADDRESS --}}
            <div class="row mb-4">

                {{-- CUSTOMER INFORMATION --}}
                <div class="col-xl-6 col-md-12 mb-3">
                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-header bg-transparent">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-user text-primary me-2"></i>
                                Customer Information
                            </h4>
                        </div>

                        <div class="card-body">

                            @if($order->user)

                                <div class="d-flex align-items-center mb-4">
                                    <div class="avatar avatar-xl bg-primary-transparent rounded-circle me-3">
                                        <i class="fe fe-user fs-30 text-primary"></i>
                                    </div>

                                    <div>
                                        <h4 class="fw-bold mb-1">
                                            {{ $order->user->name ?? '' }}
                                            {{ $order->user->last_name ?? '' }}
                                        </h4>

                                        <span class="text-muted">
                                            Customer #{{ $order->user->id }}
                                        </span>
                                    </div>
                                </div>

                                <div class="border-top pt-3">

                                    <div class="d-flex justify-content-between py-2">
                                        <span class="text-muted">
                                            <i class="fe fe-mail me-2"></i>
                                            Email
                                        </span>
                                        <span class="fw-semibold">
                                            {{ $order->user->email ?? '-' }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between py-2">
                                        <span class="text-muted">
                                            <i class="fe fe-phone me-2"></i>
                                            Phone
                                        </span>
                                        <span class="fw-semibold">
                                            {{ $order->user->phone ?? '-' }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between py-2">
                                        <span class="text-muted">
                                            <i class="fe fe-calendar me-2"></i>
                                            Registered At
                                        </span>
                                        <span class="fw-semibold">
                                            {{ $order->user->created_at ? $order->user->created_at->format('Y-m-d') : '-' }}
                                        </span>
                                    </div>

                                </div>

                            @else

                                <div class="text-center py-4 text-muted">
                                    Customer information not available.
                                </div>

                            @endif

                        </div>
                    </div>
                </div>

                {{-- DELIVERY ADDRESS --}}
                <div class="col-xl-6 col-md-12 mb-3">
                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-header bg-transparent">
                            <h4 class="card-title mb-0">
                                <i class="fe fe-map-pin text-danger me-2"></i>
                                Delivery Address
                            </h4>
                        </div>

                        <div class="card-body">

                            @if($order->address)

                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar avatar-lg bg-danger-transparent rounded-circle me-3">
                                        <i class="fe fe-map-pin fs-24 text-danger"></i>
                                    </div>

                                    <div>
                                        <h5 class="fw-bold mb-1">
                                            {{ $order->address->governorate_name ?? '-' }}
                                        </h5>
                                        <span class="text-muted">
                                            {{ $order->address->city_name ?? '-' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="border-top pt-3">

                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Full Address</small>
                                        <span class="fw-semibold">
                                            {{ $order->address->address ?? '-' }}
                                        </span>
                                    </div>

                                    <div class="row">

                                        <div class="col-6 mb-3">
                                            <small class="text-muted d-block mb-1">Building No.</small>
                                            <strong>{{ $order->address->building_no ?? '-' }}</strong>
                                        </div>

                                        <div class="col-6 mb-3">
                                            <small class="text-muted d-block mb-1">Floor No.</small>
                                            <strong>{{ $order->address->floor_no ?? '-' }}</strong>
                                        </div>

                                        <div class="col-6">
                                            <small class="text-muted d-block mb-1">Flat No.</small>
                                            <strong>{{ $order->address->flat_no ?? '-' }}</strong>
                                        </div>

                                    </div>

                                </div>

                            @else

                                <div class="text-center py-4 text-muted">
                                    Delivery address not available.
                                </div>

                            @endif

                        </div>
                    </div>
                </div>

            </div>

            {{-- PAYMENT INFORMATION --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-transparent">
                    <h4 class="card-title mb-0">
                        <i class="fe fe-credit-card text-success me-2"></i>
                        Payment Information
                    </h4>
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <small class="text-muted d-block mb-1">Payment Method</small>

                            @if($order->status == 1)
                                <span class="badge bg-primary-transparent text-primary p-2">
                                    Visa
                                </span>
                            @else
                                <span class="badge bg-success-transparent text-success p-2">
                                    Cash
                                </span>
                            @endif
                        </div>

                        <div class="col-md-4 mb-3">
                            <small class="text-muted d-block mb-1">Coupon Code</small>
                            <strong>
                                {{ $order->coupon->code ?? 'No Coupon' }}
                            </strong>
                        </div>

                        <div class="col-md-4 mb-3">
                            <small class="text-muted d-block mb-1">Total Products</small>
                            <strong>{{ $order->details->count() }}</strong>
                        </div>

                    </div>

                </div>
            </div>

            {{-- PRODUCTS TABLE --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-transparent">
                    <div>
                        <h4 class="card-title mb-1">
                            <i class="fe fe-package text-primary me-2"></i>
                            Order Products
                        </h4>
                        <small class="text-muted">
                            All products included in this order.
                        </small>
                    </div>
                </div>

                <div class="card-body">

                    @if($order->order_status === 'pending')
                        <form action="{{ route('admin.order.updateQuantity', $order->id) }}"
                              method="POST">
                            @csrf
                            @method('PUT')
                    @endif

                    <div class="table-responsive">

                        <table id="file-datatable"
                               class="table table-bordered text-nowrap key-buttons border-bottom w-100">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ trans('main.product') }}</th>
                                    <th>{{ trans('main.transefer') }}</th>
                                    <th>{{ trans('main.quantity') }}</th>
                                    <th>{{ trans('main.price') }}</th>
                                    <th>{{ trans('main.category') }}</th>
                                    <th>{{ trans('main.supplier') }}</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($order->details as $key => $detail)

                                    <tr>

                                        <td>{{ $key + 1 }}</td>

                                        <td class="fw-semibold">
                                            @if(app()->isLocale('ar'))
                                                {{ $detail->product->name_ar ?? '-' }}
                                            @else
                                                {{ $detail->product->name_en ?? '-' }}
                                            @endif
                                        </td>

                                        <td>{{ $detail->transefer ?? '-' }}</td>

                                        {{-- QUANTITY --}}
                                        <td>
                                            @if($order->order_status === 'pending')

                                                <input type="number"
                                                       name="quantities[{{ $detail->id }}]"
                                                       value="{{ old('quantities.' . $detail->id, $detail->quantity) }}"
                                                       min="1"
                                                       required
                                                       class="form-control text-center"
                                                       style="width: 100px;">

                                            @else

                                                <span class="badge bg-info-transparent text-info p-2">
                                                    {{ $detail->quantity }}
                                                </span>

                                            @endif
                                        </td>

                                        <td>
                                            {{ number_format((float)$detail->price, 2) }}
                                        </td>

                                        <td>
                                            @if(app()->isLocale('ar'))
                                                {{ $detail->category->name_ar ?? '-' }}
                                            @else
                                                {{ $detail->category->name_en ?? '-' }}
                                            @endif
                                        </td>

                                        <td>
                                            {{ $detail->supplier->name ?? '-' }}
                                        </td>

                                        <td class="fw-bold">
                                            {{ number_format((float)$detail->quantity * (float)$detail->price, 2) }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            No products found in this order.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{-- SAVE QUANTITIES BUTTON --}}
                    @if($order->order_status === 'pending')

                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fe fe-save me-2"></i>
                                Save Quantities
                            </button>
                        </div>

                        </form>

                    @endif

                    @if($order->order_status !== 'pending')
                        <div class="alert alert-info mt-3 mb-0">
                            <i class="fe fe-info me-2"></i>
                            Quantities can only be edited while the order is pending.
                        </div>
                    @endif

                </div>

            </div>

            {{-- ORDER SUMMARY --}}
            <div class="row justify-content-end mb-4">

                <div class="col-xl-4 col-lg-5 col-md-6">

                    <div class="card border-0 shadow-sm">

                        <div class="card-header bg-transparent">
                            <h4 class="card-title mb-0">Order Summary</h4>
                        </div>

                        <div class="card-body">

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Products Total</span>
                                <strong>
                                    {{ number_format($order->details->sum(function($detail) {
                                        return (float)$detail->quantity * (float)$detail->price;
                                    }), 2) }}
                                </strong>
                            </div>

                            <div class="border-top pt-3 d-flex justify-content-between">
                                <h5 class="fw-bold">Order Total</h5>
                                <h4 class="fw-bold text-success">
                                    {{ number_format((float)$order->total, 2) }}
                                </h4>
                            </div>

                        </div>
                    </div>

                </div>

            </div>

            {{-- BACK BUTTON --}}
            <div class="mb-4">
                <a href="{{ route('admin.order.index') }}" class="btn btn-secondary">
                    <i class="fe fe-arrow-left me-2"></i>
                    Back to Orders
                </a>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
@endpush