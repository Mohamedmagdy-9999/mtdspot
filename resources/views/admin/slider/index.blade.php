@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.slider') }}</h1></div>

    <div class="vv-card">
        <form action="{{ route('admin.slider.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="name_ar">{{ trans('main.arabic_name') }}</label>
                <input type="text" id="name_ar" name="name_ar" class="form-control" value="{{ old('name_ar') }}" dir="rtl">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="name_en">{{ trans('main.english_name') }}</label>
                <input type="text" id="name_en" name="name_en" class="form-control" value="{{ old('name_en') }}" dir="ltr">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="desc_ar">{{ trans('main.arabic_desc') }}</label>
                <input type="text" id="desc_ar" name="desc_ar" class="form-control" value="{{ old('desc_ar') }}" dir="rtl">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="desc_en">{{ trans('main.english_desc') }}</label>
                <input type="text" id="desc_en" name="desc_en" class="form-control" value="{{ old('desc_en') }}" dir="ltr">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="price">{{ trans('main.price') }}</label>
                <input type="text" id="price" name="price" class="form-control" value="{{ old('price') }}" >
            </div>
            <div class="col-md-3">
                <label class="form-label" for="discount">{{ trans('main.discount') }}</label>
                <input type="text" id="discount" name="discount" class="form-control" value="{{ old('discount') }}" >
            </div>
            <div class="col-md-6">
                <label class="form-label" for="product_id">{{ trans('main.products') }}</label>
                <select id="product_id" name="product_id[]" multiple class="form-control select2-show-search form-select">
                    @foreach(App\Models\Product::latest()->get() as $product)
                        <option value="{{ $product->id }}">{{ $product->name_ar }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label" for="image">{{ trans('main.image') }}</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
            </div>
            </div>
            <div class="vv-actions justify-content-end mt-3">
                <button type="submit" class="btn btn-primary px-4">{{ trans('main.save') }}</button>
            </div>
        </form>
    </div>

    <div class="vv-card">
        <div class="table-responsive">
            <table id="file-datatable" class="table text-nowrap w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ trans('main.image') }}</th>
                        <th>{{ trans('main.english_name') }}</th>
                        <th>{{ trans('main.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sliders as $slider)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><img src="{{ $slider->image_url }}" style="width:150px;height:66px;object-fit:cover;border-radius:10px" alt=""></td>
                            <td>{{ $slider->name_en ?? '-' }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <form action="{{ route('admin.slider.destroy', $slider->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i> {{ trans('main.delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
