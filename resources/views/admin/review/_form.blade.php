@php
    $rate = (int) old('rate', $comment->rate);
@endphp
<div class="vv-review-form">
    <div class="row g-3 align-content-start">
        <div class="col-md-6">
            <label class="form-label" for="reviewer_name">{{ trans('main.reviewer_name') }}</label>
            <input type="text" id="reviewer_name" name="reviewer_name" class="form-control" value="{{ old('reviewer_name', $comment->reviewer_name) }}" maxlength="100" dir="auto" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="product_id">{{ trans('main.product') }}</label>
            <select id="product_id" name="product_id" class="form-select select2-show-search" required>
                <option value="">{{ trans('main.choose') }}</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id', $comment->product_id) == $product->id ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? ($product->name_ar ?: $product->name_en) : ($product->name_en ?: $product->name_ar) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <span class="form-label d-block">{{ trans('main.rating') }}</span>
            {{-- Listed from 5 to 1 and shown reversed, so CSS can fill the stars up to the chosen one --}}
            <div class="vv-rating">
                @for($i = 5; $i >= 1; $i--)
                    <input type="radio" id="rate{{ $i }}" name="rate" value="{{ $i }}" {{ $rate === $i ? 'checked' : '' }} required>
                    <label for="rate{{ $i }}" title="{{ $i }} / 5"><span class="visually-hidden">{{ $i }} / 5</span>★</label>
                @endfor
            </div>
        </div>
        <div class="col-12">
            <label class="form-label" for="comment">{{ trans('main.text') }}</label>
            <textarea id="comment" name="comment" class="form-control" rows="4" maxlength="1000" dir="auto" required>{{ old('comment', $comment->comment) }}</textarea>
            <div class="d-flex justify-content-between gap-3 mt-1">
                <small class="text-muted">{{ trans('main.add_review_hint') }}</small>
                <small class="text-muted text-nowrap" dir="ltr"><span data-count>0</span> / 1000</small>
            </div>
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input type="checkbox" class="form-check-input" id="show_on_home" name="show_on_home" value="1" {{ old('show_on_home', $comment->show_on_home) ? 'checked' : '' }}>
                <label class="form-check-label" for="show_on_home">{{ trans('main.show_on_home') }}</label>
            </div>
        </div>
    </div>

    <aside class="vv-preview" aria-hidden="true">
        <small>{{ trans('main.preview') }}</small>
        <div class="vv-preview__stars" data-preview-stars>☆☆☆☆☆</div>
        <p data-preview-text data-empty="{{ trans('main.review_preview_empty') }}" dir="auto"></p>
        <div class="vv-person">
            <span class="vv-avatar" data-preview-letter>?</span>
            <div><b data-preview-name dir="auto"></b><small data-preview-product></small></div>
        </div>
    </aside>
</div>

@push('scripts')
<script>
(function () {
    var root = document.querySelector('.vv-review-form');
    var form = root.closest('form');
    var find = function (name) { return root.querySelector('[data-' + name + ']'); };
    var name = form.querySelector('[name="reviewer_name"]');
    var text = form.querySelector('[name="comment"]');
    var product = form.querySelector('[name="product_id"]');

    function update() {
        var chosen = form.querySelector('[name="rate"]:checked');
        var rate = chosen ? Number(chosen.value) : 0;
        find('preview-stars').textContent = '★★★★★'.slice(0, rate) + '☆☆☆☆☆'.slice(rate);
        find('preview-text').textContent = text.value.trim() || find('preview-text').dataset.empty;
        find('preview-name').textContent = name.value.trim() || '—';
        find('preview-letter').textContent = (name.value.trim().charAt(0) || '?').toUpperCase();
        find('preview-product').textContent = product.value ? product.options[product.selectedIndex].text : '';
        find('count').textContent = text.value.length;
    }

    form.addEventListener('input', update);
    form.addEventListener('change', update);
    // select2 reports changes through jQuery only
    if (window.jQuery) window.jQuery(product).on('change', update);
    update();
})();
</script>
@endpush
