@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.edit_coupon') }}</h1></div>

    <div class="vv-card">
        <form action="{{ route('admin.coupon.update', $coupon->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="code">{{ trans('main.code') }}</label>
                <input type="text" id="code" name="code" class="form-control" value="{{ old('code', $coupon->code) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="value">{{ trans('main.value') }}</label>
                <input type="number" id="value" name="value" class="form-control" value="{{ old('value', $coupon->value) }}" step="any" min="0" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="end_date">{{ trans('main.end_date') }}</label>
                <input type="date" id="end_date" name="end_date" class="form-control" value="{{ old('end_date', optional($coupon->end_date)->format('Y-m-d')) }}" required>
            </div>
            </div>
            <div class="vv-actions justify-content-end mt-3">
                <a href="{{ route('admin.coupon.index') }}" class="btn btn-light">{{ trans('main.back') }}</a>
                <button type="submit" class="btn btn-primary px-4">{{ trans('main.update') }}</button>
            </div>
        </form>
    </div>
@endsection
