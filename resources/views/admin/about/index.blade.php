@extends('admin.layout')

@section('content')

<div class="about-page">

    {{-- PAGE HEADER --}}
    <div class="page-header">

        <div>
            <h1 class="page-title">
                {{ trans('main.about_us') }}
            </h1>

            <p class="text-muted mb-0">
                Manage and update the About Us page.
            </p>
        </div>

        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    {{ trans('main.dashboard') }}
                </li>

                <li class="breadcrumb-item active">
                    {{ trans('main.about_us') }}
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

    <form action="{{ route('admin.about.update', $about->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @method('PUT')
        @csrf

        <div class="row">

            {{-- CONTENT SECTION --}}
            <div class="col-lg-8 col-md-12">

                <div class="card about-card">

                    <div class="card-header about-card-header">

                        <div class="section-heading">

                            <div class="section-icon">
                                <i class="fe fe-edit-3"></i>
                            </div>

                            <div>
                                <h5>Page Content</h5>

                                <small>
                                    Edit the About Us description
                                </small>
                            </div>

                        </div>

                    </div>

                    <div class="card-body">

                        <div class="form-group">

                            <label class="form-label">
                                {{ trans('main.text') }}
                            </label>

                            <textarea
                                name="text"
                                class="form-control ckeditor"
                                rows="15"
                            >{{ old('text', $about->text) }}</textarea>

                        </div>

                    </div>

                </div>

            </div>

            {{-- IMAGE SECTION --}}
            <div class="col-lg-4 col-md-12">

                <div class="card about-card">

                    <div class="card-header about-card-header">

                        <div class="section-heading">

                            <div class="section-icon">
                                <i class="fe fe-image"></i>
                            </div>

                            <div>
                                <h5>Page Image</h5>

                                <small>
                                    Update the page image
                                </small>
                            </div>

                        </div>

                    </div>

                    <div class="card-body">

                        {{-- IMAGE PREVIEW --}}
                        <div class="image-preview">

                            <img
                                id="previewImage"
                                src="{{ asset('about/' . $about->image) }}"
                                alt="About Us Image"
                            >

                        </div>

                        {{-- UPLOAD IMAGE --}}
                        <div class="upload-section">

                            <label for="image"
                                   class="upload-label">

                                <i class="fe fe-upload-cloud"></i>

                                <strong>
                                    Choose Image
                                </strong>

                                <small>
                                    Click to upload a new image
                                </small>

                            </label>

                            <input
                                type="file"
                                name="image"
                                id="image"
                                accept="image/*"
                                class="d-none"
                            >

                        </div>

                        <div id="fileName"
                             class="file-name">
                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- SAVE BUTTON --}}
        <div class="save-section">

            <button type="submit"
                    class="btn save-btn">

                <i class="fe fe-save me-2"></i>

                {{ trans('main.save') }}

            </button>

        </div>

    </form>

</div>

@endsection


@push('styles')

<style>

    /* PAGE CONTAINER */

    .about-page {
        width: 90%;
        margin: 0 auto;
        padding-bottom: 30px;
    }

    /* PAGE TITLE */

    .about-page .page-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    /* CARDS */

    .about-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 18px rgba(0, 0, 0, 0.06);
        margin-bottom: 25px;
    }

    .about-card-header {
        background: #fff;
        border-bottom: 1px solid #eee;
        padding: 20px;
    }

    .about-card .card-body {
        padding: 22px;
    }

    /* SECTION HEADER */

    .section-heading {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .section-icon {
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

    .section-heading h5 {
        font-size: 18px;
        font-weight: 600;
        margin: 0 0 4px;
    }

    .section-heading small {
        color: #888;
        font-size: 13px;
    }

    /* IMAGE PREVIEW */

    .image-preview {
        width: 100%;
        height: 230px;
        border-radius: 12px;
        background: #f5f6f8;
        border: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .image-preview img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    /* UPLOAD AREA */

    .upload-label {
        width: 100%;
        min-height: 130px;
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        padding: 20px;
        transition: all 0.3s ease;
    }

    .upload-label:hover {
        background: #eef2ff;
        border-color: #4263eb;
    }

    .upload-label i {
        font-size: 30px;
        color: #4263eb;
        margin-bottom: 10px;
    }

    .upload-label strong {
        font-size: 15px;
        color: #333;
    }

    .upload-label small {
        font-size: 12px;
        color: #888;
        margin-top: 5px;
    }

    .file-name {
        font-size: 12px;
        color: #777;
        text-align: center;
        margin-top: 10px;
        overflow-wrap: anywhere;
    }

    /* SAVE BUTTON */

    .save-section {
        display: flex;
        justify-content: flex-end;
        margin-top: 5px;
    }

    .save-btn {
        background: #4263eb;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 12px 35px;
        font-size: 15px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .save-btn:hover {
        background: #364fc7;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(66, 99, 235, 0.25);
    }

    /* CKEDITOR */

    .about-page .cke {
        border-radius: 8px !important;
        overflow: hidden;
    }

    /* MOBILE */

    @media (max-width: 768px) {

        .about-page {
            width: 100%;
        }

        .save-btn {
            width: 100%;
        }

        .image-preview {
            height: 200px;
        }

    }

</style>

@endpush


@push('scripts')

<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>

<script>

    $(document).ready(function () {

        // Initialize CKEditor

        CKEDITOR.replace('text', {
            height: 350
        });


        // Preview selected image

        $('#image').on('change', function () {

            let file = this.files[0];

            if (file) {

                let reader = new FileReader();

                reader.onload = function (e) {

                    $('#previewImage').attr('src', e.target.result);

                };

                reader.readAsDataURL(file);

                $('#fileName').text(file.name);

            }

        });

    });

</script>

@endpush