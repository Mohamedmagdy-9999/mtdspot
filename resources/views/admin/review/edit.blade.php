@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.edit') }} - {{ $comment->reviewer_name }}</h1></div>

    <div class="vv-card">
        <form action="{{ route('admin.review.update', $comment->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.review._form')
            <div class="vv-actions justify-content-end mt-3">
                <a href="{{ route('admin.review.index') }}" class="btn btn-light">{{ trans('main.back') }}</a>
                <button type="submit" class="btn btn-primary px-4">{{ trans('main.update') }}</button>
            </div>
        </form>
    </div>
@endsection
