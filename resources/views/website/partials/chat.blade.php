{{-- Floating chat button. Visitors send text or a small picture; the store answers from the admin panel. --}}
<div class="chat" data-url="{{ route('chat.messages') }}" data-has-chat="{{ auth()->check() || request()->cookie('vv_chat') ? 1 : 0 }}">
    <section class="chat__panel" id="chat-panel" role="dialog" aria-label="Chat with Vibe Vamp" hidden>
        <header class="chat__head">
            <img src="{{ asset('website/assets/logo-mark.png') }}" alt="">
            <div>
                <strong>Vibe Vamp</strong>
                <small>Send us a message and we will reply here</small>
            </div>
            <button type="button" class="chat__close" aria-label="Close chat"><i class="fas fa-xmark"></i></button>
        </header>
        <div class="chat__body" aria-live="polite">
            <div class="chat__msg"><p>Hi, welcome to Vibe Vamp. How can we help you?</p></div>
            <div class="chat__list"></div>
        </div>
        <div class="chat__preview" hidden>
            <img alt="Selected picture">
            <button type="button" aria-label="Remove picture"><i class="fas fa-xmark"></i></button>
        </div>
        <form class="chat__form">
            <label class="chat__attach" title="Attach a picture">
                <i class="far fa-image" aria-hidden="true"></i>
                <span class="sr-only">Attach a picture</span>
                <input type="file" accept="image/jpeg,image/png,image/webp">
            </label>
            <textarea rows="1" maxlength="2000" placeholder="Write your message…" aria-label="Your message" dir="auto"></textarea>
            <button type="submit" class="chat__send" aria-label="Send"><i class="fas fa-paper-plane"></i></button>
        </form>
    </section>
    <button type="button" class="chat__toggle" aria-label="Chat with us" aria-expanded="false" aria-controls="chat-panel">
        <i class="fas fa-comment-dots"></i>
        <span class="header__badge">0</span>
    </button>
</div>
