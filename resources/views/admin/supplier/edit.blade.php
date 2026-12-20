
@extends('admin.layout')

@section('content')

            {{-- PAGE HEADER --}}
            <div class="page-header">
                <div>
                    <h1 class="page-title">{{ trans('main.edit_supplier_data') }}</h1>
                    <p class="text-muted mb-0">
                        Update supplier information and account settings.
                    </p>
                </div>

                <div class="ms-auto pageheader-btn">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);">
                                {{ trans('main.suppliers_data') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            {{ $supplier->name }}
                        </li>
                    </ol>
                </div>
            </div>

            <div class="edit-supplier-container">

                {{-- SUCCESS MESSAGE --}}
                @if (session()->has('message'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- VALIDATION ERRORS --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card custom-card">

                    <div class="card-header">
                        <div class="card-title">
                            <i class="fe fe-edit me-2"></i>
                            {{ trans('main.edit_supplier_data') }}
                        </div>
                    </div>

                    <div class="card-body">

                        {{-- CURRENT IMAGE --}}
                        <div class="current-image-section">
                            <label class="form-label d-block">
                                {{ trans('main.image') }}
                            </label>

                            <img src="{{ asset('suppliers/' . $supplier->image) }}" style="width:200px;" alt="Supplier Image">
                                 
                                 
                        </div>

                        <hr class="my-4">

                        {{-- UPDATE FORM --}}
                        <form action="{{ route('admin.supplier.update', $supplier->id) }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            <div class="row">

                                {{-- Name --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">
                                        {{ trans('main.name') }}
                                    </label>

                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           value="{{ old('name', $supplier->name) }}"
                                           placeholder="{{ trans('main.name') }}">

                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">
                                        {{ trans('main.email') }}
                                    </label>

                                    <input type="email"
                                           name="email"
                                           class="form-control"
                                           value="{{ old('email', $supplier->email) }}"
                                           placeholder="{{ trans('main.email') }}">

                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Phone --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">
                                        {{ trans('main.phone') }}
                                    </label>

                                    <input type="text"
                                           name="phone"
                                           class="form-control"
                                           value="{{ old('phone', $supplier->phone) }}"
                                           placeholder="{{ trans('main.phone') }}">

                                    @error('phone')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Address --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">
                                        {{ trans('main.address') }}
                                    </label>

                                    <input type="text"
                                           name="address"
                                           class="form-control"
                                           value="{{ old('address', $supplier->address) }}"
                                           placeholder="{{ trans('main.address') }}">

                                    @error('address')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Code --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Code</label>

                                    <input type="text"
                                           name="code"
                                           class="form-control"
                                           value="{{ old('code', $supplier->code) }}"
                                           placeholder="Supplier Code">

                                    @error('code')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Sheet Name --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Sheet Name</label>

                                    <input type="text"
                                           name="sheet_name"
                                           class="form-control"
                                           value="{{ old('sheet_name', $supplier->sheet_name) }}"
                                           placeholder="Sheet Name">

                                    @error('sheet_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Image --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">
                                        {{ trans('main.image') }}
                                    </label>

                                    <input type="file"
                                           name="image"
                                           class="form-control"
                                           accept="image/*">

                                    <small class="text-muted">
                                        Leave empty to keep the current image.
                                    </small>

                                    @error('image')
                                        <small class="text-danger d-block">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Status --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">
                                        {{ trans('main.status') }}
                                    </label>

                                    <select name="status" class="form-control form-select">
                                        <option value="0"
                                            {{ old('status', $supplier->status) == 0 ? 'selected' : '' }}>
                                            {{ trans('main.active') }}
                                        </option>

                                        <option value="1"
                                            {{ old('status', $supplier->status) == 1 ? 'selected' : '' }}>
                                            {{ trans('main.not_active') }}
                                        </option>
                                    </select>

                                    @error('status')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Password --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Password</label>

                                    <input type="password"
                                           name="password"
                                           class="form-control"
                                           placeholder="Enter new password if needed"
                                           autocomplete="new-password">

                                    <small class="text-muted">
                                        Leave empty if you don't want to change the password.
                                    </small>

                                    @error('password')
                                        <small class="text-danger d-block">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>

                            {{-- BUTTONS --}}
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fe fe-save me-2"></i>
                                    {{ trans('main.update') }}
                                </button>

                                <a href="{{ route('admin.supplier.index') }}"
                                   class="btn btn-light border px-4">
                                    <i class="fe fe-arrow-left me-2"></i>
                                    Back
                                </a>
                            </div>

                        </form>

                    </div>
                </div>

            </div>

  

@endsection

@push('styles')
<style>
    .edit-supplier-page .edit-supplier-container {
        width: 90%;
        margin: 0 auto;
    }

    .edit-supplier-page .custom-card {
        border: 1px solid #e9edf4;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
        margin-bottom: 25px;
        overflow: hidden;
    }

    .edit-supplier-page .card-header {
        background: #fff;
        border-bottom: 1px solid #edf0f5;
        padding: 18px 22px;
    }

    .edit-supplier-page .card-title {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin: 0;
    }

    .edit-supplier-page .card-body {
        padding: 25px;
    }

    .edit-supplier-page .form-label {
        font-weight: 600;
        color: #444;
        margin-bottom: 8px;
    }

    .edit-supplier-page .form-control {
        min-height: 42px;
        border-radius: 6px;
        border-color: #e2e6ed;
    }

    .edit-supplier-page .form-control:focus {
        border-color: #6259ca;
        box-shadow: 0 0 0 2px rgba(98, 89, 202, 0.08);
    }

    .edit-supplier-page .supplier-current-image {
        width: 100px;
        height: 60px;
        object-fit: contain;
        border-radius: 6px;
        border: 1px solid #e9edf4;
        padding: 3px;
        background: #fff;
    }

    .edit-supplier-page .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        border-top: 1px solid #edf0f5;
        padding-top: 20px;
        margin-top: 10px;
    }

    .edit-supplier-page .btn-primary {
        background: #6259ca;
        border-color: #6259ca;
        border-radius: 6px;
        font-weight: 600;
        padding: 9px 20px;
    }

    .edit-supplier-page .btn-primary:hover {
        background: #5047b5;
        border-color: #5047b5;
    }

    .edit-supplier-page .btn {
        border-radius: 6px;
    }

    @media (max-width: 768px) {
        .edit-supplier-page .edit-supplier-container {
            width: 100%;
        }

        .edit-supplier-page .card-body {
            padding: 15px;
        }

        .edit-supplier-page .supplier-current-image {
            width: 80px;
            height: 50px;
        }

        .edit-supplier-page .form-actions {
            flex-direction: column;
        }

        .edit-supplier-page .form-actions .btn {
            width: 100%;
        }
    }
</style>
@endpush
