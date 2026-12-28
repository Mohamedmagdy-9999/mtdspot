@extends('website.layout')

@section('title', 'Contact us')

@section('content')
<main>
    <div class="page-header">
        <div class="container">
            <h1>Contact us</h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span>/</span><span>Contact us</span>
            </nav>
        </div>
    </div>

    <div class="container">
        <section class="contact-page">
            <div class="contact-page__intro">
                <span class="section__eyebrow">Get in touch</span>
                <h2>We are here to help</h2>
                <p>Ask about a product or an order. Choose the way that suits you.</p>
            </div>
            @if(count(optional($setting)->contacts() ?? []))
                @include('website.partials.contact-cards')
            @else
                <div class="empty"><i class="far fa-envelope"></i><h3>Contact details are coming soon</h3></div>
            @endif

            @if(\App\Models\SupportChat::ready())
                <div class="contact-form">
                    <h3>Send us a message</h3>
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
                        <label>Message
                            <textarea name="body" rows="5" maxlength="2000" dir="auto" required></textarea>
                        </label>
                        <button type="submit" class="btn btn--primary btn--block">Send message</button>
                    </form>
                </div>
            @endif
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
