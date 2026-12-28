@extends('admin.layout')

@section('content')
    <div class="vv-head">
        <div>
            <h1>{{ trans('main.customer_reviews') }}</h1>
            <p>{{ trans('main.customer_reviews_help') }}</p>
        </div>
    </div>


    @if(App\Models\Comment::canAddManually())
        <div class="vv-card">
            <h2>{{ trans('main.add_review') }}</h2>
            <form action="{{ route('admin.review.store') }}" method="POST">
                @csrf
                @include('admin.review._form', ['comment' => new App\Models\Comment()])
                <div class="vv-actions justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary px-4">{{ trans('main.save') }}</button>
                </div>
            </form>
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
                            <td>{{ $comment->rate }} / 5</td>
                            <td style="min-width: 240px; white-space: normal;">{{ $comment->comment }}</td>
                            <td>{{ $comment->show_on_home ? trans('main.shown') : trans('main.hidden') }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                <form action="{{ route('admin.review.toggle', $comment->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm {{ $comment->show_on_home ? 'btn-light' : 'btn-primary' }}">
                                        {{ $comment->show_on_home ? trans('main.hide') : trans('main.show') }}
                                    </button>
                                </form>
                                {{-- A customer's own words can be removed but not rewritten --}}
                                @include('admin.partials.row-actions', ['edit' => $comment->user_id ? null : route('admin.review.edit', $comment->id), 'delete' => route('admin.review.destroy', $comment->id), 'name' => $comment->user_name])
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
