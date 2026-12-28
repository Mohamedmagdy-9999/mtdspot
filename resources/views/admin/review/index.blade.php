@extends('admin.layout')

@section('content')
    <div class="vv-head">
        <div>
            <h1>{{ trans('main.customer_reviews') }}</h1>
            <p>{{ trans('main.customer_reviews_help') }}</p>
        </div>
    </div>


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
                            <td>{{ $comment->user->name ?? '-' }}</td>
                            <td>{{ $comment->product->name_ar ?? '-' }}</td>
                            <td>{{ $comment->rate }} / 5</td>
                            <td style="min-width: 240px; white-space: normal;">{{ $comment->comment }}</td>
                            <td>{{ $comment->show_on_home ? trans('main.shown') : trans('main.hidden') }}</td>
                            <td>
                                <form action="{{ route('admin.review.toggle', $comment->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm {{ $comment->show_on_home ? 'btn-light' : 'btn-primary' }}">
                                        {{ $comment->show_on_home ? trans('main.hide') : trans('main.show') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
