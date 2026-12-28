@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.edit_product') }} {{ $product->name_ar }}</h1></div>


    <form action="{{ route('admin.product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.product._form')
    </form>
@endsection
