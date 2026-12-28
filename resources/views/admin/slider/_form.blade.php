@php
    $selected = old('product_id', $slider->exists ? $slider->products->pluck('id')->all() : []);
    $nameField = app()->getLocale() === 'ar' ? 'name_ar' : 'name_en';
    // A product named in only one language must not show as a blank option
    $otherField = $nameField === 'name_ar' ? 'name_en' : 'name_ar';
@endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="name_ar">{{ trans('main.arabic_name') }}</label>
        <input type="text" id="name_ar" name="name_ar" class="form-control" value="{{ old('name_ar', $slider->name_ar) }}" dir="rtl">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="name_en">{{ trans('main.english_name') }}</label>
        <input type="text" id="name_en" name="name_en" class="form-control" value="{{ old('name_en', $slider->name_en) }}" dir="ltr">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="desc_ar">{{ trans('main.arabic_desc') }}</label>
        <textarea id="desc_ar" name="desc_ar" class="form-control" rows="3" dir="rtl">{{ old('desc_ar', $slider->desc_ar) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="desc_en">{{ trans('main.english_desc') }}</label>
        <textarea id="desc_en" name="desc_en" class="form-control" rows="3" dir="ltr">{{ old('desc_en', $slider->desc_en) }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="price">{{ trans('main.price') }}</label>
        <input type="number" step="any" min="0" id="price" name="price" class="form-control" value="{{ old('price', $slider->price) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="discount">{{ trans('main.discount') }}</label>
        <input type="number" step="any" min="0" id="discount" name="discount" class="form-control" value="{{ old('discount', $slider->discount) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="expire_date">{{ trans('main.expire_date') }}</label>
        <input type="datetime-local" id="expire_date" name="expire_date" class="form-control" value="{{ old('expire_date', optional($slider->expire_date)->format('Y-m-d\TH:i')) }}">
        <small class="text-muted">{{ trans('main.expire_hint') }}</small>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="category_filter">{{ trans('main.filter_by_category') }}</label>
        {{-- No name: it only filters the list and is not saved --}}
        <select id="category_filter" class="form-select">
            <option value="">{{ trans('main.all_categories') }}</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->$nameField ?: $category->$otherField }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-8">
        <label class="form-label" for="product_id">{{ trans('main.offer_products') }}</label>
        <select id="product_id" name="product_id[]" multiple class="form-control select2-show-search form-select" data-placeholder="{{ trans('main.select_products') }}">
            @foreach($products as $product)
                <option value="{{ $product->id }}" data-category="{{ $product->category_id }}" {{ in_array($product->id, $selected) ? 'selected' : '' }}>{{ $product->$nameField ?: $product->$otherField }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label" for="image">{{ trans('main.image') }}</label>
        @if($slider->exists && $slider->image_url)
            <img src="{{ $slider->image_url }}" class="d-block mb-2" style="max-width:320px;width:100%;border-radius:12px" alt="">
        @endif
        <input type="file" id="image" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
        <small class="text-muted">{{ trans('main.image_hint') }}</small>
    </div>
</div>

@push('scripts')
<script>
$(function () {
    var filter = document.getElementById('category_filter');
    var select = document.getElementById('product_id');
    var options = Array.prototype.slice.call(select.options);

    // Keep the list open so several items can be picked one after another
    $(select).select2({ width: '100%', closeOnSelect: false, placeholder: select.dataset.placeholder });

    filter.addEventListener('change', function () {
        // Items already chosen stay in the list, so changing the category never drops them
        var visible = options.filter(function (option) {
            return !filter.value || option.selected || option.dataset.category === filter.value;
        });
        select.replaceChildren.apply(select, visible);
        $(select).trigger('change.select2');
    });
});
</script>
@endpush
