@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.users') }}</h1></div>


    <div class="vv-card">
        <div class="table-responsive">
            <table id="file-datatable" class="table text-nowrap w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ trans('main.name') }}</th>
                        <th>{{ trans('main.phone') }}</th>
                        <th>{{ trans('main.email') }}</th>
                        <th>{{ trans('main.status') }}</th>
                        <th>{{ trans('main.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->phone }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="status-badge {{ $user->status == 0 ? 'active-status' : 'inactive-status' }}">{{ $user->status == 0 ? trans('main.active') : trans('main.not_active') }}</span></td>
                            <td>
                                <div class="d-flex gap-2">
                                    @include('admin.partials.row-actions', ['resource' => 'user', 'editRoute' => 'admin.user.edit', 'edit' => route('admin.user.edit', $user->id), 'delete' => route('admin.user.destroy', $user->id), 'name' => $user->name])
                                    @allowed('admin.suspend_user')
                                    <form action="{{ $user->status == 0 ? route('admin.suspend_user', $user->id) : route('admin.activate_user', $user->id) }}" method="POST" data-confirm="{{ $user->status == 0 ? trans('main.suspend') : trans('main.activate') }}: {{ $user->name }}">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm {{ $user->status == 0 ? 'btn-danger' : 'btn-success' }}">{{ $user->status == 0 ? trans('main.suspend') : trans('main.activate') }}</button>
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
