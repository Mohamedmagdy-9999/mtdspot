@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.edit') }} - {{ $slider->name_en ?? trans('main.slider') }}</h1></div>

    <div class="vv-card">
        <form action="{{ route('admin.slider.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.slider._form')
            <div class="vv-actions justify-content-end mt-3">
                <a href="{{ route('admin.slider.index') }}" class="btn btn-light">{{ trans('main.back') }}</a>
                <button type="submit" class="btn btn-primary px-4">{{ trans('main.update') }}</button>
            </div>
        </form>
    </div>
@endsection
