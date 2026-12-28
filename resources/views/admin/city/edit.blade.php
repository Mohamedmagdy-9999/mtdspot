@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.city') }} {{ $item->name_ar }}</h1></div>

    <div class="vv-card">
        <form action="{{ route('admin.city.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="name_ar">{{ trans('main.arabic_name') }}</label>
                <input type="text" id="name_ar" name="name_ar" class="form-control" value="{{ old('name_ar', $item->name_ar) }}" dir="rtl" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="name_en">{{ trans('main.english_name') }}</label>
                <input type="text" id="name_en" name="name_en" class="form-control" value="{{ old('name_en', $item->name_en) }}" dir="ltr" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="governorate_id">{{ trans('main.governorate') }}</label>
                <select id="governorate_id" name="governorate_id" class="form-select" required>
                    <option value="">{{ trans('main.choose') }}</option>
                    @foreach(App\Models\Governorate::latest()->get() as $gov)
                        <option value="{{ $gov->id }}" {{ old('governorate_id', $item->governorate_id) == $gov->id ? 'selected' : '' }}>{{ $gov->name_ar }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="shipping_price">{{ trans('main.shipping_price') }}</label>
                <input type="number" id="shipping_price" name="shipping_price" class="form-control" value="{{ old('shipping_price', $item->shipping_price) }}" step="any" min="0" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="delivery_days">{{ trans('main.delivery_days') }}</label>
                <input type="text" id="delivery_days" name="delivery_days" class="form-control" value="{{ old('delivery_days', $item->delivery_days) }}" required>
            </div>
            </div>
            <div class="vv-actions justify-content-end mt-3">
                <a href="{{ route('admin.city.index') }}" class="btn btn-light">{{ trans('main.back') }}</a>
                <button type="submit" class="btn btn-primary px-4">{{ trans('main.update') }}</button>
            </div>
        </form>
    </div>
@endsection
