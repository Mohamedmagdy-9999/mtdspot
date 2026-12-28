@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.edit') }} - {{ $item->name }}</h1></div>

    <div class="vv-card">
        <form action="{{ route('admin.notifications.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label" for="name">{{ trans('main.name') }}</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $item->name) }}" required>
                </div>
                <div class="col-md-7">
                    <label class="form-label" for="desc">{{ trans('main.desc') }}</label>
                    <input type="text" id="desc" name="desc" class="form-control" value="{{ old('desc', $item->desc) }}" required>
                </div>
            </div>
            <div class="vv-actions justify-content-end mt-3">
                <a href="{{ route('admin.notifications.index') }}" class="btn btn-light">{{ trans('main.back') }}</a>
                <button type="submit" class="btn btn-primary px-4">{{ trans('main.update') }}</button>
            </div>
        </form>
    </div>
@endsection
