@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.add_new_product') }}</h1></div>


    <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.product._form')
    </form>
@endsection
