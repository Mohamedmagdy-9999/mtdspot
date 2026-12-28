@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.edit_color') }}</h1></div>

    <div class="vv-card">
        <form action="{{ route('admin.color.update', $color->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label" for="name">{{ trans('main.name') }}</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $color->name) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="color">{{ trans('main.color') }}</label>
                <input type="color" id="color" name="color" class="form-control" value="{{ old('color', $color->color) }}" style="max-width: 90px">
            </div>
            </div>
            <div class="vv-actions justify-content-end mt-3">
                <a href="{{ route('admin.color.index') }}" class="btn btn-light">{{ trans('main.back') }}</a>
                <button type="submit" class="btn btn-primary px-4">{{ trans('main.update') }}</button>
            </div>
        </form>
    </div>
@endsection
