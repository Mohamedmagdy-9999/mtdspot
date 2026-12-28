@extends('admin.layout')

@section('content')
    <div class="vv-head">
        <div>
            <h1>{{ trans('main.users_ask') }}</h1>
            <p>{{ trans('main.users_ask_desc') }}</p>
        </div>
    </div>

    @if(!$ready)
        <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-3">
            <span>{{ trans('main.chat_update_needed') }}</span>
            <form action="{{ route('admin.update_database') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">{{ trans('main.update_database') }}</button>
            </form>
        </div>
    @else
        <div class="vv-card">
            <div class="table-responsive">
                <table id="file-datatable" class="table">
                    <thead>
                        <tr>
                            <th>{{ trans('main.customer') }}</th>
                            <th>{{ trans('main.last_message') }}</th>
                            <th>{{ trans('main.status') }}</th>
                            <th>{{ trans('main.time') }}</th>
                            <th>{{ trans('main.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($chats as $chat)
                            @php($last = $chat->messages->sortByDesc('id')->first())
                            <tr>
                                <td>
                                    <div class="vv-person">
                                        <span class="vv-avatar">{{ mb_strtoupper(mb_substr($chat->displayName(), 0, 1)) }}</span>
                                        <div><b dir="auto">{{ $chat->displayName() }}</b><small dir="ltr">{{ $chat->displayContact() }}</small></div>
                                    </div>
                                </td>
                                <td class="vv-clamp" dir="auto">{{ \Illuminate\Support\Str::limit(optional($last)->body ?: ($last ? trans('main.image') : '-'), 90) }}</td>
                                <td>
                                    @if($chat->admin_unread)
                                        <span class="status-badge warning-status">{{ trans('main.waiting_reply') }} ({{ $chat->admin_unread }})</span>
                                    @elseif($last && $last->from_admin)
                                        <span class="status-badge active-status">{{ trans('main.answered') }}</span>
                                    @else
                                        <span class="status-badge neutral-status">{{ trans('main.seen') }}</span>
                                    @endif
                                </td>
                                <td class="text-nowrap" data-order="{{ optional($chat->updated_at)->timestamp }}" dir="ltr">{{ optional($chat->updated_at)->format('Y-m-d h:i A') }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.support.show', $chat->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-reply"></i> {{ trans('main.reply') }}</a>
                                        @include('admin.partials.row-actions', ['resource' => 'support', 'editRoute' => 'admin.support.edit', 'delete' => route('admin.support.destroy', $chat->id), 'name' => $chat->displayName()])
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
