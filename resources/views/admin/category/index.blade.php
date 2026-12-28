@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.categories') }}</h1></div>

    @allowed('admin.category.store')
    <div class="vv-card">
        <form action="{{ route('admin.category.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="name_ar">{{ trans('main.arabic_name') }}</label>
                <input type="text" id="name_ar" name="name_ar" class="form-control" value="{{ old('name_ar') }}" dir="rtl" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="name_en">{{ trans('main.english_name') }}</label>
                <input type="text" id="name_en" name="name_en" class="form-control" value="{{ old('name_en') }}" dir="ltr" required>
            </div>
            <div class="col-12">
                <label class="form-label" for="image">{{ trans('main.image') }}</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
            </div>
            </div>
            <div class="vv-actions justify-content-end mt-3">
                <button type="submit" class="btn btn-primary px-4">{{ trans('main.save') }}</button>
            </div>
        </form>
    </div>
    @endallowed

    <div class="vv-card">
        <div class="table-responsive">
            <table id="file-datatable" class="table text-nowrap w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ trans('main.image') }}</th>
                        <th>{{ trans('main.arabic_name') }}</th>
                        <th>{{ trans('main.english_name') }}</th>
                        <th>{{ trans('main.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><img src="{{ asset('categories/' . $category->image) }}" class="vv-thumb" alt=""></td>
                            <td>{{ $category->name_ar }}</td>
                            <td>{{ $category->name_en }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    @include('admin.partials.row-actions', ['resource' => 'category', 'editRoute' => 'admin.category.edit', 'edit' => route('admin.category.edit', $category->id), 'delete' => route('admin.category.destroy', $category->id), 'name' => $category->name_ar])
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
