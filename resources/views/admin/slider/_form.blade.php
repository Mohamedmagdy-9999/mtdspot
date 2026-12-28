@php
    $selected = array_map('intval', (array) old('product_id', $slider->exists ? $slider->products->pluck('id')->all() : []));
    $nameField = app()->getLocale() === 'ar' ? 'name_ar' : 'name_en';
    // Something named in only one language must not show as blank
    $otherField = $nameField === 'name_ar' ? 'name_en' : 'name_ar';
@endphp

<section class="vv-section">
    <h3 class="vv-section__title"><span>1</span>{{ trans('main.offer_details') }}</h3>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="name_en">{{ trans('main.english_name') }}</label>
            <input type="text" id="name_en" name="name_en" class="form-control" value="{{ old('name_en', $slider->name_en) }}" dir="ltr" maxlength="255">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="name_ar">{{ trans('main.arabic_name') }}</label>
            <input type="text" id="name_ar" name="name_ar" class="form-control" value="{{ old('name_ar', $slider->name_ar) }}" dir="rtl" maxlength="255">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="desc_en">{{ trans('main.english_desc') }}</label>
            <textarea id="desc_en" name="desc_en" class="form-control" rows="3" dir="ltr" maxlength="2000">{{ old('desc_en', $slider->desc_en) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="desc_ar">{{ trans('main.arabic_desc') }}</label>
            <textarea id="desc_ar" name="desc_ar" class="form-control" rows="3" dir="rtl" maxlength="2000">{{ old('desc_ar', $slider->desc_ar) }}</textarea>
        </div>
    </div>
</section>

<section class="vv-section">
    <h3 class="vv-section__title"><span>2</span>{{ trans('main.offer_items_section') }}</h3>
    <div class="vv-picker">
        <div class="vv-picker__browse">
            <div class="vv-picker__tools">
                <input type="search" class="form-control" data-picker-search placeholder="{{ trans('main.search_products') }}" aria-label="{{ trans('main.search_products') }}">
                <select class="form-select" data-picker-category aria-label="{{ trans('main.filter_by_category') }}">
                    <option value="">{{ trans('main.all_categories') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->$nameField ?: $category->$otherField }}</option>
                    @endforeach
                </select>
            </div>
            <div class="vv-picker__list">
                @foreach($products as $product)
                    <label class="vv-pick" data-category="{{ $product->category_id }}" data-price="{{ (float) $product->price }}" data-search="{{ mb_strtolower($product->name_en . ' ' . $product->name_ar) }}">
                        <input type="checkbox" class="form-check-input" name="product_id[]" value="{{ $product->id }}" {{ in_array($product->id, $selected, true) ? 'checked' : '' }}>
                        <img src="{{ $product->clean_image_link_1 ?: ($product->images_urls[0] ?? asset('admin/vv/logo-mark.png')) }}" alt="" loading="lazy">
                        <span class="vv-pick__text">
                            <b>{{ $product->$nameField ?: $product->$otherField }}</b>
                            <small>{{ optional($product->category)->$nameField ?: optional($product->category)->$otherField }}</small>
                        </span>
                        <span class="vv-pick__price" dir="ltr">{{ number_format((float) $product->price, 2) }}</span>
                    </label>
                @endforeach
                <div class="vv-empty" data-picker-none hidden>{{ trans('main.no_products_found') }}</div>
            </div>
        </div>

        <aside class="vv-picker__selected">
            <div class="vv-picker__head">
                <b>{{ trans('main.selected_items') }} <span class="badge bg-primary" data-picker-count>0</span></b>
                <button type="button" class="vv-link" data-picker-clear hidden>{{ trans('main.clear_all') }}</button>
            </div>
            <ul class="vv-picker__chosen" data-picker-chosen></ul>
            <div class="vv-empty" data-picker-empty>{{ trans('main.no_selected_items') }}</div>
            <div class="vv-picker__total">
                <span>{{ trans('main.items_total') }}</span>
                <b dir="ltr" data-picker-total>0.00</b>
            </div>
        </aside>
    </div>
</section>

<section class="vv-section">
    <h3 class="vv-section__title"><span>3</span>{{ trans('main.price_and_duration') }}</h3>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label" for="price">{{ trans('main.offer_price') }}</label>
            <input type="number" step="any" min="0" id="price" name="price" class="form-control" value="{{ old('price', $slider->price) }}">
            <small class="vv-saving" data-picker-saving hidden>{{ trans('main.you_save') }} <b dir="ltr"></b></small>
        </div>
        <div class="col-md-4">
            {{-- Stored in the `discount` column: the price before the discount --}}
            <label class="form-label" for="discount">{{ trans('main.price_before') }}</label>
            <input type="number" step="any" min="0" id="discount" name="discount" class="form-control" value="{{ old('discount', $slider->discount) }}">
            <button type="button" class="vv-link" data-picker-use-total hidden>{{ trans('main.use_items_total') }}</button>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="expire_date">{{ trans('main.expire_date') }}</label>
            <input type="datetime-local" id="expire_date" name="expire_date" class="form-control" value="{{ old('expire_date', optional($slider->expire_date)->format('Y-m-d\TH:i')) }}">
            <small class="text-muted">{{ trans('main.expire_hint') }}</small>
        </div>
    </div>
</section>

<section class="vv-section">
    <h3 class="vv-section__title"><span>4</span>{{ trans('main.image') }}</h3>
    <label class="vv-drop" for="image">
        <img data-image-preview src="{{ $slider->exists ? $slider->image_url : '' }}" alt="" {{ $slider->exists && $slider->image_url ? '' : 'hidden' }}>
        <i class="fa fa-cloud-upload"></i>
        <b data-image-name>{{ trans('main.choose_image') }}</b>
        <small class="text-muted">{{ trans('main.image_hint') }}</small>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
    </label>
</section>

@push('scripts')
<script>
(function () {
    var picker = document.querySelector('.vv-picker');
    var form = picker.closest('form');
    var find = function (selector) { return form.querySelector('[data-' + selector + ']'); };
    var items = Array.prototype.slice.call(picker.querySelectorAll('.vv-pick'));
    var search = find('picker-search');
    var category = find('picker-category');
    var chosen = find('picker-chosen');
    var price = form.querySelector('[name="price"]');
    var before = form.querySelector('[name="discount"]');
    var total = 0;

    var money = function (value) {
        return value.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    };

    // Filtering only hides rows: hidden ticked products are still saved
    function filter() {
        var term = search.value.trim().toLowerCase();
        var shown = 0;
        items.forEach(function (item) {
            item.hidden = (category.value && item.dataset.category !== category.value)
                || item.dataset.search.indexOf(term) === -1;
            if (!item.hidden) shown++;
        });
        find('picker-none').hidden = shown > 0;
    }

    function saving() {
        var box = find('picker-saving');
        var difference = (parseFloat(before.value) || total) - parseFloat(price.value);
        box.hidden = !(difference > 0);
        if (!box.hidden) box.querySelector('b').textContent = money(difference);
    }

    function render() {
        total = 0;
        chosen.textContent = '';
        items.forEach(function (item) {
            var box = item.querySelector('input');
            if (!box.checked) return;
            total += Number(item.dataset.price);

            var row = document.createElement('li');
            var name = document.createElement('span');
            var remove = document.createElement('button');
            name.textContent = item.querySelector('b').textContent;
            remove.type = 'button';
            remove.textContent = '×';
            remove.setAttribute('aria-label', @json(trans('main.delete')));
            remove.addEventListener('click', function () { box.checked = false; render(); });
            row.append(item.querySelector('img').cloneNode(), name, remove);
            chosen.appendChild(row);
        });

        var count = chosen.children.length;
        find('picker-count').textContent = count;
        find('picker-total').textContent = money(total);
        find('picker-empty').hidden = count > 0;
        find('picker-clear').hidden = count === 0;
        find('picker-use-total').hidden = count === 0;
        saving();
    }

    search.addEventListener('input', filter);
    // Enter in the search box must not save the offer
    search.addEventListener('keydown', function (event) { if (event.key === 'Enter') event.preventDefault(); });
    category.addEventListener('change', filter);
    picker.addEventListener('change', function (event) { if (event.target.type === 'checkbox') render(); });
    find('picker-clear').addEventListener('click', function () {
        items.forEach(function (item) { item.querySelector('input').checked = false; });
        render();
    });
    find('picker-use-total').addEventListener('click', function () { before.value = total.toFixed(2); saving(); });
    price.addEventListener('input', saving);
    before.addEventListener('input', saving);

    form.querySelector('[name="image"]').addEventListener('change', function () {
        var file = this.files[0];
        if (!file) return;
        var preview = find('image-preview');
        preview.src = URL.createObjectURL(file);
        preview.hidden = false;
        find('image-name').textContent = file.name;
    });

    render();
})();
</script>
@endpush
