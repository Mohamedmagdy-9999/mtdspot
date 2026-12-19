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

                            <label for="text" class="form-label">
                                {{ trans('main.text') }}
                            </label>

                            <textarea
                                id="text"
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

                        <div id="fileName" class="file-name"></div>

                    </div>

                </div>

            </div>

        </div>

        {{-- SAVE FOOTER --}}
        <div class="save-footer">

            <div class="footer-info">

                <div class="footer-icon">
                    <i class="fe fe-settings"></i>
                </div>

                <div>

                    <h6>
                        {{ trans('main.about_us') }}
                    </h6>

                    <small>
                        Save your changes
                    </small>

                </div>

            </div>

            <button type="submit" class="about-save-btn">

                <i class="fe fe-save"></i>

                <span>
                    {{ trans('main.save') }}
                </span>

            </button>

        </div>

    </form>

</div>

@endsection


@push('styles')

<style>

    /* =========================
       PAGE CONTAINER
    ========================= */

    .about-page {
        width: 90%;
        margin: 0 auto;
        padding-bottom: 30px;
    }

    .about-page .page-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
    }


    /* =========================
       CARDS
    ========================= */

    .about-page .about-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 18px rgba(0, 0, 0, 0.06);
        margin-bottom: 25px;
    }

    .about-page .about-card-header {
        background: #ffffff;
        border-bottom: 1px solid #eeeeee;
        padding: 20px;
    }

    .about-page .card-body {
        padding: 22px;
    }


    /* =========================
       SECTION HEADER
    ========================= */

    .about-page .section-heading {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .about-page .section-icon {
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

    .about-page .section-heading h5 {
        font-size: 18px;
        font-weight: 600;
        margin: 0 0 4px;
        color: #252b36;
    }

    .about-page .section-heading small {
        color: #888888;
        font-size: 13px;
    }


    /* =========================
       IMAGE PREVIEW
    ========================= */

    .about-page .image-preview {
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

    .about-page .image-preview img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }


    /* =========================
       UPLOAD IMAGE
    ========================= */

    .about-page .upload-label {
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

    .about-page .upload-label:hover {
        background: #eef2ff;
        border-color: #4263eb;
    }

    .about-page .upload-label i {
        font-size: 30px;
        color: #4263eb;
        margin-bottom: 10px;
    }

    .about-page .upload-label strong {
        font-size: 15px;
        color: #333333;
    }

    .about-page .upload-label small {
        font-size: 12px;
        color: #888888;
        margin-top: 5px;
    }

    .about-page .file-name {
        font-size: 12px;
        color: #777777;
        text-align: center;
        margin-top: 10px;
        overflow-wrap: anywhere;
    }


    /* =========================
       SAVE FOOTER
    ========================= */

    .about-page .save-footer {
        background: #ffffff;

        border: 1px solid #e5e7eb;
        border-radius: 14px;

        padding: 18px 25px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.04);

        margin-top: 5px;
    }

    .about-page .footer-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .about-page .footer-icon {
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

    .about-page .footer-info h6 {
        font-size: 15px;
        font-weight: 600;
        color: #334155;
        margin: 0 0 3px;
    }

    .about-page .footer-info small {
        color: #94a3b8;
        font-size: 12px;
    }


    /* =========================
       SAVE BUTTON
    ========================= */

    .about-page .about-save-btn {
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

    .about-page .about-save-btn i {
        font-size: 17px;
    }

    .about-page .about-save-btn:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;

        color: #ffffff;

        transform: translateY(-2px);

        box-shadow: 0 5px 12px rgba(37, 99, 235, 0.30);
    }

    .about-page .about-save-btn:active {
        transform: translateY(0);
        box-shadow: none;
    }

    .about-page .about-save-btn:focus-visible {
        outline: 3px solid #93c5fd;
        outline-offset: 3px;
    }


    /* =========================
       CKEDITOR
    ========================= */

    .about-page .cke {
        border-radius: 8px !important;
        overflow: hidden;
    }


    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 768px) {

        .about-page {
            width: 100%;
        }

        .about-page .save-footer {
            flex-direction: column;
            align-items: stretch;
            gap: 15px;
            padding: 15px;
        }

        .about-page .about-save-btn {
            width: 100%;
        }

        .about-page .image-preview {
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

                    $('#previewImage').attr(
                        'src',
                        e.target.result
                    );

                };

                reader.readAsDataURL(file);

                $('#fileName').text(file.name);

            }

        });

    });

</script>

@endpush