@extends('admin.layout')

@section('content')
    <div class="vv-head">
        <div>
            <a href="{{ route('admin.position.index') }}" class="vv-back"><i class="fa fa-arrow-left"></i> {{ trans('main.positions') }}</a>
            <h1>{{ $position->localName() }}</h1>
        </div>
    </div>

    <div class="vv-card">
        <form action="{{ route('admin.position.update', $position->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="name_ar">{{ trans('main.arabic_name') }}</label>
                    <input type="text" id="name_ar" name="name_ar" class="form-control" value="{{ old('name_ar', $position->name_ar) }}" maxlength="100" dir="rtl" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="name_en">{{ trans('main.english_name') }}</label>
                    <input type="text" id="name_en" name="name_en" class="form-control" value="{{ old('name_en', $position->name_en) }}" maxlength="100" dir="ltr" required>
                </div>
            </div>
            <div class="vv-actions justify-content-end mt-3">
                <button type="submit" class="btn btn-primary px-4">{{ trans('main.save') }}</button>
            </div>
        </form>
    </div>
@endsection
