{{-- Ways to reach the store, taken from Admin > Settings. Empty ones are left out. --}}
<div class="contacts">
    @foreach(optional($setting)->contacts() ?? [] as $contact)
        <a href="{{ $contact['url'] }}" class="contact" @if($contact['external']) target="_blank" rel="noopener" @endif>
            <span class="contact__icon"><i class="{{ $contact['icon'] }}" aria-hidden="true"></i></span>
            <span class="contact__text">
                <b>{{ $contact['label'] }}</b>
                <small>{{ $contact['text'] }}</small>
            </span>
        </a>
    @endforeach
</div>
