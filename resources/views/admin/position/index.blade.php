@extends('admin.layout')

@section('content')
    <div class="vv-head">
        <div>
            <h1>{{ trans('main.positions') }}</h1>
            <p>{{ trans('main.positions_desc') }}</p>
        </div>
    </div>

    @if(!$ready)
        @include('admin.partials.team-update-needed')
    @else
        @allowed('admin.position.store')
        <div class="vv-card">
            <form action="{{ route('admin.position.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="name_ar">{{ trans('main.arabic_name') }}</label>
                        <input type="text" id="name_ar" name="name_ar" class="form-control" value="{{ old('name_ar') }}" maxlength="100" dir="rtl" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="name_en">{{ trans('main.english_name') }}</label>
                        <input type="text" id="name_en" name="name_en" class="form-control" value="{{ old('name_en') }}" maxlength="100" dir="ltr" required>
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
                            <th>{{ trans('main.team_members') }}</th>
                            <th>{{ trans('main.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($positions as $position)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $position->name_ar }}</td>
                                <td>{{ $position->name_en }}</td>
                                <td>{{ $position->members_count }}</td>
                                <td>
                                    @include('admin.partials.row-actions', ['resource' => 'position', 'editRoute' => 'admin.position.edit', 'edit' => route('admin.position.edit', $position->id), 'delete' => route('admin.position.destroy', $position->id), 'name' => $position->localName()])
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
