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


