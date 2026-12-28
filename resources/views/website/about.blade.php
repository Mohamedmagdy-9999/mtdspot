@extends('website.layout')

@section('title', 'About us')

@section('content')
@php
    $setting = App\Models\Setting::latest()->first();
@endphp
<main>
    <header class="page-hero">
        <div class="container">
            <span class="section__eyebrow">About us</span>
            <h1>Get to know Vibe Vamp</h1>
            <p>Who we are, and how to shop with us.</p>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span>/</span><span>About us</span>
            </nav>
        </div>
    </header>

    <div class="container">
        @if($about)
            <section class="story">
                <div class="story__media">
                    @if($about->image_url)
                        <img src="{{ $about->image_url }}" alt="About Vibe Vamp">
                    @else
                        <div class="story__mark"><img src="{{ asset('website/assets/logo-mark.png') }}" alt="Vibe Vamp"></div>
                    @endif
                </div>
                <div>
                    <span class="section__eyebrow">Our story</span>
                    <div class="story__text">{!! $about->text !!}</div>
                    <a href="{{ route('home') }}#new-arrivals" class="btn btn--primary">Shop new arrivals</a>
                </div>
            </section>
        @else
            <div class="grid"><div class="empty"><i class="fas fa-spa"></i><h3>Our story is coming soon</h3></div></div>
        @endif

        <section class="section">
            <div class="section__intro">
                <span class="section__eyebrow">Shop your way</span>
                <h2>Everything in one place</h2>
            </div>
            <div class="features">
                <article class="feature">
                    <span class="feature__icon"><i class="far fa-heart" aria-hidden="true"></i></span>
                    <h3>Save your favorites</h3>
                    <p>Keep the products and offers you like in your wishlist and come back to them.</p>
                    <a href="{{ route('user_wishlist') }}" class="section__link">Open wishlist <i class="fas fa-arrow-right"></i></a>
                </article>
                <article class="feature">
                    <span class="feature__icon"><i class="fas fa-box" aria-hidden="true"></i></span>
                    <h3>Follow your orders</h3>
                    <p>See your orders and where each one stands from your account.</p>
                    <a href="{{ route('profile') }}#orders" class="section__link">Track orders <i class="fas fa-arrow-right"></i></a>
                </article>
                <article class="feature">
                    <span class="feature__icon"><i class="far fa-comments" aria-hidden="true"></i></span>
                    <h3>Ask us anything</h3>
                    <p>Send us a question about a product or an order and our team will reply.</p>
                    <a href="{{ route('website_contact') }}" class="section__link">Contact us <i class="fas fa-arrow-right"></i></a>
                </article>
            </div>
        </section>

        @if(count(optional($setting)->contacts() ?? []))
            <section class="section">
                <div class="section__intro">
                    <span class="section__eyebrow">Stay close</span>
                    <h2>Connect with us</h2>
                </div>
                @include('website.partials.contact-cards')
            </section>
        @endif
    </div>
</main>
@endsection
