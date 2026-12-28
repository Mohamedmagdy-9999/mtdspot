@extends('website.layout')

@section('content')
<main>
    {{-- Full-width hero --}}
    @if($sliders->count())
        <section class="hero" data-slider aria-label="Highlights">
            <div class="hero__track">
                @foreach($sliders as $slider)
                    <div class="hero__slide {{ $loop->first ? 'is-active' : '' }}">
                        @if($slider->image_url)
                            <img src="{{ $slider->image_url }}" alt="{{ $slider->name_en ?? 'Vibe Vamp' }}">
                        @endif
                        <div class="hero__caption">
                            <div class="container">
                                <span class="hero__eyebrow">Vibe Vamp Beauty</span>
                                @if($slider->name_en)
                                    <h2>{{ $slider->name_en }}</h2>
                                @endif
                                @if($slider->desc_en)
                                    <p>{{ \Illuminate\Support\Str::limit($slider->desc_en, 120) }}</p>
                                @endif
                                <span class="btn btn--light">View offer <i class="fas fa-arrow-right"></i></span>
                            </div>
                        </div>
                        {{-- The whole slide opens the offer --}}
                        <a href="{{ route('offer', $slider->id) }}" class="hero__link" aria-label="View offer: {{ $slider->name_en }}"></a>
                    </div>
                @endforeach
            </div>
            @if($sliders->count() > 1)
                <div class="hero__controls">
                    <div class="container">
                        <div class="hero__dots">
                            @foreach($sliders as $slider)
                                <button type="button" class="hero__dot {{ $loop->first ? 'is-active' : '' }}" aria-label="Slide {{ $loop->iteration }}"><span></span></button>
                            @endforeach
                        </div>
                        <div class="hero__arrows">
                            <button type="button" class="hero__nav hero__nav--prev" aria-label="Previous slide"><i class="fas fa-arrow-left"></i></button>
                            <button type="button" class="hero__nav hero__nav--next" aria-label="Next slide"><i class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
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

    <div class="container">
        @if($cats->count())
            <section class="section">
                <div class="section__head">
                    <div>
                        <span class="section__eyebrow">Explore</span>
                        <h2>Shop by category</h2>
                    </div>
                    <div class="scroll-nav" hidden>
                        <button type="button" class="icon-btn" data-scroll="-1" aria-label="Previous categories"><i class="fas fa-arrow-left"></i></button>
                        <button type="button" class="icon-btn" data-scroll="1" aria-label="Next categories"><i class="fas fa-arrow-right"></i></button>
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
                            <span class="category__name">{{ $cat->name_en }} <i class="fas fa-arrow-right"></i></span>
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

        {{-- Filled from the API; stays hidden while there is nothing to show --}}
        <section class="section" id="expert-reviews" hidden>
            <div class="section__head">
                <div>
                    <span class="section__eyebrow">From the pros</span>
                    <h2>Expert reviews</h2>
                </div>
                <div class="scroll-nav" hidden>
                    <button type="button" class="icon-btn" data-scroll="-1" aria-label="Previous expert reviews"><i class="fas fa-arrow-left"></i></button>
                    <button type="button" class="icon-btn" data-scroll="1" aria-label="Next expert reviews"><i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            <div class="reviews-row"></div>
        </section>

        <section class="section" id="user-reviews" hidden>
            <div class="section__head">
                <div>
                    <span class="section__eyebrow">In their words</span>
                    <h2>Customer reviews</h2>
                </div>
                <div class="scroll-nav" hidden>
                    <button type="button" class="icon-btn" data-scroll="-1" aria-label="Previous customer reviews"><i class="fas fa-arrow-left"></i></button>
                    <button type="button" class="icon-btn" data-scroll="1" aria-label="Next customer reviews"><i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            <div class="reviews-row"></div>
        </section>

        <section class="section perks">
            <div><i class="fas fa-truck-fast"></i><strong>Delivery to your door</strong>Across Egypt’s governorates</div>
            <div><i class="fas fa-money-bill-wave"></i><strong>Cash on delivery</strong>Pay when your order arrives</div>
            <div><i class="far fa-heart"></i><strong>Your wishlist</strong>Save favourites for later</div>
        </section>
    </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
    // Arrows appear only when a row does not fit on one screen
    function scroller(row) {
        const arrows = row.closest('section').querySelector('.scroll-nav');
        const update = () => { arrows.hidden = row.scrollWidth <= row.clientWidth + 1; };
        arrows.querySelectorAll('[data-scroll]').forEach((button) => {
            button.addEventListener('click', () => row.scrollBy({ left: Number(button.dataset.scroll) * row.clientWidth * 0.8, behavior: 'smooth' }));
        });
        window.addEventListener('resize', update);
        update();
    }

    const categories = document.querySelector('.category-row');
    if (categories) scroller(categories);

    // Long texts are cut to a few lines, with a button to read the rest
    function readMore(row) {
        row.querySelectorAll('[data-clamp]').forEach((text) => {
            if (text.scrollHeight <= text.clientHeight + 1) return;
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'read-more';
            button.textContent = 'Read more';
            button.addEventListener('click', () => {
                button.textContent = text.classList.toggle('is-open') ? 'Show less' : 'Read more';
            });
            text.after(button);
        });
    }

    async function fill(id, url, template) {
        const section = document.getElementById(id);
        const res = await VV.request(url);
        if (!res.data.length) return;
        const row = section.querySelector('.reviews-row');
        row.innerHTML = res.data.map(template).join('');
        section.hidden = false;
        // Measured after the section is shown
        readMore(row);
        scroller(row);
    }

    // A section that fails to load simply stays hidden
    fill('expert-reviews', @json(url('api/expert_reviews')), (r) => `
        <article class="expert">
            <img src="${VV.escape(r.image_url)}" alt="" loading="lazy">
            <div>
                <h3>${VV.escape(r.title_en)}</h3>
                <p data-clamp dir="auto">${VV.escape(r.description_en)}</p>
            </div>
        </article>
    `).catch(() => {});

    const productUrl = @json(url('product'));
    const stars = (rate) => [1, 2, 3, 4, 5].map((i) => `<i class="${i <= rate ? 'fas' : 'far'} fa-star"></i>`).join('');

    fill('user-reviews', @json(url('api/reviews')), (r) => `
        <article class="quote">
            ${r.rate ? `<div class="quote__stars" role="img" aria-label="${VV.escape(r.rate)} out of 5 stars">${stars(r.rate)}</div>` : ''}
            <p data-clamp dir="auto">${VV.escape(r.comment)}</p>
            <footer>
                <span class="avatar">${r.user_image ? `<img src="${VV.escape(r.user_image)}" alt="">` : '<i class="far fa-user"></i>'}</span>
                <div>
                    <strong dir="auto">${VV.escape(r.user_name)}</strong>
                    ${r.product_name_en ? `<a href="${productUrl}/${VV.escape(r.product_id)}">${VV.escape(r.product_name_en)}</a>` : ''}
                </div>
            </footer>
        </article>
    `).catch(() => {});
})();
</script>
@endpush
