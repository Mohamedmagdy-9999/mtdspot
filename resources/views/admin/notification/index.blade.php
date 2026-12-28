@extends('admin.layout')

@section('content')

<div class="vv-head">
    <div>
        <h1>{{ trans('main.notifications') }}</h1>
        <p>{{ trans('main.notifications_desc') }}</p>
    </div>
</div>

<div class="vv-card">
    <form action="{{ route('admin.notifications.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label" for="name">{{ trans('main.name') }}</label>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-7">
                <label class="form-label" for="desc">{{ trans('main.desc') }}</label>
                <input type="text" id="desc" name="desc" class="form-control @error('desc') is-invalid @enderror" value="{{ old('desc') }}">
                @error('desc')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="vv-actions justify-content-end mt-3">
            <button type="submit" class="btn btn-primary px-4">{{ trans('main.save') }}</button>
        </div>
    </form>
</div>

<div class="vv-card">
    <div class="table-responsive">
        <table id="file-datatable" class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ trans('main.name') }}</th>
                    <th>{{ trans('main.desc') }}</th>
                    <th>{{ trans('main.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-bold">{{ $item->name }}</td>
                        <td class="vv-clamp">{{ $item->desc }}</td>
                        <td>
                            <form action="{{ route('admin.notifications.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i> {{ trans('main.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
