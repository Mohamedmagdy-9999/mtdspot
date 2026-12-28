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

           @allowed('admin.about.update') <button type="submit" id="plus" class="btn btn-sm btn-primary">{{trans('main.save')}}</button> @endallowed

        </div>

    </form>

</div>

@endsection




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