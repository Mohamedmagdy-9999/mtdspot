
@extends('admin.layout')

@section('content')


<div class="vv-head">
    <div>
        <h1>{{ trans('main.suppliers_data') }}</h1>
        <p>{{ trans('main.suppliers_desc') }}</p>
    </div>
    <div class="vv-actions">
        @allowed('admin.supplier_import_excel')
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#supplier-import">
            <i class="fa fa-upload"></i> {{ trans('main.import_excel') }}
        </button>
        @endallowed
        @allowed('admin.supplier.store')
        <button type="button" class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#supplier-form">
            <i class="fa fa-plus"></i> {{ trans('main.add_supplier') }}
        </button>
        @endallowed
    </div>
</div>

@allowed('admin.supplier_import_excel')
<div class="collapse {{ $errors->has('data') ? 'show' : '' }}" id="supplier-import">
    <div class="vv-card">
        <h2>{{ trans('main.import_excel') }}</h2>
        <form action="{{ route('admin.supplier_import_excel') }}" method="POST" enctype="multipart/form-data" class="row g-2">
            @csrf
            <div class="col-md-9"><input type="file" name="data" class="form-control" accept=".xlsx,.xls,.csv" required></div>
            <div class="col-md-3"><button type="submit" class="btn btn-primary w-100 h-100"><i class="fa fa-upload"></i> {{ trans('main.upload') }}</button></div>
        </form>
    </div>
</div>
@endallowed

@allowed('admin.supplier.store')
<div class="collapse {{ ($errors->any() && !$errors->has('data')) || $suppliers->isEmpty() ? 'show' : '' }}" id="supplier-form">
    <div class="vv-card">
        <h2>{{ trans('main.add_supplier') }}</h2>
        <form action="{{ route('admin.supplier.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="name">{{ trans('main.name') }}</label>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="email">{{ trans('main.email') }}</label>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="phone">{{ trans('main.phone') }}</label>
                <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="code">{{ trans('main.code') }}</label>
                <input type="text" id="code" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code') }}">
                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="sheet_name">{{ trans('main.sheet_name') }}</label>
                <input type="text" id="sheet_name" name="sheet_name" class="form-control @error('sheet_name') is-invalid @enderror" value="{{ old('sheet_name') }}">
                @error('sheet_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="image">{{ trans('main.image') }}</label>
                <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="address">{{ trans('main.address') }}</label>
                <input type="text" id="address" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}">
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            </div>
            <div class="vv-actions justify-content-end mt-3">
                <button type="submit" class="btn btn-primary px-4">{{ trans('main.save') }}</button>
            </div>
        </form>
    </div>
</div>
@endallowed

<div class="vv-card">
    <div class="table-responsive">
        <table id="file-datatable" class="table text-nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ trans('main.supplier') }}</th>
                    <th>{{ trans('main.code') }}</th>
                    <th>{{ trans('main.phone') }}</th>
                    <th>{{ trans('main.address') }}</th>
                    <th>{{ trans('main.sheet_name') }}</th>
                    <th>{{ trans('main.status') }}</th>
                    <th>{{ trans('main.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($suppliers as $supplier)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="vv-person">
                                @if($supplier->image)
                                    <img src="{{ asset('suppliers/' . $supplier->image) }}" class="vv-avatar" alt="">
                                @else
                                    <span class="vv-avatar">{{ mb_strtoupper(mb_substr($supplier->name, 0, 1)) }}</span>
                                @endif
                                <div><b>{{ $supplier->name }}</b><small>{{ $supplier->email }}</small></div>
                            </div>
                        </td>
                        <td>{{ $supplier->code }}</td>
                        <td dir="ltr">{{ $supplier->phone }}</td>
                        <td class="text-wrap">{{ $supplier->address }}</td>
                        <td>{{ $supplier->sheet_name }}</td>
                        <td><span class="status-badge {{ $supplier->status == 0 ? 'active-status' : 'inactive-status' }}">{{ $supplier->status == 0 ? trans('main.active') : trans('main.not_active') }}</span></td>
                        <td>@include('admin.partials.row-actions', ['resource' => 'supplier', 'editRoute' => 'admin.supplier.edit', 'edit' => route('admin.supplier.edit', $supplier->id), 'delete' => route('admin.supplier.destroy', $supplier->id), 'name' => $supplier->name])</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
