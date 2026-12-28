@php
    $image = $product->clean_image_link_1 ?: ($product->images_urls[0] ?? asset('website/assets/logo-mark.png'));
    $rating = $product->average_rating;
@endphp
<article class="card" data-price="{{ (float) $product->price }}" data-rating="{{ (float) $rating }}">
    <div class="card__media">
        <a href="{{ route('single_product', $product->id) }}" tabindex="-1">
            <img src="{{ $image }}" alt="{{ $product->name_en }}" loading="lazy">
        </a>
        @if($actions ?? true)
            <button type="button" class="icon-btn card__fav" data-favorite="{{ $product->id }}" aria-label="Save to wishlist" aria-pressed="false">
                <i class="far fa-heart"></i>
            </button>
        @endif
    </div>
    <div class="card__body">
        <a href="{{ route('single_product', $product->id) }}">
            <h3 class="card__title">{{ $product->name_en }}</h3>
        </a>
        @if($rating > 0)
            <div class="card__rating"><i class="fas fa-star"></i> {{ $rating }}</div>
        @endif
        <div class="card__price">{{ number_format((float) $product->price, 2) }} EGP</div>
    </div>
    @if($actions ?? true)
        <button type="button" class="btn btn--outline btn--sm btn--block" data-add-to-cart="{{ $product->id }}">Add to bag</button>
    @endif
</article>
