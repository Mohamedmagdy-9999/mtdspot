@extends('admin.layout')

@section('content')
    @php($formOpen = $errors->any() || $sliders->isEmpty())
    <div class="vv-head">
        <div>
            <h1>{{ trans('main.slider') }}</h1>
            <p>{{ trans('main.offers_summary', ['total' => $sliders->count(), 'live' => $sliders->filter(function ($s) { return $s->is_active && !$s->isExpired(); })->count()]) }}</p>
        </div>
        @allowed('admin.slider.store')
        <button type="button" class="btn btn-primary px-3" data-bs-toggle="collapse" data-bs-target="#offer-form" aria-expanded="{{ $formOpen ? 'true' : 'false' }}" aria-controls="offer-form">
            <i class="fa fa-plus"></i> {{ trans('main.add_offer') }}
        </button>
        @endallowed
    </div>

    @unless(App\Models\Slider::hasOfferColumns() && App\Models\Slider::hasShopTables())
        <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-3">
            <span>{{ trans('main.database_update_needed') }}</span>
            <form action="{{ route('admin.update_database') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">{{ trans('main.update_database') }}</button>
            </form>
        </div>
    @endunless

    @allowed('admin.slider.store')
    <div class="collapse {{ $formOpen ? 'show' : '' }}" id="offer-form">
        <div class="vv-card">
            <form action="{{ route('admin.slider.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.slider._form', ['slider' => new App\Models\Slider()])
                <div class="vv-savebar vv-savebar--card">
                    <button type="button" class="btn btn-light" data-bs-toggle="collapse" data-bs-target="#offer-form">{{ trans('main.cancel') }}</button>
                    <button type="submit" class="btn btn-primary px-4">{{ trans('main.save') }}</button>
                </div>
            </form>
        </div>
    </div>
    @endallowed

    <div class="vv-card">
        <div class="table-responsive">
            <table id="file-datatable" class="table align-middle w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ trans('main.offer') }}</th>
                        <th>{{ trans('main.products') }}</th>
                        <th>{{ trans('main.price') }}</th>
                        <th>{{ trans('main.expire_date') }}</th>
                        <th>{{ trans('main.status') }}</th>
                        <th>{{ trans('main.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sliders as $slider)
                        @php($name = (app()->getLocale() === 'ar' ? $slider->name_ar : $slider->name_en) ?: ($slider->name_en ?: $slider->name_ar))
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="vv-offer">
                                    @if($slider->image_url)
                                        <img src="{{ $slider->image_url }}" alt="">
                                    @else
                                        <span class="vv-offer__blank"><i class="fa fa-picture-o"></i></span>
                                    @endif
                                    <b>{{ $name ?: '-' }}</b>
                                </div>
                            </td>
                            <td><span class="badge {{ $slider->products_count ? 'bg-primary-transparent' : 'bg-secondary' }}">{{ $slider->products_count }}</span></td>
                            <td class="text-nowrap">
                                {{ $slider->price ?? '-' }}
                                @if($slider->discount)
                                    <del class="text-muted ms-1">{{ $slider->discount }}</del>
                                @endif
                            </td>
                            <td class="text-nowrap" dir="ltr">{{ optional($slider->expire_date)->format('Y-m-d H:i') ?? trans('main.no_expiry') }}</td>
                            <td>
                                @if($slider->isExpired())
                                    <span class="status-badge inactive-status">{{ trans('main.expired') }}</span>
                                @elseif($slider->is_active)
                                    <span class="status-badge active-status">{{ trans('main.active') }}</span>
                                @else
                                    <span class="status-badge inactive-status">{{ trans('main.stopped') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    @unless($slider->isExpired())
                                        @allowed('admin.slider.toggle')
                                        <form action="{{ route('admin.slider.toggle', $slider->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            @php($toggle = trans($slider->is_active ? 'main.stop_offer' : 'main.resume_offer'))
                                            <button type="submit" class="vv-icon-btn" title="{{ $toggle }}" aria-label="{{ $toggle }}"><i class="fa {{ $slider->is_active ? 'fa-pause' : 'fa-play' }}"></i></button>
                                        </form>
                                        @endallowed
                                    @endunless
                                    @allowed('admin.slider.edit')
                                    <a href="{{ route('admin.slider.edit', $slider->id) }}" class="vv-icon-btn" title="{{ trans('main.edit') }}" aria-label="{{ trans('main.edit') }}"><i class="fa fa-pencil"></i></a>
                                    @endallowed
                                    @allowed('admin.slider.destroy')
                                    <form action="{{ route('admin.slider.destroy', $slider->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="vv-icon-btn vv-icon-btn--danger" title="{{ trans('main.delete') }}" aria-label="{{ trans('main.delete') }}"><i class="fa fa-trash"></i></button>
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
