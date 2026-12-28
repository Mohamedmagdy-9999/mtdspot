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
            <p>Our story, and how to reach us.</p>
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
