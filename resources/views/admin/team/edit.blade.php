@extends('admin.layout')

@section('content')
    <div class="vv-head">
        <div>
            <a href="{{ route('admin.team.index') }}" class="vv-back"><i class="fa fa-arrow-left"></i> {{ trans('main.my_team') }}</a>
            <h1>{{ $member->name }}</h1>
        </div>
    </div>

    <div class="vv-card">
        <form action="{{ route('admin.team.update', $member->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.team._form')
        </form>
    </div>
@endsection
