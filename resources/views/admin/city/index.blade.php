@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.cities') }}</h1></div>

    @allowed('admin.city.store')
    <div class="vv-card">
        <form action="{{ route('admin.city.store') }}" method="POST">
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
            <div class="col-md-4">
                <label class="form-label" for="governorate_id">{{ trans('main.governorate') }}</label>
                <select id="governorate_id" name="governorate_id" class="form-select" required>
                    <option value="">{{ trans('main.choose') }}</option>
                    @foreach(App\Models\Governorate::latest()->get() as $gov)
                        <option value="{{ $gov->id }}" {{ old('governorate_id') == $gov->id ? 'selected' : '' }}>{{ $gov->name_ar }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="shipping_price">{{ trans('main.shipping_price') }}</label>
                <input type="number" id="shipping_price" name="shipping_price" class="form-control" value="{{ old('shipping_price') }}" step="any" min="0" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="delivery_days">{{ trans('main.delivery_days') }}</label>
                <input type="text" id="delivery_days" name="delivery_days" class="form-control" value="{{ old('delivery_days') }}" required>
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
                        <th>{{ trans('main.arabic_name') }}</th>
                        <th>{{ trans('main.english_name') }}</th>
                        <th>{{ trans('main.governorate') }}</th>
                        <th>{{ trans('main.shipping_price') }}</th>
                        <th>{{ trans('main.delivery_days') }}</th>
                        <th>{{ trans('main.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->name_ar }}</td>
                            <td>{{ $item->name_en }}</td>
                            <td>{{ $item->governorate->name_ar ?? '-' }}</td>
                            <td>{{ $item->shipping_price }}</td>
                            <td>{{ $item->delivery_days }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    @include('admin.partials.row-actions', ['resource' => 'city', 'editRoute' => 'admin.city.edit', 'edit' => route('admin.city.edit', $item->id), 'delete' => route('admin.city.destroy', $item->id), 'name' => $item->name_ar])
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
