@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.slider') }}</h1></div>

    @unless(App\Models\Slider::hasOfferColumns())
        <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-3">
            <span>{{ trans('main.database_update_needed') }}</span>
            <form action="{{ route('admin.update_database') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">{{ trans('main.update_database') }}</button>
            </form>
        </div>
    @endunless

    <div class="vv-card">
        <form action="{{ route('admin.slider.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.slider._form', ['slider' => new App\Models\Slider()])
            <div class="vv-actions justify-content-end mt-3">
                <button type="submit" class="btn btn-primary px-4">{{ trans('main.save') }}</button>
            </div>
        </form>
    </div>

    <div class="vv-card">
        <div class="table-responsive">
            <table id="file-datatable" class="table align-middle text-nowrap w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ trans('main.image') }}</th>
                        <th>{{ trans('main.english_name') }}</th>
                        <th>{{ trans('main.products') }}</th>
                        <th>{{ trans('main.price') }}</th>
                        <th>{{ trans('main.expire_date') }}</th>
                        <th>{{ trans('main.status') }}</th>
                        <th>{{ trans('main.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sliders as $slider)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($slider->image_url)
                                    <img src="{{ $slider->image_url }}" style="width:120px;height:56px;object-fit:cover;border-radius:10px" alt="">
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $slider->name_en ?? '-' }}</td>
                            <td>{{ $slider->products_count }}</td>
                            <td>
                                {{ $slider->price ?? '-' }}
                                @if($slider->discount)
                                    <del class="text-muted ms-1">{{ $slider->discount }}</del>
                                @endif
                            </td>
                            <td dir="ltr">{{ optional($slider->expire_date)->format('Y-m-d H:i') ?? trans('main.no_expiry') }}</td>
                            <td>
                                @if($slider->isExpired())
                                    <span class="badge bg-danger">{{ trans('main.expired') }}</span>
                                @elseif($slider->is_active)
                                    <span class="badge bg-success">{{ trans('main.active') }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ trans('main.stopped') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    @unless($slider->isExpired())
                                        <form action="{{ route('admin.slider.toggle', $slider->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-sm {{ $slider->is_active ? 'btn-warning' : 'btn-success' }}">
                                                <i class="fa {{ $slider->is_active ? 'fa-pause' : 'fa-play' }}"></i>
                                                {{ trans($slider->is_active ? 'main.stop_offer' : 'main.resume_offer') }}
                                            </button>
                                        </form>
                                    @endunless
                                    <a href="{{ route('admin.slider.edit', $slider->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-pencil"></i> {{ trans('main.edit') }}</a>
                                    <form action="{{ route('admin.slider.destroy', $slider->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i> {{ trans('main.delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
