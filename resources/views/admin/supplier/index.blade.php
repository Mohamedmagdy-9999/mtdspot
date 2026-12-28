
@extends('admin.layout')

@section('content')


            {{-- PAGE HEADER --}}
            <div class="page-header">
                <div>
                    <h1 class="page-title">{{ trans('main.suppliers_data') }}</h1>
                    <p class="text-muted mb-0">Manage suppliers and import supplier data.</p>
                </div>

                <div class="ms-auto pageheader-btn">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);">{{ trans('main.suppliers_data') }}</a>
                        </li>
                        <li class="breadcrumb-item active">
                            {{ trans('main.dashboard') }}
                        </li>
                    </ol>
                </div>
            </div>

            <div class="suppliers-container">

                

                

                {{-- ADD SUPPLIER --}}
                <div class="card custom-card">
                    <div class="card-header">
                        <div class="card-title">
                            <i class="fe fe-user-plus me-2"></i>
                            Add New Supplier
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.supplier.store') }}"
                              method="POST"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="row">

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">{{ trans('main.name') }}</label>
                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           value="{{ old('name') }}"
                                           placeholder="{{ trans('main.name') }}">
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">{{ trans('main.email') }}</label>
                                    <input type="email"
                                           name="email"
                                           class="form-control"
                                           value="{{ old('email') }}"
                                           placeholder="{{ trans('main.email') }}">
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label class="form-label">{{ trans('main.phone') }}</label>
                                    <input type="text"
                                           name="phone"
                                           class="form-control"
                                           value="{{ old('phone') }}"
                                           placeholder="{{ trans('main.phone') }}">
                                    @error('phone')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label class="form-label">{{ trans('main.address') }}</label>
                                    <input type="text"
                                           name="address"
                                           class="form-control"
                                           value="{{ old('address') }}"
                                           placeholder="{{ trans('main.address') }}">
                                    @error('address')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label class="form-label">Code</label>
                                    <input type="text"
                                           name="code"
                                           class="form-control"
                                           value="{{ old('code') }}"
                                           placeholder="Supplier Code">
                                    @error('code')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Sheet Name</label>
                                    <input type="text"
                                           name="sheet_name"
                                           class="form-control"
                                           value="{{ old('sheet_name') }}"
                                           placeholder="Sheet Name">
                                    @error('sheet_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">{{ trans('main.image') }}</label>
                                    <input type="file"
                                           name="image"
                                           class="form-control"
                                           accept="image/*">
                                    @error('image')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary px-4">
                                            <i class="fe fe-save me-2"></i>
                                            {{ trans('main.save') }}
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

                {{-- EXCEL IMPORT --}}
                <div class="card custom-card">
                    <div class="card-header">
                        <div class="card-title">
                            <i class="fe fe-upload me-2"></i>
                            Import Suppliers From Excel
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.supplier_import_excel') }}"
                              method="POST"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="row align-items-end">

                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Excel File</label>
                                    <input type="file"
                                           name="data"
                                           class="form-control"
                                           accept=".xlsx,.xls,.csv"
                                           required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fe fe-upload me-2"></i>
                                        Import Excel
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

                {{-- SUPPLIERS TABLE --}}
                <div class="card custom-card">
                    <div class="card-header">
                        <div class="card-title">
                            <i class="fe fe-users me-2"></i>
                            Suppliers List
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="file-datatable"
                                   class="table table-bordered table-hover text-nowrap w-100">

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Code</th>
                                        <th>{{ trans('main.name') }}</th>
                                        <th>{{ trans('main.email') }}</th>
                                        <th>{{ trans('main.phone') }}</th>
                                        <th>{{ trans('main.status') }}</th>
                                        <th>{{ trans('main.action') }}</th>
                                        <th>{{ trans('main.image') }}</th>
                                        <th>{{ trans('main.address') }}</th>
                                        <th>Sheet Name</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($suppliers as $key => $supplier)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>

                                            <td>{{ $supplier->code }}</td>

                                            <td>{{ $supplier->name }}</td>

                                            <td>{{ $supplier->email }}</td>

                                            <td>{{ $supplier->phone }}</td>

                                            <td>
                                                @if($supplier->status == 0)
                                                    <span class="badge bg-success">
                                                        {{ trans('main.active') }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        {{ trans('main.not_active') }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                <a href="{{ route('admin.supplier.edit', $supplier->id) }}"
                                                   class="btn btn-success btn-sm">
                                                    <i class="fe fe-edit me-1"></i>
                                                    {{ trans('main.edit') }}
                                                </a>
                                            </td>

                                            <td>
                                                <img src="{{ asset('suppliers/' . $supplier->image) }}"
                                                     class="supplier-thumbnail"
                                                     alt="Supplier Image">
                                            </td>

                                            <td>{{ $supplier->address }}</td>

                                            <td>{{ $supplier->sheet_name }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

            </div>



@endsection

