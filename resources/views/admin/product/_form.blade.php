<div class="vv-card">
    <h2>{{ trans('main.basic_information') }}</h2>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="name_ar">{{ trans('main.arabic_name') }} *</label>
            <input type="text" id="name_ar" name="name_ar" dir="rtl" class="form-control" value="{{ old('name_ar', $product->name_ar) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="name_en">{{ trans('main.english_name') }} *</label>
            <input type="text" id="name_en" name="name_en" dir="ltr" class="form-control" value="{{ old('name_en', $product->name_en) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="desc_ar">{{ trans('main.arabic_desc') }} *</label>
            <textarea id="desc_ar" name="desc_ar" dir="rtl" rows="4" class="form-control" required>{{ old('desc_ar', $product->desc_ar) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="desc_en">{{ trans('main.english_desc') }} *</label>
            <textarea id="desc_en" name="desc_en" dir="ltr" rows="4" class="form-control" required>{{ old('desc_en', $product->desc_en) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="category_id">{{ trans('main.category') }} *</label>
            <select id="category_id" name="category_id" class="form-select" required>
                <option value="">{{ trans('main.choose') }}</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name_ar }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="supplier_id">{{ trans('main.supplier') }} *</label>
            <select id="supplier_id" name="supplier_id" class="form-select" required>
                <option value="">{{ trans('main.choose') }}</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="vv-card">
    <h2>{{ trans('main.pricing_stock') }}</h2>
    <div class="row g-3">
        @foreach(['supplier_price' => true, 'price' => true, 'discount' => false, 'stock' => false] as $field => $required)
            <div class="col-md-6 col-xl-3">
                <label class="form-label" for="{{ $field }}">{{ trans('main.' . $field) }}{{ $required ? ' *' : '' }}</label>
                <input type="number" min="0" step="{{ $field === 'stock' ? '1' : 'any' }}" id="{{ $field }}" name="{{ $field }}" class="form-control" value="{{ old($field, $product->$field) }}" {{ $required ? 'required' : '' }}>
            </div>
        @endforeach
        <div class="col-md-6 col-xl-3">
            <label class="form-label" for="expire_date">{{ trans('main.expire_date') }}</label>
            <input type="date" id="expire_date" name="expire_date" class="form-control" value="{{ old('expire_date', $product->expire_date) }}">
        </div>
    </div>
</div>

<div class="vv-card">
    <h2>{{ trans('main.product_images') }}</h2>
    <input type="file" id="images" name="images[]" class="form-control" accept="image/png,image/jpeg,image/webp" multiple>
    <small class="text-muted">{{ $product->exists ? trans('main.images_replace_help') : trans('main.images_help') }}</small>
    <div class="vv-previews" id="previews">
        @foreach($product->images_urls ?? [] as $url)
            <img src="{{ $url }}" alt="">
        @endforeach
    </div>
    <div class="row g-3 mt-1">
        @for($i = 1; $i <= 4; $i++)
            <div class="col-md-6">
                <label class="form-label" for="image_link_{{ $i }}">{{ trans('main.image_link') }} {{ $i }}</label>
                <input type="text" id="image_link_{{ $i }}" name="image_link_{{ $i }}" dir="ltr" class="form-control" value="{{ old('image_link_' . $i, $product->{'image_link_' . $i}) }}">
            </div>
        @endfor
    </div>
</div>

<div class="vv-savebar">
    <a href="{{ route('admin.product.index') }}" class="btn btn-light">{{ trans('main.back') }}</a>
    <button type="submit" class="btn btn-primary px-5">{{ trans('main.save') }}</button>
</div>

@push('scripts')
<script>
document.getElementById('images').addEventListener('change', function () {
    const previews = document.getElementById('previews');
    previews.innerHTML = '';
    Array.from(this.files).forEach(function (file) {
        const image = document.createElement('img');
        image.src = URL.createObjectURL(file);
        previews.appendChild(image);
    });
});
</script>
@endpush
