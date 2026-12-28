@extends('website.layout')

@section('title', $slider->name_en ?? 'Offer')

@section('content')
<main>
    <div class="container">
        @if($live)
            <section class="offer">
                @if($slider->image_url)
                    <img class="offer__image" src="{{ $slider->image_url }}" alt="">
                @endif
                <div class="offer__info">
                    <span class="section__eyebrow">Limited offer</span>
                    <h1>{{ $slider->name_en ?? 'Special offer' }}</h1>
                    @if($slider->desc_en)
                        <p class="offer__desc">{{ $slider->desc_en }}</p>
                    @endif
                    @if($slider->expire_date)
                        <span class="offer__label">Ends in</span>
                        {{-- Seconds come from the server, so a wrong clock on the visitor's device does not matter --}}
                        <div class="countdown" data-seconds="{{ max(0, now()->diffInSeconds($slider->expire_date, false)) }}" role="timer">
                            <div><b data-unit="days">0</b><span>Days</span></div>
                            <div><b data-unit="hours">00</b><span>Hours</span></div>
                            <div><b data-unit="minutes">00</b><span>Minutes</span></div>
                            <div><b data-unit="seconds">00</b><span>Seconds</span></div>
                        </div>
                    @endif
                    <a href="#offer-items" class="btn btn--primary">See the items <i class="fas fa-arrow-down"></i></a>
                </div>
            </section>

            <section class="section" id="offer-items">
                <div class="section__head">
                    <h2>In this offer</h2>
                    @if($slider->products->isNotEmpty())
                        <div class="offer__actions">
                            <button type="button" class="btn btn--primary" id="offer-add"><i class="fas fa-bag-shopping"></i> Add offer to bag</button>
                            <button type="button" class="btn btn--outline" id="offer-favorite" aria-pressed="false"><i class="far fa-heart"></i> <span>Save offer</span></button>
                        </div>
                    @endif
                </div>
                <div class="grid grid--products">
                    @forelse($slider->products as $product)
                        @include('website.partials.product-card', ['product' => $product])
                    @empty
                        <div class="empty">
                            <i class="fas fa-spa"></i>
                            <h3>No items in this offer yet</h3>
                        </div>
                    @endforelse
                </div>
            </section>
        @else
            <section class="section grid">
                <div class="empty">
                    <i class="far fa-clock"></i>
                    <h3>This offer has ended</h3>
                    <p>Have a look at what is new.</p>
                    <a href="{{ route('home') }}" class="btn btn--primary">Back to the shop</a>
                </div>
            </section>
        @endif
    </div>
</main>
@endsection

@push('scripts')
<script>
// Add or save every item of the offer at once
(function () {
    const addButton = document.getElementById('offer-add');
    const favoriteButton = document.getElementById('offer-favorite');
    if (!addButton) return;

    const ids = @json($slider->products->pluck('id'));
    let missing = ids;

    async function refresh() {
        if (!VV.auth) return;
        const saved = ((await VV.request(VV.urls.favorites)).data || []).map((product) => Number(product.id));
        missing = ids.filter((id) => !saved.includes(Number(id)));
        const all = missing.length === 0;
        favoriteButton.setAttribute('aria-pressed', all);
        favoriteButton.querySelector('i').className = (all ? 'fas' : 'far') + ' fa-heart';
        favoriteButton.querySelector('span').textContent = all ? 'Saved' : 'Save offer';
    }

    async function run(button, action) {
        if (!VV.auth) {
            window.location.href = VV.urls.login;
            return;
        }
        button.disabled = true;
        try {
            await action();
        } catch (error) {
            VV.fail();
        }
        button.disabled = false;
    }

    addButton.addEventListener('click', () => run(addButton, async () => {
        for (const id of ids) {
            await VV.request(VV.urls.addToCart, 'POST', { product_id: id, quantity: 1 });
        }
        VV.toast('The offer items are in your bag', { link: VV.urls.cart, linkText: 'View bag' });
        await VV.refreshCart();
    }));

    favoriteButton.addEventListener('click', () => run(favoriteButton, async () => {
        await refresh();
        // The endpoint toggles: save only what is not saved yet, or remove all when everything is saved
        const removing = missing.length === 0;
        for (const id of removing ? ids : missing) {
            await VV.request(VV.urls.toggleFavorite, 'POST', { product_id: id });
        }
        VV.toast(removing ? 'Removed from your wishlist' : 'Saved to your wishlist');
        await VV.refreshFavorites();
        await refresh();
    }));

    // A heart on one of the cards was used
    document.addEventListener('favorites:changed', () => refresh().catch(() => {}));
    refresh().catch(() => {});
})();
</script>
<script>
(function () {
    const timer = document.querySelector('.countdown');
    if (!timer) return;

    const end = Date.now() + Number(timer.dataset.seconds) * 1000;
    const show = (unit, value) => {
        timer.querySelector('[data-unit="' + unit + '"]').textContent = String(value).padStart(2, '0');
    };

    function tick() {
        const left = Math.max(0, Math.round((end - Date.now()) / 1000));
        show('days', Math.floor(left / 86400));
        show('hours', Math.floor(left / 3600) % 24);
        show('minutes', Math.floor(left / 60) % 60);
        show('seconds', left % 60);
        // The server then shows the "offer has ended" message
        if (left === 0) {
            clearInterval(interval);
            setTimeout(() => window.location.reload(), 1500);
        }
    }

    const interval = setInterval(tick, 1000);
    tick();
})();
</script>
@endpush
