@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.edit') }} {{ $review->title_ar }}</h1></div>


    <div class="vv-card">
        <form action="{{ route('admin.expert-review.update', $review->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.expert-review._fields')
        </form>
    </div>
@endsection
