@extends('admin.layout')

@section('content')
    <div class="vv-head">
        <div>
            <h1>{{ trans('main.customer_reviews') }}</h1>
            <p>{{ trans('main.customer_reviews_help') }}</p>
        </div>
        @allowed('admin.review.store')
        @if(App\Models\Comment::canAddManually())
            <button type="button" class="btn btn-primary px-3" data-bs-toggle="collapse" data-bs-target="#review-form" aria-controls="review-form">
                <i class="fa fa-plus"></i> {{ trans('main.add_review') }}
            </button>
        @endif
        @endallowed
    </div>


    @allowed('admin.review.store')
    @if(App\Models\Comment::canAddManually())
        <div class="collapse {{ $errors->any() || $comments->isEmpty() ? 'show' : '' }}" id="review-form">
        <div class="vv-card">
            <h2>{{ trans('main.add_review') }}</h2>
            <form action="{{ route('admin.review.store') }}" method="POST">
                @csrf
                @include('admin.review._form', ['comment' => new App\Models\Comment()])
                <div class="vv-savebar vv-savebar--card">
                    <button type="button" class="btn btn-light" data-bs-toggle="collapse" data-bs-target="#review-form">{{ trans('main.cancel') }}</button>
                    <button type="submit" class="btn btn-primary px-4">{{ trans('main.save') }}</button>
                </div>
            </form>
        </div>
        </div>
    @else
        <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-3">
            <span>{{ trans('main.review_update_needed') }}</span>
            <form action="{{ route('admin.update_database') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">{{ trans('main.update_database') }}</button>
            </form>
        </div>
    @endif
    @endallowed

    <div class="vv-card">
        <div class="table-responsive">
            <table id="file-datatable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ trans('main.user') }}</th>
                        <th>{{ trans('main.product') }}</th>
                        <th>{{ trans('main.rating') }}</th>
                        <th>{{ trans('main.text') }}</th>
                        <th>{{ trans('main.status') }}</th>
                        <th>{{ trans('main.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($comments as $comment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $comment->user_name ?? '-' }}
                                @unless($comment->user_id)
                                    <span class="status-badge neutral-status d-inline-block">{{ trans('main.added_by_admin') }}</span>
                                @endunless
                            </td>
                            <td>{{ $comment->product->name_ar ?? '-' }}</td>
                            <td class="text-nowrap" data-order="{{ (int) $comment->rate }}">
                                <span class="vv-stars" title="{{ (int) $comment->rate }} / 5">{{ str_repeat('★', max(0, min(5, (int) $comment->rate))) }}<i>{{ str_repeat('★', 5 - max(0, min(5, (int) $comment->rate))) }}</i></span>
                            </td>
                            <td class="vv-clamp" dir="auto">{{ $comment->comment }}</td>
                            <td><span class="status-badge {{ $comment->show_on_home ? 'active-status' : 'neutral-status' }}">{{ $comment->show_on_home ? trans('main.shown') : trans('main.hidden') }}</span></td>
                            <td>
                                <div class="d-flex gap-2">
                                @allowed('admin.review.toggle')
                                <form action="{{ route('admin.review.toggle', $comment->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm {{ $comment->show_on_home ? 'btn-light' : 'btn-primary' }}">
                                        {{ $comment->show_on_home ? trans('main.hide') : trans('main.show') }}
                                    </button>
                                </form>
                                @endallowed
                                {{-- A customer's own words can be removed but not rewritten --}}
                                @include('admin.partials.row-actions', ['resource' => 'review', 'editRoute' => 'admin.review.edit', 'edit' => $comment->user_id ? null : route('admin.review.edit', $comment->id), 'delete' => route('admin.review.destroy', $comment->id), 'name' => $comment->user_name])
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
