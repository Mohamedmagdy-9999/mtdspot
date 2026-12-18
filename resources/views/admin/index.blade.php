@extends('admin.layout')

@section('content')

@php
    use App\Models\User;
    use App\Models\Product;
    use App\Models\UserPurchase;
    use App\Models\Supplier;
    use App\Models\Category;

    // Main Statistics
    $totalUsers = User::count();
    $totalProducts = Product::count();
    $totalSuppliers = Supplier::count();
    $totalCategories = Category::count();

    // Orders Statistics
    $totalOrders = UserPurchase::count();
    $totalSales = UserPurchase::sum('total');

    // Current Month
    $monthlyOrders = UserPurchase::whereMonth('created_at', now()->month)
        ->whereYear('created_at', now()->year);

    $monthlyOrdersCount = (clone $monthlyOrders)->count();
    $monthlySales = (clone $monthlyOrders)->sum('total');

    // Average Order Value
    $averageOrder = $totalOrders > 0
        ? $totalSales / $totalOrders
        : 0;

    // Product Statistics
    $productsWithPrices = Product::whereNotNull('price')->count();

    $productsWithoutPrices = Product::whereNull('price')->count();
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="text-muted mb-0">Welcome to Vibe Vamp Admin Panel</p>
    </div>

    <div class="ms-auto">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </div>
</div>

{{-- MAIN STATISTICS --}}
<div class="row">

    {{-- Total Users --}}
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Users</p>
                        <h2 class="fw-bold mb-1">{{ number_format($totalUsers) }}</h2>
                        <small class="text-success">Registered Users</small>
                    </div>
                    <div class="counter-icon bg-primary-transparent rounded-circle">
                        <i class="zmdi zmdi-account text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Orders --}}
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Orders</p>
                        <h2 class="fw-bold mb-1">{{ number_format($totalOrders) }}</h2>
                        <small class="text-info">All Orders</small>
                    </div>
                    <div class="counter-icon bg-info-transparent rounded-circle">
                        <i class="zmdi zmdi-shopping-cart text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Sales --}}
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Sales</p>
                        <h2 class="fw-bold mb-1">
                            {{ number_format($totalSales, 2) }}
                        </h2>
                        <small class="text-success">LE - All Time</small>
                    </div>
                    <div class="counter-icon bg-success-transparent rounded-circle">
                        <i class="zmdi zmdi-money text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Monthly Sales --}}
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Monthly Sales</p>
                        <h2 class="fw-bold mb-1">
                            {{ number_format($monthlySales, 2) }}
                        </h2>
                        <small class="text-warning">
                            {{ now()->format('F Y') }}
                        </small>
                    </div>
                    <div class="counter-icon bg-warning-transparent rounded-circle">
                        <i class="zmdi zmdi-calendar text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Products --}}
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Products</p>
                        <h2 class="fw-bold mb-1">{{ number_format($totalProducts) }}</h2>
                        <small class="text-primary">Products Available</small>
                    </div>
                    <div class="counter-icon bg-primary-transparent rounded-circle">
                        <i class="zmdi zmdi-shopping-basket text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Suppliers --}}
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Suppliers</p>
                        <h2 class="fw-bold mb-1">{{ number_format($totalSuppliers) }}</h2>
                        <small class="text-info">Registered Suppliers</small>
                    </div>
                    <div class="counter-icon bg-info-transparent rounded-circle">
                        <i class="zmdi zmdi-truck text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Categories --}}
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Categories</p>
                        <h2 class="fw-bold mb-1">{{ number_format($totalCategories) }}</h2>
                        <small class="text-success">Product Categories</small>
                    </div>
                    <div class="counter-icon bg-success-transparent rounded-circle">
                        <i class="zmdi zmdi-view-dashboard text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Average Order --}}
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Average Order Value</p>
                        <h2 class="fw-bold mb-1">
                            {{ number_format($averageOrder, 2) }}
                        </h2>
                        <small class="text-warning">LE / Order</small>
                    </div>
                    <div class="counter-icon bg-warning-transparent rounded-circle">
                        <i class="zmdi zmdi-chart text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ADDITIONAL STATISTICS --}}
<div class="row">

    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom">
                <h4 class="card-title mb-0">Monthly Performance</h4>
            </div>

            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Orders This Month</span>
                    <strong>{{ number_format($monthlyOrdersCount) }}</strong>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Sales This Month</span>
                    <strong>{{ number_format($monthlySales, 2) }} LE</strong>
                </div>

                <div class="d-flex justify-content-between">
                    <span class="text-muted">Average Order Value</span>
                    <strong>
                        {{ number_format(
                            $monthlyOrdersCount > 0
                                ? $monthlySales / $monthlyOrdersCount
                                : 0,
                            2
                        ) }} LE
                    </strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom">
                <h4 class="card-title mb-0">Products Overview</h4>
            </div>

            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Total Products</span>
                    <strong>{{ number_format($totalProducts) }}</strong>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Products With Prices</span>
                    <strong class="text-success">
                        {{ number_format($productsWithPrices) }}
                    </strong>
                </div>

                <div class="d-flex justify-content-between">
                    <span class="text-muted">Products Without Prices</span>
                    <strong class="text-danger">
                        {{ number_format($productsWithoutPrices) }}
                    </strong>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
