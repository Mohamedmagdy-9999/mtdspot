@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.colors') }}</h1></div>

    @allowed('admin.color.store')
    <div class="vv-card">
        <form action="{{ route('admin.color.store') }}" method="POST">
            @csrf
            <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label" for="name">{{ trans('main.name') }}</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="color">{{ trans('main.color') }}</label>
                <input type="color" id="color" name="color" class="form-control" value="{{ old('color') }}" style="max-width: 90px">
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
                        <th>{{ trans('main.name') }}</th>
                        <th>{{ trans('main.color') }}</th>
                        <th>{{ trans('main.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($colors as $color)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $color->name }}</td>
                            <td><span style="display:inline-block;width:28px;height:28px;border-radius:50%;border:1px solid var(--vv-border);background:{{ $color->color }}"></span></td>
                            <td>
                                <div class="d-flex gap-2">
                                    @include('admin.partials.row-actions', ['resource' => 'color', 'editRoute' => 'admin.color.edit', 'edit' => route('admin.color.edit', $color->id), 'delete' => route('admin.color.destroy', $color->id), 'name' => $color->name])
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
