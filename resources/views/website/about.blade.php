@extends('website.layout')

@section('title', 'About us')

@section('content')
<main>
    <div class="page-header">
        <div class="container">
            <h1>About us</h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span>/</span><span>About us</span>
            </nav>
        </div>
    </div>

    <div class="container">
        @if($about)
            <section class="about">
                <div>{!! $about->text !!}</div>
                @if($about->image_url)
                    <img src="{{ $about->image_url }}" alt="About Vibe Vamp">
                @endif
            </section>
        @else
            <div class="grid"><div class="empty"><i class="fas fa-spa"></i><h3>Our story is coming soon</h3></div></div>
        @endif

        @php($setting = App\Models\Setting::latest()->first())
        @if(count(optional($setting)->contacts() ?? []))
            <section class="section">
                <div class="section__head">
                    <div>
                        <span class="section__eyebrow">Stay close</span>
                        <h2>Connect with us</h2>
                    </div>
                    <a href="{{ route('website_contact') }}" class="section__link">Contact us <i class="fas fa-arrow-right"></i></a>
                </div>
                @include('website.partials.contact-cards')
            </section>
        @endif
    </div>
</main>
@endsection
