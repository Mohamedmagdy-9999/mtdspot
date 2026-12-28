@extends('website.layout')

@section('content')
<main>
    <div class="container">
        @if($sliders->count())
            <section class="hero" data-slider aria-label="Highlights">
                <div class="hero__track">
                    @foreach($sliders as $slider)
                        <div class="hero__slide">
                            <img src="{{ $slider->image_url }}" alt="{{ $slider->name_en ?? 'Vibe Vamp' }}">
                            @if($slider->name_en)
                                <div class="hero__caption">
                                    <h2>{{ $slider->name_en }}</h2>
                                    @if($slider->desc_en)
                                        <p>{{ \Illuminate\Support\Str::limit($slider->desc_en, 120) }}</p>
                                    @endif
                                    <a href="#new-arrivals" class="btn btn--light">Shop now</a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                @if($sliders->count() > 1)
                    <button type="button" class="icon-btn hero__nav hero__nav--prev" aria-label="Previous slide"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="icon-btn hero__nav hero__nav--next" aria-label="Next slide"><i class="fas fa-chevron-right"></i></button>
                    <div class="hero__dots">
                        @foreach($sliders as $slider)
                            <button type="button" class="hero__dot {{ $loop->first ? 'is-active' : '' }}" aria-label="Slide {{ $loop->iteration }}"></button>
                        @endforeach
                    </div>
                @endif
            </section>
        @else
            <section class="hero hero--brand">
                <span class="section__eyebrow">Vibe Vamp Beauty</span>
                <h1>Beauty that matches your vibe</h1>
                <a href="#new-arrivals" class="btn btn--primary">Shop new arrivals</a>
            </section>
        @endif

        @if($cats->count())
            <section class="section">
                <div class="section__head">
                    <div>
                        <span class="section__eyebrow">Explore</span>
                        <h2>Shop by category</h2>
                    </div>
                </div>
                <div class="category-row">
                    @foreach($cats as $cat)
                        <a href="{{ route('single_category', $cat->id) }}" class="category">
                            <span class="category__media">
                                @if($cat->image_url)
                                    <img src="{{ $cat->image_url }}" alt="" loading="lazy">
                                @else
                                    <i class="fas fa-spa"></i>
                                @endif
                            </span>
                            <span class="category__name">{{ $cat->name_en }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="section" id="new-arrivals">
            <div class="section__head">
                <div>
                    <span class="section__eyebrow">Just in</span>
                    <h2>New arrivals</h2>
                </div>
            </div>
            <div class="grid grid--products">
                @forelse($best_products as $product)
                    @include('website.partials.product-card', ['product' => $product])
                @empty
                    <div class="empty">
                        <i class="fas fa-spa"></i>
                        <h3>New products are on the way</h3>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="section perks">
            <div><i class="fas fa-truck-fast"></i><strong>Delivery to your door</strong>Across Egypt’s governorates</div>
            <div><i class="fas fa-money-bill-wave"></i><strong>Cash on delivery</strong>Pay when your order arrives</div>
            <div><i class="far fa-heart"></i><strong>Your wishlist</strong>Save favourites for later</div>
        </section>
    </div>
</main>
@endsection
