@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.slider') }}</h1></div>

    <div class="vv-card"><img src="{{ $slider->image_url }}" style="max-width:420px;border-radius:12px" alt=""></div>
    <div class="vv-card">
        <form action="{{ route('admin.slider.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="image">{{ trans('main.image') }}</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
            </div>
            </div>
            <div class="vv-actions justify-content-end mt-3">
                <a href="{{ route('admin.slider.index') }}" class="btn btn-light">{{ trans('main.back') }}</a>
                <button type="submit" class="btn btn-primary px-4">{{ trans('main.update') }}</button>
            </div>
        </form>
    </div>
@endsection
