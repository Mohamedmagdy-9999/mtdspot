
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

