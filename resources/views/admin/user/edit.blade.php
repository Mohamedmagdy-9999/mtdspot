@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.edit') }} - {{ $user->name }}</h1></div>

    <div class="vv-card">
        <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="name">{{ trans('main.name') }}</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" maxlength="255" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="email">{{ trans('main.email') }}</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="phone">{{ trans('main.phone') }}</label>
                    <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                </div>
            </div>
            <div class="vv-actions justify-content-end mt-3">
                <a href="{{ route('admin.user.index') }}" class="btn btn-light">{{ trans('main.back') }}</a>
                <button type="submit" class="btn btn-primary px-4">{{ trans('main.update') }}</button>
            </div>
        </form>
    </div>
@endsection
