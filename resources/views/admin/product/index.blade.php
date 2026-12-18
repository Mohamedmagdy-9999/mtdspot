 
@extends('admin.layout')

@section('content')

<div class="app-content main-content mt-0">
    <div class="side-app">
        <div class="main-container container-fluid">

            {{-- PAGE HEADER --}}
            <div class="page-header">
                <div>
                    <h1 class="page-title">Products Management</h1>
                    <p class="text-muted mb-0">Manage your products, prices and suppliers.</p>
                </div>

                <div class="ms-auto pageheader-btn">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);">Products</a>
                        </li>
                        <li class="breadcrumb-item active">All Products</li>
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
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1">Total Products</p>
                                    <h3 class="mb-0 fw-bold">{{ $products->count() }}</h3>
                                </div>
                                <div class="avatar avatar-lg bg-primary-transparent rounded-circle">
                                    <i class="fe fe-box fs-24 text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1">Products With Prices</p>
                                    <h3 class="mb-0 fw-bold">
                                        {{ $products->whereNotNull('price')->count() }}
                                    </h3>
                                </div>
                                <div class="avatar avatar-lg bg-success-transparent rounded-circle">
                                    <i class="fe fe-dollar-sign fs-24 text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1">Suppliers</p>
                                    <h3 class="mb-0 fw-bold">
                                        {{ $products->pluck('supplier_id')->filter()->unique()->count() }}
                                    </h3>
                                </div>
                                <div class="avatar avatar-lg bg-info-transparent rounded-circle">
                                    <i class="fe fe-truck fs-24 text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- IMPORT EXCEL --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-transparent">
                    <div>
                        <h4 class="card-title mb-1">
                            <i class="fe fe-upload-cloud me-2 text-primary"></i>
                            Import Products
                        </h4>
                        <small class="text-muted">Upload an Excel file to import products.</small>
                    </div>
                </div>

                <div class="card-body">

                    <form action="{{ url('product_import_excel') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="row align-items-end">

                            <div class="col-lg-8 mb-3">
                                <label class="form-label fw-semibold">Excel File</label>

                                <input type="file"
                                       class="form-control"
                                       name="data"
                                       accept=".xlsx,.xls,.csv"
                                       required>

                                <small class="text-muted">
                                    Supported formats: XLSX, XLS, CSV
                                </small>
                            </div>

                            <div class="col-lg-4 mb-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fe fe-upload me-2"></i>
                                    Import Products
                                </button>
                            </div>

                        </div>

                    </form>

                </div>
            </div>

            {{-- PRODUCTS TABLE --}}
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-transparent d-flex align-items-center justify-content-between flex-wrap">

                    <div>
                        <h4 class="card-title mb-1">Products List</h4>
                        <small class="text-muted">View and manage all your products.</small>
                    </div>

                    <a href="{{ route('admin.product.create') }}" class="btn btn-primary">
                        <i class="fe fe-plus me-2"></i>
                        Add New Product
                    </a>

                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table id="file-datatable"
                               class="table table-bordered text-nowrap key-buttons border-bottom w-100">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ trans('main.arabic_name') }}</th>
                                    <th>{{ trans('main.english_name') }}</th>
                                    <th>{{ trans('main.supplier_price') }}</th>
                                    <th>{{ trans('main.price') }}</th>
                                    <th>{{ trans('main.category') }}</th>
                                    <th>{{ trans('main.supplier') }}</th>
                                    <th>{{ trans('main.action') }}</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($products as $key => $product)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td class="fw-semibold">
                                            {{ $product->name_ar }}
                                        </td>

                                        <td>
                                            {{ $product->name_en }}
                                        </td>

                                        <td>
                                            {{ number_format((float)$product->supplier_price, 2) }}
                                        </td>

                                        <td>
                                            <span class="badge bg-success-transparent text-success">
                                                {{ number_format((float)$product->price, 2) }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $product->category->name_ar ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $product->supplier->name ?? '-' }}
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center justify-content-center gap-2">

                                                <a href="{{ route('admin.product.edit', $product->id) }}"
                                                   class="btn btn-sm btn-primary"
                                                   title="Edit">
                                                    <i class="fe fe-edit"></i>
                                                </a>

                                                <form action="{{ route('admin.product.destroy', $product->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this product?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-danger"
                                                            title="Delete">
                                                        <i class="fe fe-trash-2"></i>
                                                    </button>

                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="fe fe-package fs-30 d-block mb-2"></i>
                                            No products found.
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