 @extends('admin.layout')

@section('content')

<div class="app-content main-content mt-0">
    <div class="side-app">
        <div class="main-container container-fluid">

            {{-- PAGE HEADER --}}
            <div class="page-header">
                <div>
                    <h1 class="page-title">Orders Management</h1>
                    <p class="text-muted mb-0">Manage and track all customer orders.</p>
                </div>

                <div class="ms-auto pageheader-btn">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);">{{ trans('main.orders') }}</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Orders List
                        </li>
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

            {{-- STATISTICS --}}
            <div class="row mb-4">

                <div class="col-xl-4 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total Orders</p>
                                    <h3 class="fw-bold mb-0">{{ $orders->count() }}</h3>
                                </div>
                                <div class="avatar avatar-lg bg-primary-transparent rounded-circle">
                                    <i class="fe fe-shopping-cart fs-24 text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Pending Orders</p>
                                    <h3 class="fw-bold mb-0">
                                        {{ $orders->where('order_status', 'pending')->count() }}
                                    </h3>
                                </div>
                                <div class="avatar avatar-lg bg-warning-transparent rounded-circle">
                                    <i class="fe fe-clock fs-24 text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Other Orders</p>
                                    <h3 class="fw-bold mb-0">
                                        {{ $orders->where('order_status', '!=', 'pending')->count() }}
                                    </h3>
                                </div>
                                <div class="avatar avatar-lg bg-success-transparent rounded-circle">
                                    <i class="fe fe-check-circle fs-24 text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ORDERS TABLE --}}
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-transparent d-flex align-items-center justify-content-between flex-wrap">

                    <div>
                        <h4 class="card-title mb-1">Orders List</h4>
                        <small class="text-muted">View order information and manage order processing.</small>
                    </div>

                    <div class="mt-2">
                        <span class="badge bg-primary-transparent text-primary p-2">
                            {{ $orders->count() }} Orders
                        </span>
                    </div>

                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table id="file-datatable"
                               class="table table-bordered text-nowrap key-buttons border-bottom w-100">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ trans('main.name') }}</th>
                                    <th>{{ trans('main.total') }}</th>
                                    <th>{{ trans('main.type') }}</th>
                                    <th>{{ trans('main.status') }}</th>
                                    <th>{{ trans('main.coupon') }}</th>
                                    <th>{{ trans('main.time') }}</th>
                                    <th>{{ trans('main.action') }}</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($orders as $key => $order)

                                    <tr>

                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm bg-primary-transparent rounded-circle me-2">
                                                    <i class="fe fe-user text-primary"></i>
                                                </div>

                                                <div>
                                                    <span class="fw-semibold">
                                                        {{ $order->user->name ?? '' }}
                                                        {{ $order->user->last_name ?? '' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="fw-bold">
                                                {{ number_format((float)$order->total, 2) }}
                                            </span>
                                        </td>

                                        <td>
                                            @if($order->status == 1)
                                                <span class="badge bg-primary-transparent text-primary">
                                                    <i class="fe fe-credit-card me-1"></i>
                                                    Visa
                                                </span>
                                            @else
                                                <span class="badge bg-success-transparent text-success">
                                                    <i class="fe fe-dollar-sign me-1"></i>
                                                    Cash
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @php
                                                $status = strtolower($order->order_status ?? '');
                                                $statusClass = 'bg-secondary-transparent text-secondary';

                                                if ($status == 'pending') {
                                                    $statusClass = 'bg-warning-transparent text-warning';
                                                } elseif ($status == 'completed') {
                                                    $statusClass = 'bg-success-transparent text-success';
                                                } elseif ($status == 'cancelled') {
                                                    $statusClass = 'bg-danger-transparent text-danger';
                                                } elseif ($status == 'processing' || $status == 'in progress') {
                                                    $statusClass = 'bg-info-transparent text-info';
                                                }
                                            @endphp

                                            <span class="badge {{ $statusClass }} p-2">
                                                {{ ucfirst($order->order_status) }}
                                            </span>
                                        </td>

                                        <td>
                                            @if($order->coupon)
                                                <span class="badge bg-info-transparent text-info">
                                                    {{ $order->coupon->code }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div>
                                                <span class="fw-semibold">
                                                    {{ $order->created_at->format('Y-m-d') }}
                                                </span>
                                                <small class="text-muted d-block">
                                                    {{ $order->created_at->format('h:i A') }}
                                                </small>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center justify-content-center gap-2">

                                                <a href="{{ route('admin.order.show', $order->id) }}"
                                                   class="btn btn-sm btn-success"
                                                   title="Order Details">
                                                    <i class="fe fe-eye me-1"></i>
                                                    Details
                                                </a>

                                                @if($order->order_status == "pending")

                                                    <form action="{{ route('admin.start_order', $order->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Are you sure you want to start this order?')">

                                                        @csrf

                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="fe fe-play me-1"></i>
                                                            Start Order
                                                        </button>

                                                    </form>

                                                @endif

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="fe fe-shopping-cart fs-30 text-muted d-block mb-2"></i>
                                            <h5>No Orders Found</h5>
                                            <p class="text-muted mb-0">
                                                There are no orders available at the moment.
                                            </p>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
@endpush