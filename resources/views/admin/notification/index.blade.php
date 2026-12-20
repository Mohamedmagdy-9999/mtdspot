@extends('admin.layout')

@section('content')

<div class="notifications-page">

    {{-- PAGE HEADER --}}
    <div class="page-header">

        <div>
            <h1 class="page-title">
                {{ trans('main.notifications') }}
            </h1>

            <p class="text-muted mb-0">
                Manage and create notifications.
            </p>
        </div>

        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">

                <li class="breadcrumb-item">
                    {{ trans('main.dashboard') }}
                </li>

                <li class="breadcrumb-item active">
                    {{ trans('main.notifications') }}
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


    {{-- ADD NOTIFICATION CARD --}}
    <div class="card notification-card">

        <div class="card-header notification-header">

            <div class="notification-heading">

                <div class="notification-icon">
                    <i class="fe fe-bell"></i>
                </div>

                <div>
                    <h5>Add Notification</h5>

                    <small>
                        Create a new notification.
                    </small>
                </div>

            </div>

        </div>

        <div class="card-body">

            <form action="{{ route('admin.notifications.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="row">

                    {{-- NAME --}}
                    <div class="col-md-6 mb-3">

                        <label for="name" class="form-label">
                            {{ trans('main.name') }}
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control notification-input
                                   @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="{{ trans('main.name') }}"
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- DESCRIPTION --}}
                    <div class="col-md-6 mb-3">

                        <label for="desc" class="form-label">
                            {{ trans('main.desc') }}
                        </label>

                        <input
                            type="text"
                            id="desc"
                            name="desc"
                            class="form-control notification-input
                                   @error('desc') is-invalid @enderror"
                            value="{{ old('desc') }}"
                            placeholder="{{ trans('main.desc') }}"
                        >

                        @error('desc')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>


                {{-- SAVE BUTTON --}}
                 <button type="submit" id="plus" class="btn btn-sm btn-primary">{{trans('main.save')}}</button>

                </div>

            </form>

        </div>

    </div>


    {{-- NOTIFICATIONS TABLE --}}
    <div class="card notification-card">

        <div class="card-header notification-header">

            <div class="notification-heading">

                <div class="notification-icon">
                    <i class="fe fe-list"></i>
                </div>

                <div>

                    <h5>Notifications List</h5>

                    <small>
                        Manage all notifications.
                    </small>

                </div>

            </div>

        </div>

        <div class="card-body">

            <div class="table-responsive export-table">

                <table id="file-datatable"
                       class="table notification-table w-100">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>
                                {{ trans('main.name') }}
                            </th>

                            <th>
                                {{ trans('main.desc') }}
                            </th>

                            <th class="text-center">
                                {{ trans('main.action') }}
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($items as $key => $item)

                            <tr>

                                <td>
                                    {{ $key + 1 }}
                                </td>

                                <td class="notification-name">
                                    {{ $item->name }}
                                </td>

                                <td>
                                    {{ $item->desc }}
                                </td>

                                <td class="text-center">

                                    <form
                                        action="{{ route('admin.notifications.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this notification?')"
                                    >

                                        @method('DELETE')
                                        @csrf

                                        <button
                                            type="submit"
                                            class="notification-delete-btn"
                                            title="{{ trans('main.delete') }}"
                                        >

                                            <i class="fe fe-trash-2"></i>

                                            {{ trans('main.delete') }}

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection


@push('styles')

<style>

    /* PAGE CONTAINER */

    .notifications-page {
        width: 90%;
        margin: 0 auto;
        padding-bottom: 30px;
    }

    .notifications-page .page-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
    }


    /* CARDS */

    .notifications-page .notification-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 25px;

        box-shadow: 0 3px 18px rgba(0, 0, 0, 0.06);
    }

    .notifications-page .notification-header {
        background: #ffffff;
        padding: 20px;
        border-bottom: 1px solid #eeeeee;
    }

    .notifications-page .card-body {
        padding: 25px;
    }


    /* CARD HEADER */

    .notifications-page .notification-heading {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .notifications-page .notification-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;

        background: #eaf0ff;
        color: #4263eb;

        border-radius: 12px;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 23px;
    }

    .notifications-page .notification-heading h5 {
        font-size: 18px;
        font-weight: 600;
        color: #252b36;
        margin: 0 0 4px;
    }

    .notifications-page .notification-heading small {
        color: #888888;
        font-size: 13px;
    }


    /* FORM LABELS */

    .notifications-page .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 9px;
    }


    /* FORM INPUTS */

    .notifications-page .notification-input {
        height: 46px;

        border: 1px solid #dce2ea;
        border-radius: 9px;

        padding: 10px 15px;

        background: #ffffff;
        font-size: 14px;

        transition: all 0.2s ease;
    }

    .notifications-page .notification-input:focus {
        border-color: #4263eb;
        box-shadow: 0 0 0 3px rgba(66, 99, 235, 0.12);
    }

    .notifications-page .notification-input.is-invalid {
        border-color: #dc3545;
    }


    /* FORM FOOTER */

    .notifications-page .notification-form-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;

        border-top: 1px solid #eeeeee;

        padding-top: 20px;
        margin-top: 10px;
    }


    /* SAVE BUTTON */

    .notifications-page .notification-save-btn {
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

    .notifications-page .notification-save-btn i {
        font-size: 17px;
    }

    .notifications-page .notification-save-btn:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #ffffff;

        transform: translateY(-2px);

        box-shadow: 0 5px 12px rgba(37, 99, 235, 0.30);
    }

    .notifications-page .notification-save-btn:active {
        transform: translateY(0);
    }


    /* TABLE */

    .notifications-page .notification-table {
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 0;
    }

    .notifications-page .notification-table thead th {
        background: #f1f5f9;
        color: #334155;

        font-size: 14px;
        font-weight: 600;

        padding: 15px;
        border-bottom: 1px solid #e2e8f0;
    }

    .notifications-page .notification-table tbody td {
        padding: 15px;
        vertical-align: middle;

        border-bottom: 1px solid #eeeeee;

        font-size: 14px;
        color: #475569;
    }

    .notifications-page .notification-table tbody tr {
        transition: background 0.2s ease;
    }

    .notifications-page .notification-table tbody tr:hover {
        background: #f8fafc;
    }

    .notifications-page .notification-name {
        font-weight: 600;
        color: #334155 !important;
    }


    /* DELETE BUTTON */

    .notifications-page .notification-delete-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;

        padding: 8px 14px;

        background: #fff1f2;
        color: #dc2626;

        border: 1px solid #fecdd3;
        border-radius: 8px;

        font-size: 13px;
        font-weight: 600;

        cursor: pointer;

        transition: all 0.2s ease;
    }

    .notifications-page .notification-delete-btn:hover {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }

    .notifications-page .notification-delete-btn i {
        font-size: 15px;
    }


    /* RESPONSIVE */

    @media (max-width: 768px) {

        .notifications-page {
            width: 100%;
        }

        .notifications-page .card-body {
            padding: 15px;
        }

        .notifications-page .notification-save-btn {
            width: 100%;
        }

        .notifications-page .notification-header {
            padding: 15px;
        }

        .notifications-page .notification-table thead th,
        .notifications-page .notification-table tbody td {
            padding: 10px;
        }

    }

</style>

@endpush