                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="reviewer_name">{{ trans('main.reviewer_name') }}</label>
                        <input type="text" id="reviewer_name" name="reviewer_name" class="form-control" value="{{ old('reviewer_name', $comment->reviewer_name) }}" maxlength="100" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label" for="product_id">{{ trans('main.product') }}</label>
                        <select id="product_id" name="product_id" class="form-select select2-show-search" required>
                            <option value="">{{ trans('main.choose') }}</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id', $comment->product_id) == $product->id ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? ($product->name_ar ?: $product->name_en) : ($product->name_en ?: $product->name_ar) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="rate">{{ trans('main.rating') }}</label>
                        <select id="rate" name="rate" class="form-select" required>
                            <option value="">{{ trans('main.choose') }}</option>
                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" {{ old('rate', $comment->rate) == $i ? 'selected' : '' }}>{{ str_repeat('★', $i) }} ({{ $i }})</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="comment">{{ trans('main.text') }}</label>
                        <textarea id="comment" name="comment" class="form-control" rows="3" maxlength="1000" required>{{ old('comment', $comment->comment) }}</textarea>
                        <small class="text-muted">{{ trans('main.add_review_hint') }}</small>
                    </div>
                    <div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="show_on_home" name="show_on_home" value="1" {{ old('show_on_home', $comment->show_on_home) ? 'checked' : '' }}>
                            <label class="form-check-label" for="show_on_home">{{ trans('main.show_on_home') }}</label>
                        </div>
                    </div>
                </div>
