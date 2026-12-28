@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.edit_category') }} {{ $category->name_ar }}</h1></div>

    <div class="vv-card">
        <form action="{{ route('admin.category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="name_ar">{{ trans('main.arabic_name') }}</label>
                <input type="text" id="name_ar" name="name_ar" class="form-control" value="{{ old('name_ar', $category->name_ar) }}" dir="rtl" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="name_en">{{ trans('main.english_name') }}</label>
                <input type="text" id="name_en" name="name_en" class="form-control" value="{{ old('name_en', $category->name_en) }}" dir="ltr" required>
            </div>
            <div class="col-12">
                <label class="form-label" for="image">{{ trans('main.image') }}</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                @if($category->image)
                    <div class="vv-previews"><img src="{{ asset('categories/' . $category->image) }}" alt=""></div>
                @endif
            </div>
            </div>
            <div class="vv-actions justify-content-end mt-3">
                <a href="{{ route('admin.category.index') }}" class="btn btn-light">{{ trans('main.back') }}</a>
                <button type="submit" class="btn btn-primary px-4">{{ trans('main.update') }}</button>
            </div>
        </form>
    </div>
@endsection
