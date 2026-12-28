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
                    @if($slider->bagPrice() > 0)
                        <div class="offer__price">
                            <strong>{{ number_format($slider->bagPrice(), 2) }} EGP</strong>
                            @if((float) $slider->discount > $slider->bagPrice())
                                <del>{{ number_format((float) $slider->discount, 2) }} EGP</del>
                            @endif
                        </div>
                    @endif
                    <div class="offer__actions">
                        @if($canShop)
                            <button type="button" class="btn btn--primary" data-offer-add="{{ $slider->id }}"><i class="fas fa-bag-shopping"></i> Add to bag</button>
                            <button type="button" class="btn btn--outline" data-offer-favorite="{{ $slider->id }}" aria-pressed="false"><i class="far fa-heart"></i> Favorite</button>
                        @endif
                        <a href="#offer-items" class="btn">See the items <i class="fas fa-arrow-down"></i></a>
                    </div>
                </div>
            </section>

            <section class="section" id="offer-items">
                <div class="section__head">
                    <h2>In this offer</h2>
                </div>
                <div class="grid grid--products">
                    @forelse($slider->products as $product)
                        @include('website.partials.product-card', ['product' => $product, 'actions' => false])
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
