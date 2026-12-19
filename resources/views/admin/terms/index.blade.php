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

    {{-- SUCCESS MESSAGE --}}
    @if(session()->has('message'))

        <div class="alert alert-success alert-dismissible fade show">

            <i class="fe fe-check-circle me-2"></i>

            {{ session('message') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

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

            <div class="terms-footer-info">

                <div class="terms-footer-icon">
                    <i class="fe fe-settings"></i>
                </div>

                <div>

                    <h6>{{ trans('main.terms') }}</h6>

                    <small>
                        Save your changes
                    </small>

                </div>

            </div>

            <button type="submit" class="terms-save-btn">

                <i class="fe fe-save"></i>

                <span>{{ trans('main.save') }}</span>

            </button>

        </div>

    </form>

</div>

@endsection


@push('styles')

<style>

    /* PAGE CONTAINER */

    .terms-page {
        width: 90%;
        margin: 0 auto;
        padding-bottom: 30px;
    }

    .terms-page .page-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
    }


    /* CONTENT CARD */

    .terms-page .terms-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 18px rgba(0, 0, 0, 0.06);
        margin-bottom: 20px;
    }

    .terms-page .terms-card-header {
        background: #ffffff;
        border-bottom: 1px solid #eeeeee;
        padding: 20px;
    }

    .terms-page .card-body {
        padding: 22px;
    }


    /* CARD HEADER */

    .terms-page .terms-heading {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .terms-page .terms-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;

        border-radius: 12px;

        background: #eaf0ff;
        color: #4263eb;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 23px;
    }

    .terms-page .terms-heading h5 {
        font-size: 18px;
        font-weight: 600;
        margin: 0 0 4px;
        color: #252b36;
    }

    .terms-page .terms-heading small {
        color: #888888;
        font-size: 13px;
    }


    /* SAVE FOOTER */

    .terms-page .terms-save-footer {
        background: #ffffff;

        border: 1px solid #e5e7eb;
        border-radius: 14px;

        padding: 18px 25px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.04);
    }

    .terms-page .terms-footer-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .terms-page .terms-footer-icon {
        width: 42px;
        height: 42px;

        border-radius: 10px;

        background: #f1f5f9;
        color: #64748b;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 20px;
    }

    .terms-page .terms-footer-info h6 {
        font-size: 15px;
        font-weight: 600;
        color: #334155;
        margin: 0 0 3px;
    }

    .terms-page .terms-footer-info small {
        color: #94a3b8;
        font-size: 12px;
    }


    /* SAVE BUTTON */

    .terms-page .terms-save-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        gap: 9px;

        min-width: 145px;
        height: 44px;

        padding: 0 24px;

        background: #2563eb;
        color: #ffffff;

        border: 1px solid #2563eb;
        border-radius: 9px;

        font-size: 15px;
        font-weight: 600;

        cursor: pointer;

        box-shadow: 0 3px 8px rgba(37, 99, 235, 0.20);

        transition: all 0.25s ease;
    }

    .terms-page .terms-save-btn i {
        font-size: 17px;
    }

    .terms-page .terms-save-btn:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #ffffff;

        transform: translateY(-2px);

        box-shadow: 0 5px 12px rgba(37, 99, 235, 0.30);
    }

    .terms-page .terms-save-btn:active {
        transform: translateY(0);
        box-shadow: none;
    }

    .terms-page .terms-save-btn:focus-visible {
        outline: 3px solid #93c5fd;
        outline-offset: 3px;
    }


    /* CKEDITOR */

    .terms-page .cke {
        border-radius: 8px !important;
        overflow: hidden;
    }


    /* RESPONSIVE */

    @media (max-width: 768px) {

        .terms-page {
            width: 100%;
        }

        .terms-page .terms-save-footer {
            flex-direction: column;
            align-items: stretch;
            gap: 15px;
            padding: 15px;
        }

        .terms-page .terms-save-btn {
            width: 100%;
        }

        .terms-page .card-body {
            padding: 15px;
        }

    }

</style>

@endpush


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