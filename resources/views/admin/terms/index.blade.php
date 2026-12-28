@extends('admin.layout')

@section('content')

<div class="terms-page">

    {{-- PAGE HEADER --}}
    <div class="page-header">

        <div>
            <h1 class="page-title">
                {{ trans('main.terms') }}
            </h1>

            <p class="text-muted mb-0">
                Manage and update the Terms & Conditions page.
            </p>
        </div>

        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">

                <li class="breadcrumb-item">
                    {{ trans('main.dashboard') }}
                </li>

                <li class="breadcrumb-item active">
                    {{ trans('main.terms') }}
                </li>

            </ol>
        </div>

    </div>

    

    

    <form action="{{ route('admin.terms.update', $term->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @method('PUT')
        @csrf

        {{-- TERMS CONTENT CARD --}}
        <div class="card terms-card">

            <div class="card-header terms-card-header">

                <div class="terms-heading">

                    <div class="terms-icon">
                        <i class="fe fe-file-text"></i>
                    </div>

                    <div>

                        <h5>Terms & Conditions</h5>

                        <small>
                            Edit the terms and conditions content.
                        </small>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <div class="form-group mb-0">

                    <label for="termsText" class="form-label">
                        {{ trans('main.text') }}
                    </label>

                    <textarea
                        id="termsText"
                        name="text"
                        class="form-control"
                        rows="15"
                    >{{ old('text', $term->text) }}</textarea>

                </div>

            </div>

        </div>

        {{-- SAVE FOOTER --}}
        <div class="terms-save-footer">

            

             @allowed('admin.terms.update') <button type="submit" id="plus" class="btn btn-sm btn-primary">{{trans('main.save')}}</button> @endallowed

        </div>

    </form>

</div>

@endsection




@push('scripts')

<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>

<script>

    $(document).ready(function () {

        CKEDITOR.replace('termsText', {
            height: 400
        });

    });

</script>

@endpush