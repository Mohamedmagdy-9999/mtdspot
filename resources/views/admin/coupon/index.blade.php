@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.coupon') }}</h1></div>

    @allowed('admin.coupon.store')
    <div class="vv-card">
        <form action="{{ route('admin.coupon.store') }}" method="POST">
            @csrf
            <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="code">{{ trans('main.code') }}</label>
                <input type="text" id="code" name="code" class="form-control" value="{{ old('code') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="value">{{ trans('main.value') }}</label>
                <input type="number" id="value" name="value" class="form-control" value="{{ old('value') }}" step="any" min="0" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="end_date">{{ trans('main.end_date') }}</label>
                <input type="date" id="end_date" name="end_date" class="form-control" value="{{ old('end_date') }}" required>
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
                        <th>{{ trans('main.code') }}</th>
                        <th>{{ trans('main.value') }}</th>
                        <th>{{ trans('main.end_date') }}</th>
                        <th>{{ trans('main.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($coupons as $coupon)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $coupon->code }}</strong></td>
                            <td>{{ $coupon->value }}</td>
                            <td>{{ optional($coupon->end_date)->format('Y-m-d') }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    @allowed('admin.coupon.edit')
                                    <a href="{{ route('admin.coupon.edit', $coupon->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-pencil"></i> {{ trans('main.edit') }}</a>
                                    @endallowed
                                    @allowed('admin.coupon.destroy')
                                    <form action="{{ route('admin.coupon.destroy', $coupon->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i> {{ trans('main.delete') }}</button>
                                    </form>
                                    @endallowed
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
