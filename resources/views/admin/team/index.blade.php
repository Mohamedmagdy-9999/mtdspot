@extends('admin.layout')

@section('content')
    <div class="vv-head">
        <div>
            <h1>{{ trans('main.my_team') }}</h1>
            <p>{{ trans('main.my_team_desc') }}</p>
        </div>
    </div>

    @if(!$ready)
        @include('admin.partials.team-update-needed')
    @else
        @allowed('admin.team.store')
        @if($positions->isEmpty())
            <div class="vv-card vv-empty">
                <p>{{ trans('main.no_positions_yet') }}</p>
                <a href="{{ route('admin.position.index') }}" class="btn btn-primary">{{ trans('main.positions') }}</a>
            </div>
        @else
            <div class="vv-card">
                <form action="{{ route('admin.team.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('admin.team._form', ['member' => null])
                </form>
            </div>
        @endif
        @endallowed

        <div class="vv-card">
            <div class="table-responsive">
                <table id="file-datatable" class="table text-nowrap w-100">
                    <thead>
                        <tr>
                            <th>{{ trans('main.name') }}</th>
                            <th>{{ trans('main.phone') }}</th>
                            <th>{{ trans('main.position') }}</th>
                            <th>{{ trans('main.gender') }}</th>
                            <th>{{ trans('main.salary') }}</th>
                            <th>{{ trans('main.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($members as $member)
                            <tr>
                                <td>
                                    <div class="vv-person">
                                        @if($member->image_url)
                                            <img src="{{ $member->image_url }}" class="vv-avatar" alt="">
                                        @else
                                            <span class="vv-avatar">{{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}</span>
                                        @endif
                                        <div><b>{{ $member->name }}</b><small dir="ltr">{{ $member->email }}</small></div>
                                    </div>
                                </td>
                                <td dir="ltr">{{ $member->phone }}</td>
                                <td>{{ $member->position ? $member->position->localName() : '-' }}</td>
                                <td>{{ $member->gender ? trans('main.' . $member->gender) : '-' }}</td>
                                <td>{{ number_format((float) $member->salary, 2) }}</td>
                                <td>
                                    @php($manage = auth()->guard('admin')->user()->canManageMember($member))
                                    @include('admin.partials.row-actions', ['resource' => 'team', 'editRoute' => 'admin.team.edit', 'edit' => $manage ? route('admin.team.edit', $member->id) : null, 'delete' => $manage ? route('admin.team.destroy', $member->id) : null, 'name' => $member->name])
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
