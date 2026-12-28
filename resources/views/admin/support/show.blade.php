@extends('admin.layout')

@section('content')
    <div class="vv-head">
        <div>
            <a href="{{ route('admin.support.index') }}" class="vv-back"><i class="fa fa-arrow-left"></i> {{ trans('main.users_ask') }}</a>
            <h1 dir="auto">{{ $chat->displayName() }}</h1>
            <p dir="ltr">{{ $chat->displayContact() }}</p>
        </div>
    </div>

    <div class="vv-card vv-conversation">
        <div class="vv-messages" aria-live="polite">
            @foreach($chat->messages as $message)
                <div class="vv-message {{ $message->from_admin ? 'vv-message--mine' : '' }}">
                    <div class="vv-message__bubble">
                        @if($message->image_url)
                            <a href="{{ $message->image_url }}" target="_blank" rel="noopener"><img src="{{ $message->image_url }}" alt="{{ trans('main.image') }}"></a>
                        @endif
                        @if($message->body)
                            <p dir="auto">{{ $message->body }}</p>
                        @endif
                    </div>
                    <small>{{ $message->from_admin ? $message->admin_name . ' · ' : '' }}<span dir="ltr">{{ optional($message->created_at)->format('Y-m-d h:i A') }}</span></small>
                </div>
            @endforeach
        </div>

        @allowed('admin.support.reply')
        <form action="{{ route('admin.support.reply', $chat->id) }}" method="POST" enctype="multipart/form-data" class="vv-reply">
            @csrf
            <textarea name="body" class="form-control" rows="2" maxlength="2000" dir="auto" placeholder="{{ trans('main.write_reply') }}" aria-label="{{ trans('main.write_reply') }}">{{ old('body') }}</textarea>
            <div class="vv-reply__tools">
                <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp" aria-label="{{ trans('main.image') }}">
                <small class="text-muted">{{ trans('main.chat_image_hint') }}</small>
                <button type="submit" class="btn btn-primary px-4"><i class="fa fa-paper-plane"></i> {{ trans('main.send') }}</button>
            </div>
        </form>
        @endallowed
    </div>
@endsection

@push('scripts')
<script>
(function () {
    var list = document.querySelector('.vv-messages');
    list.scrollTop = list.scrollHeight;

    // New messages appear without reloading, so a half-written reply is kept
    setInterval(function () {
        if (document.hidden) return;
        fetch(window.location.href, { credentials: 'same-origin' })
            .then(function (response) { return response.ok ? response.text() : ''; })
            .then(function (html) {
                var fresh = new DOMParser().parseFromString(html, 'text/html').querySelector('.vv-messages');
                if (fresh && fresh.children.length !== list.children.length) {
                    list.innerHTML = fresh.innerHTML;
                    list.scrollTop = list.scrollHeight;
                }
            })
            .catch(function () {});
    }, 10000);
})();
</script>
@endpush
