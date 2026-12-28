@extends('website.layout')

@section('title', 'Contact us')

@section('content')
@php
    $contacts = optional($setting)->contacts() ?? [];
    $direct = array_intersect_key($contacts, ['phone' => 1, 'email' => 1]);
    $social = array_diff_key($contacts, $direct);
    $canSend = \App\Models\SupportChat::ready();
@endphp
<main>
    <header class="page-hero">
        <div class="container">
            <span class="section__eyebrow">Get in touch</span>
            <h1>Contact us</h1>
            <p>Ask about a product or an order. Choose the way that suits you.</p>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span>/</span><span>Contact us</span>
            </nav>
        </div>
    </header>

    <div class="container">
        <section class="contact-layout {{ $canSend ? '' : 'contact-layout--single' }}">
            <aside class="contact-info">
                <h2>Contact details</h2>
                @forelse($direct as $contact)
                    <a href="{{ $contact['url'] }}" class="contact-info__row">
                        <span class="contact-info__icon"><i class="{{ $contact['icon'] }}" aria-hidden="true"></i></span>
                        <span><small>{{ $contact['label'] }}</small><b dir="ltr">{{ $contact['text'] }}</b></span>
                    </a>
                @empty
                    @if(!count($social))
                        <p>Contact details are coming soon.</p>
                    @endif
                @endforelse

                @if(count($social))
                    <div class="contact-info__social">
                        <small>Follow us</small>
                        <div>
                            @foreach($social as $contact)
                                <a href="{{ $contact['url'] }}" target="_blank" rel="noopener" aria-label="{{ $contact['label'] }}" title="{{ $contact['label'] }}"><i class="{{ $contact['icon'] }}" aria-hidden="true"></i></a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>

            @if($canSend)
                <div class="contact-form">
                    <h2>Send us a message</h2>
                    <p>Our reply appears in the chat button at the bottom of the page.</p>
                    <form id="contact-form" data-url="{{ route('chat.send') }}">
                        @guest
                            <label>Your name
                                <input type="text" name="name" maxlength="100" autocomplete="name" required>
                            </label>
                            <label>Phone or email
                                <input type="text" name="contact" maxlength="150" required>
                            </label>
                        @endguest
                        <label class="contact-form__wide">Message
                            <textarea name="body" rows="6" maxlength="2000" dir="auto" placeholder="How can we help?" required></textarea>
                        </label>
                        <div class="contact-form__wide">
                            <button type="submit" class="btn btn--primary">Send message <i class="fas fa-paper-plane"></i></button>
                        </div>
                    </form>
                </div>
            @endif
        </section>

        <section class="section">
            <div class="section__intro">
                <span class="section__eyebrow">Quick links</span>
                <h2>Looking for something else?</h2>
            </div>
            <div class="features">
                <a href="{{ route('profile') }}#orders" class="feature feature--link">
                    <span class="feature__icon"><i class="fas fa-box" aria-hidden="true"></i></span>
                    <h3>Track an order</h3>
                    <p>See where your order stands.</p>
                </a>
                <a href="{{ route('user_wishlist') }}" class="feature feature--link">
                    <span class="feature__icon"><i class="far fa-heart" aria-hidden="true"></i></span>
                    <h3>Your wishlist</h3>
                    <p>Return to the items you saved.</p>
                </a>
                <a href="{{ route('website_about_us') }}" class="feature feature--link">
                    <span class="feature__icon"><i class="fas fa-spa" aria-hidden="true"></i></span>
                    <h3>About Vibe Vamp</h3>
                    <p>Read our story.</p>
                </a>
            </div>
        </section>
    </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const form = document.getElementById('contact-form');
    if (!form) return;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const button = form.querySelector('button');
        button.disabled = true;
        try {
            await VV.sendMessage(form.dataset.url, new FormData(form));
            form.reset();
            VV.toast('Your message was sent. We will reply in the chat.');
            document.dispatchEvent(new CustomEvent('chat:sent'));
        } catch (error) {
            VV.toast(error.message, { error: true });
        }
        button.disabled = false;
    });
})();
</script>
@endpush
