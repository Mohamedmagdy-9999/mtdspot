@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.expert_reviews') }}</h1></div>


    @allowed('admin.expert-review.store')
    <div class="vv-card">
        <form action="{{ route('admin.expert-review.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.expert-review._fields', ['review' => new App\Models\ExpertReview()])
        </form>
    </div>
    @endallowed

    <div class="vv-card">
        <div class="table-responsive">
            <table id="file-datatable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ trans('main.image') }}</th>
                        <th>{{ trans('main.title_ar') }}</th>
                        <th>{{ trans('main.title_en') }}</th>
                        <th>{{ trans('main.status') }}</th>
                        <th>{{ trans('main.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reviews as $review)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><img src="{{ $review->image_url }}" class="vv-thumb" alt=""></td>
                            <td>{{ $review->title_ar }}</td>
                            <td>{{ $review->title_en }}</td>
                            <td>{{ $review->is_active ? trans('main.shown') : trans('main.hidden') }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    @allowed('admin.expert-review.edit')
                                    <a href="{{ route('admin.expert-review.edit', $review->id) }}" class="btn btn-sm btn-primary" title="{{ trans('main.edit') }}"><i class="fa fa-pencil"></i></a>
                                    @endallowed
                                    @allowed('admin.expert-review.destroy')
                                    <form action="{{ route('admin.expert-review.destroy', $review->id) }}" method="POST" data-confirm="{{ trans('main.confirm_delete') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="{{ trans('main.delete') }}"><i class="fa fa-trash"></i></button>
                                    </form>
                                    @endallowed
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
