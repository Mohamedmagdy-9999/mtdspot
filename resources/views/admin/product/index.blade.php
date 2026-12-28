@extends('admin.layout')

@section('content')
    <div class="vv-head">
        <div>
            <h1>{{ trans('main.products_management') }}</h1>
            <p>{{ trans('main.products_subtitle') }}</p>
        </div>
        <div class="vv-actions">
            @allowed('admin.product_import_excel')
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#import-panel">
                <i class="fa fa-upload"></i> {{ trans('main.import_excel') }}
            </button>
            @endallowed
            @allowed('admin.product.store')
            <a href="{{ route('admin.product.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> {{ trans('main.add_new_product') }}
            </a>
            @endallowed
        </div>
    </div>


    <div class="vv-stats">
        <div class="vv-card"><span>{{ trans('main.total_products') }}</span><strong>{{ $products->count() }}</strong></div>
        <div class="vv-card"><span>{{ trans('main.categories') }}</span><strong>{{ $products->pluck('category_id')->unique()->count() }}</strong></div>
        <div class="vv-card"><span>{{ trans('main.suppliers') }}</span><strong>{{ $products->pluck('supplier_id')->unique()->count() }}</strong></div>
        <div class="vv-card"><span>{{ trans('main.out_of_stock') }}</span><strong>{{ $products->filter(function ($p) { return is_numeric($p->stock) && $p->stock <= 0; })->count() }}</strong></div>
    </div>

    @allowed('admin.product_import_excel')
    <div class="collapse {{ session('import_errors') || $errors->has('data') ? 'show' : '' }}" id="import-panel">
        <div class="vv-card">
            <h2>{{ trans('main.import_excel') }}</h2>
            <form action="{{ route('admin.product_import_excel') }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-center" onsubmit="this.querySelector('[type=submit]').disabled = true">
                @csrf
                <div class="col-lg-7">
                    <input type="file" name="data" class="form-control" accept=".xlsx,.xls,.csv" required>
                </div>
                <div class="col-lg-5 vv-actions">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-upload"></i> {{ trans('main.upload') }}</button>
                    <a href="{{ route('admin.product_import_template') }}" class="btn btn-light"><i class="fa fa-download"></i> {{ trans('main.download_template') }}</a>
                </div>
            </form>
            <small class="text-muted">{{ trans('main.import_help') }}</small>
        </div>
    </div>
    @endallowed

    <div class="vv-card">
        <div class="table-responsive">
            <table id="file-datatable" class="table table-hover text-nowrap align-middle w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ trans('main.image') }}</th>
                        <th>{{ trans('main.arabic_name') }}</th>
                        <th>{{ trans('main.english_name') }}</th>
                        <th>{{ trans('main.category') }}</th>
                        <th>{{ trans('main.supplier') }}</th>
                        <th>{{ trans('main.supplier_price') }}</th>
                        <th>{{ trans('main.price') }}</th>
                        <th>{{ trans('main.stock') }}</th>
                        <th>{{ trans('main.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($image = ($product->images_urls[0] ?? null) ?: $product->clean_image_link_1)
                                    <img src="{{ $image }}" class="vv-thumb" alt="" loading="lazy">
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $product->name_ar }}</td>
                            <td>{{ $product->name_en }}</td>
                            <td>{{ $product->category->name_ar ?? '-' }}</td>
                            <td>{{ $product->supplier->name ?? '-' }}</td>
                            <td>{{ number_format((float) $product->supplier_price, 2) }}</td>
                            <td>{{ number_format((float) $product->price, 2) }}</td>
                            <td>{{ $product->stock ?? '-' }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    @allowed('admin.product.edit')
                                    <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-sm btn-primary" title="{{ trans('main.edit') }}"><i class="fa fa-pencil"></i></a>
                                    @endallowed
                                    @allowed('admin.product.destroy')
                                    <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST" data-confirm="{{ trans('main.confirm_delete') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="{{ trans('main.delete') }}"><i class="fa fa-trash"></i></button>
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
