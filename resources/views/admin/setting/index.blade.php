@extends('admin.layout')

@section('content')
    <div class="vv-head"><h1>{{ trans('main.settings') }}</h1></div>

    @unless(Illuminate\Support\Facades\Schema::hasColumn('settings', 'linkedin'))
        <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-3">
            <span>{{ trans('main.linkedin_update_needed') }}</span>
            <form action="{{ route('admin.update_database') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">{{ trans('main.update_database') }}</button>
            </form>
        </div>
    @endunless

    <form action="{{ route('admin.update_setting', $setting->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="vv-card">
            <h2>{{ trans('main.store_details') }}</h2>
            <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="name">{{ trans('main.name') }}</label>
                <input type="text" id="name" name="name" dir="ltr" class="form-control" value="{{ old('name', $setting->name) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">{{ trans('main.email') }}</label>
                <input type="email" id="email" name="email" dir="ltr" class="form-control" value="{{ old('email', $setting->email) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="phone">{{ trans('main.phone') }}</label>
                <input type="tel" id="phone" name="phone" dir="ltr" class="form-control" value="{{ old('phone', $setting->phone) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="keyword">{{ trans('main.keyword') }}</label>
                <input type="text" id="keyword" name="keyword" dir="ltr" class="form-control" value="{{ old('keyword', $setting->keyword) }}">
            </div>
            <div class="col-12">
                <label class="form-label" for="logo">{{ trans('main.logo') }}</label>
                <input type="file" id="logo" name="logo" class="form-control" accept="image/*">
                @if($setting->logo)
                    <div class="vv-previews"><img src="{{ asset('admin/setting/' . $setting->logo) }}" alt=""></div>
                @endif
            </div>
            </div>
        </div>
        <div class="vv-card">
            <h2>{{ trans('main.social_links') }}</h2>
            <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="facebook">{{ trans('main.facebook') }}</label>
                <input type="text" id="facebook" name="facebook" dir="ltr" class="form-control" value="{{ old('facebook', $setting->facebook) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="instagram">{{ trans('main.instagram') }}</label>
                <input type="text" id="instagram" name="instagram" dir="ltr" class="form-control" value="{{ old('instagram', $setting->instagram) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="twitter">{{ trans('main.twitter') }}</label>
                <input type="text" id="twitter" name="twitter" dir="ltr" class="form-control" value="{{ old('twitter', $setting->twitter) }}">
            </div>
            @if(Illuminate\Support\Facades\Schema::hasColumn('settings', 'linkedin'))
                <div class="col-md-6">
                    <label class="form-label" for="linkedin">{{ trans('main.linkedin') }}</label>
                    <input type="text" id="linkedin" name="linkedin" dir="ltr" class="form-control" value="{{ old('linkedin', $setting->linkedin) }}">
                </div>
            @endif
            <div class="col-md-6">
                <label class="form-label" for="telegram">{{ trans('main.telegram') }}</label>
                <input type="text" id="telegram" name="telegram" dir="ltr" class="form-control" value="{{ old('telegram', $setting->telegram) }}">
            </div>
            </div>
        </div>
        <div class="vv-card">
            <h2>{{ trans('main.policies') }}</h2>
            <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="policy">{{ trans('main.policy') }}</label>
                <textarea id="policy" name="policy" class="form-control ckeditor">{{ old('policy', $setting->policy) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="sales_terms">{{ trans('main.sales_terms') }}</label>
                <textarea id="sales_terms" name="sales_terms" class="form-control ckeditor">{{ old('sales_terms', $setting->sales_terms) }}</textarea>
            </div>
            </div>
        </div>
        <div class="vv-savebar">@allowed('admin.update_setting') <button type="submit" class="btn btn-primary px-5">{{ trans('main.save') }}</button> @endallowed</div>
    </form>
@endsection
