@extends('website.layout')

@section('title', $product->name_en)

@section('content')
@php
    $images = collect([$product->clean_image_link_1, $product->clean_image_link_2, $product->clean_image_link_3, $product->clean_image_link_4])
        ->merge($product->images_urls)
        ->filter()->unique()->values();
    if ($images->isEmpty()) {
        $images = collect([asset('website/assets/logo-mark.png')]);
    }
    $reviews = $product->comments;
@endphp
<main>
    <div class="page-header page-header--slim">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span>/</span>
                @if($product->category)
                    <a href="{{ route('single_category', $product->category->id) }}">{{ $product->category->name_en }}</a><span>/</span>
                @endif
                <span>{{ $product->name_en }}</span>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="product">
            <div>
                <div class="gallery__main">
                    <img src="{{ $images->first() }}" alt="{{ $product->name_en }}" id="main-image">
                </div>
                @if($images->count() > 1)
                    <div class="gallery__thumbs">
                        @foreach($images as $image)
                            <button type="button" class="gallery__thumb {{ $loop->first ? 'is-active' : '' }}" aria-label="Show image {{ $loop->iteration }}">
                                <img src="{{ $image }}" alt="">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                @if($product->category)
                    <span class="section__eyebrow">{{ $product->category->name_en }}</span>
                @endif
                <h1>{{ $product->name_en }}</h1>
                @if($reviews->count())
                    <div class="card__rating"><i class="fas fa-star"></i> {{ $product->average_rating }} ({{ $reviews->count() }} reviews)</div>
                @endif
                <div class="product__price">{{ number_format((float) $product->price, 2) }} EGP</div>
                <p class="product__desc">{{ \Illuminate\Support\Str::limit($product->desc_en, 220) }}</p>

                @if($product->colors->count())
                    <div class="product__shades">
                        <span class="form__label">Available shades</span>
                        <div class="chips">
                            @foreach($product->colors as $color)
                                <span class="chip">{{ $color->color }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="product__actions">
                    <div class="qty">
                        <button type="button" data-step="-1" aria-label="Decrease quantity">−</button>
                        <input type="number" id="quantity" value="1" min="1" aria-label="Quantity">
                        <button type="button" data-step="1" aria-label="Increase quantity">+</button>
                    </div>
                    <button type="button" class="btn btn--primary" data-add-to-cart="{{ $product->id }}" data-quantity-input="#quantity">
                        <i class="fas fa-bag-shopping"></i> Add to bag
                    </button>
                    <button type="button" class="icon-btn" data-favorite="{{ $product->id }}" aria-label="Save to wishlist" aria-pressed="false">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="tabs__bar">
                <button type="button" class="tabs__btn is-active" data-panel="description">Description</button>
                <button type="button" class="tabs__btn" data-panel="reviews">Reviews ({{ $reviews->count() }})</button>
            </div>
            <div data-panel-content="description">
                <p class="product__desc">{{ $product->desc_en }}</p>
            </div>
            <div data-panel-content="reviews" hidden>
                @forelse($reviews as $review)
                    <div class="review">
                        <strong>{{ $review->user->name ?? 'Customer' }}</strong>
                        <div>
                            @for($i = 1; $i <= 5; $i++)
                                <i class="{{ $i <= $review->rate ? 'fas' : 'far' }} fa-star"></i>
                            @endfor
                        </div>
                        <p>{{ $review->comment }}</p>
                    </div>
                @empty
                    <p class="product__desc">No reviews yet.</p>
                @endforelse
            </div>
        </section>

        @if($similarProducts->count())
            <section class="section">
                <div class="section__head"><h2>You may also like</h2></div>
                <div class="grid grid--products">
                    @foreach($similarProducts as $similar)
                        @include('website.partials.product-card', ['product' => $similar])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</main>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.gallery__thumb').forEach((thumb) => {
    thumb.addEventListener('click', () => {
        document.getElementById('main-image').src = thumb.querySelector('img').src;
        document.querySelectorAll('.gallery__thumb').forEach((t) => t.classList.toggle('is-active', t === thumb));
    });
});

document.querySelectorAll('[data-step]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById('quantity');
        input.value = Math.max(1, (parseInt(input.value, 10) || 1) + Number(button.dataset.step));
    });
});

document.querySelectorAll('[data-panel]').forEach((tab) => {
    tab.addEventListener('click', () => {
        document.querySelectorAll('[data-panel]').forEach((t) => t.classList.toggle('is-active', t === tab));
        document.querySelectorAll('[data-panel-content]').forEach((panel) => {
            panel.hidden = panel.dataset.panelContent !== tab.dataset.panel;
        });
    });
});
</script>
@endpush
