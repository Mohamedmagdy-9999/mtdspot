<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="image">{{ trans('main.image') }}{{ $review->exists ? '' : ' *' }}</label>
        <input type="file" id="image" name="image" class="form-control" accept="image/png,image/jpeg,image/webp" {{ $review->exists ? '' : 'required' }}>
        @if($review->image_url)
            <div class="vv-previews"><img src="{{ $review->image_url }}" alt=""></div>
        @endif
    </div>
    <div class="col-md-6">
        <label class="form-label" for="title_ar">{{ trans('main.title_ar') }} *</label>
        <input type="text" id="title_ar" name="title_ar" dir="rtl" class="form-control" value="{{ old('title_ar', $review->title_ar) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="title_en">{{ trans('main.title_en') }} *</label>
        <input type="text" id="title_en" name="title_en" dir="ltr" class="form-control" value="{{ old('title_en', $review->title_en) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="description_ar">{{ trans('main.arabic_desc') }} *</label>
        <textarea id="description_ar" name="description_ar" dir="rtl" rows="4" maxlength="2000" class="form-control" required>{{ old('description_ar', $review->description_ar) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="description_en">{{ trans('main.english_desc') }} *</label>
        <textarea id="description_en" name="description_en" dir="ltr" rows="4" maxlength="2000" class="form-control" required>{{ old('description_en', $review->description_en) }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-check">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" {{ !$review->exists || $review->is_active ? 'checked' : '' }}>
            <span class="form-check-label">{{ trans('main.show_on_website') }}</span>
        </label>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary px-5">{{ trans('main.save') }}</button>
    </div>
</div>
