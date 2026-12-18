<!doctype html>
<html lang="{{ app()->getLocale() == 'ar' ? 'ar' : 'en' }}"
      dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="description" content="Vibe Vamp Admin Dashboard">
    <meta name="author" content="Vibe Vamp">

    <title>Vibe Vamp | Admin Dashboard</title>

    <link rel="shortcut icon"
          href="{{ asset('admin/assets/images/brand/favicon.ico') }}"
          type="image/x-icon">

    {{-- Bootstrap --}}
    <link id="style"
          href="{{ asset('admin/assets/plugins/bootstrap/css/bootstrap.min.css') }}"
          rel="stylesheet">

    {{-- Existing Theme Assets --}}
    <link href="{{ asset('admin/assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/css/skin-modes.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/css/animated.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/plugins/icons/icons.css') }}" rel="stylesheet">

    {{-- Select2 --}}
    <link href="{{ asset('admin/assets/plugins/select2/select2.min.css') }}" rel="stylesheet">

    {{-- DataTables --}}
    <link href="{{ asset('admin/assets/plugins/datatable/css/dataTables.bootstrap5.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/plugins/datatable/css/buttons.bootstrap5.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/plugins/datatable/responsive.bootstrap5.min.css') }}" rel="stylesheet">

    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>

    {{-- Apply saved theme before page rendering --}}
    <script>
        (function () {
            try {
                const savedTheme = localStorage.getItem('vibe-vamp-theme') || 'light';
                document.documentElement.setAttribute('data-theme', savedTheme);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    @livewireStyles

    <style>
        :root {
            --vv-primary: #7257e8;
            --vv-primary-hover: #6045d0;
            --vv-sidebar-width: 260px;
            --vv-header-height: 76px;

            --vv-bg: #f5f6fa;
            --vv-card: #ffffff;
            --vv-sidebar: #ffffff;
            --vv-header: #ffffff;

            --vv-text: #20243a;
            --vv-muted: #8990a4;
            --vv-border: #eceef3;

            --vv-hover: #f3f1ff;
            --vv-active: #eeeaff;

            --vv-shadow: 0 4px 20px rgba(24, 32, 56, .05);
        }

        html[data-theme="dark"] {
            --vv-bg: #111522;
            --vv-card: #1b2131;
            --vv-sidebar: #191f2e;
            --vv-header: #191f2e;

            --vv-text: #edf0fa;
            --vv-muted: #9aa4ba;
            --vv-border: #2b3347;

            --vv-hover: #252d42;
            --vv-active: #302a50;

            --vv-shadow: 0 4px 20px rgba(0, 0, 0, .16);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--vv-bg) !important;
            color: var(--vv-text);
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
            transition: background .25s ease, color .25s ease;
        }

        body,
        .page,
        .page-main,
        .app-content,
        .main-content {
            background-color: var(--vv-bg) !important;
            color: var(--vv-text);
        }

        a {
            text-decoration: none;
        }

        /* =========================
           HEADER
        ========================= */

        .vv-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--vv-header-height);
            z-index: 1040;
            background: var(--vv-header);
            border-bottom: 1px solid var(--vv-border);
            box-shadow: var(--vv-shadow);
            display: flex;
            align-items: center;
            padding: 0 28px;
            transition: background .25s ease;
        }

        .vv-header-start,
        .vv-header-end {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .vv-header-start {
            flex: 1;
            min-width: 0;
        }

        .vv-header-end {
            justify-content: flex-end;
        }

        .vv-brand {
            width: var(--vv-sidebar-width);
            display: flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
            color: var(--vv-text);
            font-size: 21px;
            font-weight: 800;
        }

        .vv-brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #7257e8, #a18af8);
            color: #fff;
            font-size: 19px;
        }

        .vv-brand-name {
            letter-spacing: -.5px;
        }

        .vv-icon-btn {
            width: 42px;
            height: 42px;
            border: 1px solid var(--vv-border);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--vv-card);
            color: var(--vv-text);
            font-size: 17px;
            cursor: pointer;
            transition: .2s;
        }

        .vv-icon-btn:hover {
            color: var(--vv-primary);
            background: var(--vv-hover);
            border-color: var(--vv-primary);
        }

        .vv-header-search {
            width: min(330px, 100%);
            position: relative;
        }

        .vv-header-search input {
            width: 100%;
            height: 42px;
            padding: 0 42px 0 15px;
            border: 1px solid var(--vv-border);
            border-radius: 12px;
            background: var(--vv-bg);
            color: var(--vv-text);
            outline: none;
        }

        .vv-header-search input:focus {
            border-color: var(--vv-primary);
        }

        .vv-header-search i {
            position: absolute;
            right: 15px;
            top: 13px;
            color: var(--vv-muted);
        }

        html[dir="rtl"] .vv-header-search input {
            padding: 0 15px 0 42px;
        }

        html[dir="rtl"] .vv-header-search i {
            right: auto;
            left: 15px;
        }

        .vv-language {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 13px;
            border: 1px solid var(--vv-border);
            border-radius: 12px;
            color: var(--vv-text);
            background: var(--vv-card);
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .vv-language:hover {
            color: var(--vv-primary);
            background: var(--vv-hover);
        }

        .vv-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 10px;
            border: 1px solid var(--vv-border);
            border-radius: 13px;
            background: var(--vv-card);
            color: var(--vv-text);
        }

        .vv-profile-avatar {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--vv-active);
            color: var(--vv-primary);
            font-size: 16px;
        }

        .vv-profile-info {
            text-align: start;
        }

        .vv-profile-info strong {
            display: block;
            font-size: 13px;
            color: var(--vv-text);
        }

        .vv-profile-info small {
            color: var(--vv-muted);
            font-size: 11px;
        }

        .vv-dropdown {
            background: var(--vv-card);
            border: 1px solid var(--vv-border);
            border-radius: 13px;
            box-shadow: var(--vv-shadow);
            padding: 8px;
            min-width: 190px;
        }

        .vv-dropdown .dropdown-item {
            padding: 10px 12px;
            border-radius: 8px;
            color: var(--vv-text);
            font-size: 13px;
        }

        .vv-dropdown .dropdown-item:hover {
            background: var(--vv-hover);
            color: var(--vv-primary);
        }

        /* =========================
           SIDEBAR
        ========================= */

        .vv-sidebar {
            position: fixed;
            top: var(--vv-header-height);
            bottom: 0;
            left: 0;
            width: var(--vv-sidebar-width);
            background: var(--vv-sidebar);
            border-right: 1px solid var(--vv-border);
            z-index: 1035;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 24px 15px;
            transition: transform .25s ease, background .25s ease;
        }

        html[dir="rtl"] .vv-sidebar {
            left: auto;
            right: 0;
            border-right: 0;
            border-left: 1px solid var(--vv-border);
        }

        .vv-sidebar-section {
            margin-bottom: 25px;
        }

        .vv-sidebar-title {
            padding: 0 13px;
            margin-bottom: 12px;
            color: var(--vv-muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .vv-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .vv-menu li {
            margin-bottom: 5px;
        }

        .vv-menu-link {
            min-height: 46px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 11px 13px;
            border-radius: 11px;
            color: var(--vv-muted);
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .vv-menu-link > i:first-child {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .vv-menu-link:hover {
            background: var(--vv-hover);
            color: var(--vv-primary);
        }

        .vv-menu-link.active {
            background: var(--vv-active);
            color: var(--vv-primary);
        }

        .vv-menu-link .vv-arrow {
            margin-inline-start: auto;
            font-size: 11px;
            transition: transform .2s;
        }

        .vv-menu .has-submenu[aria-expanded="true"] .vv-arrow {
            transform: rotate(90deg);
        }

        html[dir="rtl"] .vv-menu .has-submenu[aria-expanded="true"] .vv-arrow {
            transform: rotate(-90deg);
        }

        .vv-submenu {
            list-style: none;
            padding: 5px 0 5px 34px;
            margin: 3px 0 8px;
        }

        html[dir="rtl"] .vv-submenu {
            padding: 5px 34px 5px 0;
        }

        .vv-submenu a {
            display: block;
            padding: 9px 12px;
            border-radius: 8px;
            color: var(--vv-muted);
            font-size: 12px;
            transition: .2s;
        }

        .vv-submenu a:hover,
        .vv-submenu a.active {
            color: var(--vv-primary);
            background: var(--vv-hover);
        }

        .vv-sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 1030;
            background: rgba(10, 15, 30, .5);
        }

        /* =========================
           MAIN CONTENT
        ========================= */

        .vv-main {
            min-height: 100vh;
            margin-left: var(--vv-sidebar-width);
            padding-top: var(--vv-header-height);
            display: flex;
            flex-direction: column;
            transition: margin .25s ease;
        }

        html[dir="rtl"] .vv-main {
            margin-left: 0;
            margin-right: var(--vv-sidebar-width);
        }

        .vv-content {
            flex: 1;
            width: 100%;
            padding: 28px;
        }

        .vv-footer {
            padding: 20px 28px;
            border-top: 1px solid var(--vv-border);
            background: var(--vv-card);
            color: var(--vv-muted);
            text-align: center;
            font-size: 12px;
        }

        .vv-footer a {
            color: var(--vv-primary);
            font-weight: 700;
        }

        /* =========================
           GENERAL THEME OVERRIDES
        ========================= */

        html[data-theme="dark"] .card,
        html[data-theme="dark"] .modal-content,
        html[data-theme="dark"] .dropdown-menu,
        html[data-theme="dark"] .table,
        html[data-theme="dark"] .form-control,
        html[data-theme="dark"] .form-select,
        html[data-theme="dark"] .input-group-text {
            background-color: var(--vv-card);
            color: var(--vv-text);
            border-color: var(--vv-border);
        }

        html[data-theme="dark"] .card-header,
        html[data-theme="dark"] .card-footer {
            background-color: var(--vv-card);
            border-color: var(--vv-border);
        }

        html[data-theme="dark"] .table {
            --bs-table-bg: var(--vv-card);
            --bs-table-color: var(--vv-text);
            --bs-table-border-color: var(--vv-border);
        }

        html[data-theme="dark"] .text-dark,
        html[data-theme="dark"] .text-default,
        html[data-theme="dark"] .form-label {
            color: var(--vv-text) !important;
        }

        html[data-theme="dark"] .text-muted {
            color: var(--vv-muted) !important;
        }

        html[data-theme="dark"] .form-control::placeholder {
            color: var(--vv-muted);
        }

        html[data-theme="dark"] .breadcrumb-item,
        html[data-theme="dark"] .breadcrumb-item a {
            color: var(--vv-muted);
        }

        html[data-theme="dark"] .select2-container--default .select2-selection--single,
        html[data-theme="dark"] .select2-container--default .select2-selection--multiple,
        html[data-theme="dark"] .select2-dropdown {
            background-color: var(--vv-card);
            color: var(--vv-text);
            border-color: var(--vv-border);
        }

        html[data-theme="dark"] .select2-container--default .select2-results__option {
            background-color: var(--vv-card);
            color: var(--vv-text);
        }

        html[data-theme="dark"] .select2-container--default .select2-results__option--highlighted {
            background-color: var(--vv-primary);
            color: #fff;
        }

        html[data-theme="dark"] .dataTables_wrapper,
        html[data-theme="dark"] .dataTables_info,
        html[data-theme="dark"] .dataTables_length,
        html[data-theme="dark"] .dataTables_filter,
        html[data-theme="dark"] .dataTables_paginate {
            color: var(--vv-text) !important;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 991px) {
            .vv-sidebar {
                transform: translateX(-105%);
            }

            html[dir="rtl"] .vv-sidebar {
                transform: translateX(105%);
            }

            body.vv-sidebar-open .vv-sidebar {
                transform: translateX(0);
            }

            body.vv-sidebar-open .vv-sidebar-overlay {
                display: block;
            }

            .vv-main,
            html[dir="rtl"] .vv-main {
                margin-left: 0;
                margin-right: 0;
            }

            .vv-brand {
                width: auto;
            }

            .vv-header {
                padding: 0 15px;
            }

            .vv-content {
                padding: 20px 15px;
            }
        }

        @media (max-width: 576px) {
            :root {
                --vv-header-height: 66px;
            }

            .vv-header {
                gap: 8px;
            }

            .vv-header-start,
            .vv-header-end {
                gap: 8px;
            }

            .vv-brand {
                font-size: 17px;
            }

            .vv-brand-mark {
                width: 35px;
                height: 35px;
            }

            .vv-profile {
                padding: 3px;
                border: 0;
            }

            .vv-profile-info {
                display: none;
            }

            .vv-icon-btn {
                width: 38px;
                height: 38px;
            }

            .vv-language {
                padding: 9px;
                font-size: 11px;
            }

            .vv-header-search {
                display: none;
            }

            .vv-footer {
                padding: 16px 10px;
                line-height: 1.8;
            }
        }

        /* RTL */
        html[dir="rtl"] body {
            text-align: right;
        }

        html[dir="rtl"] .vv-menu-link .vv-arrow {
            margin-left: 0;
        }

        /* Scrollbar */
        .vv-sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .vv-sidebar::-webkit-scrollbar-thumb {
            background: var(--vv-border);
            border-radius: 10px;
        }

/* =========================================
   FULL WIDTH DASHBOARD FIX
========================================= */

/* Main layout */
.vv-main {
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    padding: 0 !important;
    min-height: 100vh;
    box-sizing: border-box;
}

/* Main content area */
.vv-content {
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    box-sizing: border-box;
}

/* Dashboard page wrappers */
.app-content,
.main-content,
.main-container,
.side-app,
.page,
.page-main {
    max-width: none !important;
    box-sizing: border-box;
}

/* Remove old template width restrictions */
.app-content.main-content,
.app-content.main-content.mt-0 {
    width: 100% !important;
}

/* Bootstrap containers */
.vv-content .container,
.vv-content .container-fluid,
.vv-content .main-container {
    width: 100% !important;
    max-width: 100% !important;
}

/* Keep reasonable inner spacing */
.vv-content {
    padding: 24px !important;
}

/* Responsive */
@media (max-width: 768px) {
    .vv-content {
        padding: 14px !important;
    }
}

    </style>
</head>

<body class="app">

    {{-- HEADER --}}
    <header class="vv-header">

        <div class="vv-header-start">

            <a href="{{ route('admin.dashboard') }}" class="vv-brand">
                <span class="vv-brand-mark">
                    <i class="fa fa-bolt"></i>
                </span>
                <span class="vv-brand-name">Vibe Vamp</span>
            </a>

            <button type="button"
                    class="vv-icon-btn"
                    id="vvSidebarToggle"
                    aria-label="Toggle sidebar">
                <i class="fa fa-bars"></i>
            </button>

            <div class="vv-header-search d-none d-lg-block">
                <input type="search" placeholder="Search...">
                <i class="fa fa-search"></i>
            </div>

        </div>

        <div class="vv-header-end">

            {{-- THEME TOGGLE --}}
            <button type="button"
                    class="vv-icon-btn"
                    id="vvThemeToggle"
                    title="Toggle Light / Dark Mode"
                    aria-label="Toggle theme">
                <i class="fa fa-moon-o" id="vvThemeIcon"></i>
            </button>

            {{-- LANGUAGE --}}
            @if (app()->isLocale('en'))
                <a href="{{ route('admin.switch_language', 'ar') }}"
                   class="vv-language">
                    <i class="fa fa-language"></i>
                    العربية
                </a>
            @else
                <a href="{{ route('admin.switch_language', 'en') }}"
                   class="vv-language">
                    <i class="fa fa-language"></i>
                    English
                </a>
            @endif

            {{-- ADMIN PROFILE --}}
            <div class="dropdown">

                <a href="#"
                   class="vv-profile"
                   data-bs-toggle="dropdown"
                   aria-expanded="false">

                    <span class="vv-profile-avatar">
                        <i class="fa fa-user"></i>
                    </span>

                    <span class="vv-profile-info">
                        <strong>Admin</strong>
                        <small>Administrator</small>
                    </span>

                    <i class="fa fa-angle-down"></i>
                </a>

                <div class="dropdown-menu dropdown-menu-end vv-dropdown">

                    <a href="{{ route('admin.dashboard') }}"
                       class="dropdown-item">
                        <i class="fa fa-dashboard me-2"></i>
                        Dashboard
                    </a>

                    <div class="dropdown-divider"></div>

                    <form action="{{ route('admin.logout_admin') }}"
                          method="POST">
                        @csrf

                        <button type="submit"
                                class="dropdown-item text-danger w-100 border-0 bg-transparent text-start">
                            <i class="fa fa-sign-out me-2"></i>
                            {{ trans('main.log_out') }}
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </header>

    {{-- SIDEBAR OVERLAY --}}
    <div class="vv-sidebar-overlay" id="vvSidebarOverlay"></div>

    {{-- SIDEBAR --}}
    <aside class="vv-sidebar" id="vvSidebar">

        <div class="vv-sidebar-section">

            <div class="vv-sidebar-title">
                {{ app()->isLocale('ar') ? 'القائمة الرئيسية' : 'Main Menu' }}
            </div>

            <ul class="vv-menu">

                {{-- DASHBOARD --}}
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                       class="vv-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                        <i class="fa fa-dashboard"></i>
                        <span>{{ trans('main.dashboard') }}</span>
                    </a>
                </li>

            </ul>
        </div>

        {{-- SETUP --}}
        <div class="vv-sidebar-section">

            <div class="vv-sidebar-title">
                {{ trans('main.setup') }}
            </div>

            <ul class="vv-menu">

                <li>
                    <a href="#vvSetupMenu"
                       class="vv-menu-link has-submenu"
                       data-bs-toggle="collapse"
                       aria-expanded="{{ request()->routeIs('admin.setting', 'admin.about.*', 'admin.terms.*', 'admin.notifications.*', 'admin.slider.*', 'admin.governorate.*', 'admin.city.*') ? 'true' : 'false' }}">

                        <i class="fa fa-cog"></i>
                        <span>{{ trans('main.setup') }}</span>
                        <i class="fa fa-angle-right vv-arrow"></i>
                    </a>

                    <ul class="collapse vv-submenu {{ request()->routeIs('admin.setting', 'admin.about.*', 'admin.terms.*', 'admin.notifications.*', 'admin.slider.*', 'admin.governorate.*', 'admin.city.*') ? 'show' : '' }}"
                        id="vvSetupMenu">

                        <li>
                            <a href="{{ route('admin.setting') }}"
                               class="{{ request()->routeIs('admin.setting') ? 'active' : '' }}">
                                {{ trans('main.settings') }}
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.about.index') }}"
                               class="{{ request()->routeIs('admin.about.*') ? 'active' : '' }}">
                                {{ trans('main.about_us') }}
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.terms.index') }}"
                               class="{{ request()->routeIs('admin.terms.*') ? 'active' : '' }}">
                                {{ trans('main.terms') }}
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.notifications.index') }}"
                               class="{{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                                {{ trans('main.notifications') }}
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.slider.index') }}"
                               class="{{ request()->routeIs('admin.slider.*') ? 'active' : '' }}">
                                {{ trans('main.slider') }}
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.governorate.index') }}"
                               class="{{ request()->routeIs('admin.governorate.*') ? 'active' : '' }}">
                                {{ trans('main.governorates') }}
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.city.index') }}"
                               class="{{ request()->routeIs('admin.city.*') ? 'active' : '' }}">
                                {{ trans('main.cities') }}
                            </a>
                        </li>

                    </ul>
                </li>

            </ul>
        </div>

        {{-- SUPPLIERS --}}
        <div class="vv-sidebar-section">

            <div class="vv-sidebar-title">
                {{ trans('main.suppliers') }}
            </div>

            <ul class="vv-menu">

                <li>
                    <a href="{{ route('admin.supplier.index') }}"
                       class="vv-menu-link {{ request()->routeIs('admin.supplier.*') ? 'active' : '' }}">

                        <i class="fa fa-industry"></i>
                        <span>{{ trans('main.suppliers_data') }}</span>
                    </a>
                </li>

            </ul>
        </div>

        {{-- USERS --}}
        <div class="vv-sidebar-section">

            <div class="vv-sidebar-title">
                {{ trans('main.users') }}
            </div>

            <ul class="vv-menu">

                <li>
                    <a href="{{ route('admin.user.index') }}"
                       class="vv-menu-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">

                        <i class="fa fa-users"></i>
                        <span>{{ trans('main.users') }}</span>
                    </a>
                </li>

            </ul>
        </div>

        {{-- PRODUCTS --}}
        <div class="vv-sidebar-section">

            <div class="vv-sidebar-title">
                {{ trans('main.products_setup') }}
            </div>

            <ul class="vv-menu">

                <li>
                    <a href="#vvProductsMenu"
                       class="vv-menu-link has-submenu"
                       data-bs-toggle="collapse"
                       aria-expanded="{{ request()->routeIs('admin.category.*', 'admin.color.*', 'admin.product.*', 'admin.coupon.*') ? 'true' : 'false' }}">

                        <i class="fa fa-shopping-bag"></i>
                        <span>{{ trans('main.products_setup') }}</span>
                        <i class="fa fa-angle-right vv-arrow"></i>
                    </a>

                    <ul class="collapse vv-submenu {{ request()->routeIs('admin.category.*', 'admin.color.*', 'admin.product.*', 'admin.coupon.*') ? 'show' : '' }}"
                        id="vvProductsMenu">

                        <li>
                            <a href="{{ route('admin.category.index') }}"
                               class="{{ request()->routeIs('admin.category.*') ? 'active' : '' }}">
                                {{ trans('main.categories') }}
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.color.index') }}"
                               class="{{ request()->routeIs('admin.color.*') ? 'active' : '' }}">
                                {{ trans('main.colors') }}
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.product.index') }}"
                               class="{{ request()->routeIs('admin.product.*') ? 'active' : '' }}">
                                {{ trans('main.products') }}
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.coupon.index') }}"
                               class="{{ request()->routeIs('admin.coupon.*') ? 'active' : '' }}">
                                {{ trans('main.coupon') }}
                            </a>
                        </li>

                    </ul>
                </li>

            </ul>
        </div>

        {{-- ORDERS --}}
        <div class="vv-sidebar-section">

            <div class="vv-sidebar-title">
                {{ trans('main.orders') }}
            </div>

            <ul class="vv-menu">

                <li>
                    <a href="{{ route('admin.order.index') }}"
                       class="vv-menu-link {{ request()->routeIs('admin.order.*') ? 'active' : '' }}">

                        <i class="fa fa-shopping-cart"></i>
                        <span>{{ trans('main.orders') }}</span>
                    </a>
                </li>

            </ul>
        </div>

    </aside>

    {{-- MAIN --}}
    <main class="vv-main">

        <div class="vv-content">
            @yield('content')
        </div>

        <footer class="vv-footer">
            Copyright © {{ date('Y') }}
            <a href="{{ route('admin.dashboard') }}">Vibe Vamp</a>.
            All rights reserved.
        </footer>

    </main>

    {{-- BACK TO TOP --}}
    <a href="#"
       id="back-to-top"
       class="btn btn-primary"
       style="position:fixed;bottom:20px;right:20px;z-index:1020;">
        <i class="fa fa-angle-up"></i>
    </a>

    {{-- =========================
         JAVASCRIPT
    ========================= --}}

    <script src="{{ asset('admin/assets/plugins/jquery/jquery.min.js') }}"></script>

    {{-- Bootstrap --}}
    <script src="{{ asset('admin/assets/plugins/bootstrap/js/popper.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>

    {{-- Existing plugins --}}
    <script src="{{ asset('admin/assets/plugins/p-scroll/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/p-scroll/pscroll.js') }}"></script>

    <script src="{{ asset('admin/assets/js/sticky.js') }}"></script>
    <script src="{{ asset('admin/assets/js/apexcharts.js') }}"></script>

    {{-- Select2 --}}
    <script src="{{ asset('admin/assets/plugins/select2/select2.full.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/formelementadvnced.js') }}"></script>

    {{-- DataTables --}}
    <script src="{{ asset('admin/assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/js/dataTables.bootstrap5.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/responsive.bootstrap5.min.js') }}"></script>

    {{-- DataTables Buttons --}}
    <script src="{{ asset('admin/assets/plugins/datatable/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/js/buttons.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/js/jszip.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/pdfmake/vfs_fonts.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/js/buttons.colVis.min.js') }}"></script>

    <script src="{{ asset('admin/assets/js/table-data.js') }}"></script>

    {{-- Other plugins --}}
    <script src="{{ asset('admin/assets/plugins/circle-progress/circle-progress.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/treeview/treeview.js') }}"></script>

    {{-- Existing Theme Scripts --}}
    <script src="{{ asset('admin/assets/js/index1.js') }}"></script>
    <script src="{{ asset('admin/assets/js/index.js') }}"></script>
    <script src="{{ asset('admin/assets/js/reply.js') }}"></script>
    <script src="{{ asset('admin/assets/js/themeColors.js') }}"></script>
    <script src="{{ asset('admin/assets/js/custom.js') }}"></script>

    {{-- Theme and Sidebar Controls --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /* =========================
               THEME TOGGLE
            ========================= */

            const themeButton = document.getElementById('vvThemeToggle');
            const themeIcon = document.getElementById('vvThemeIcon');

            function applyTheme(theme) {

                document.documentElement.setAttribute('data-theme', theme);

                if (themeIcon) {
                    themeIcon.className = theme === 'dark'
                        ? 'fa fa-sun-o'
                        : 'fa fa-moon-o';
                }

                try {
                    localStorage.setItem('vibe-vamp-theme', theme);
                } catch (e) {}
            }

            let currentTheme = 'light';

            try {
                currentTheme = localStorage.getItem('vibe-vamp-theme') || 'light';
            } catch (e) {}

            applyTheme(currentTheme);

            if (themeButton) {
                themeButton.addEventListener('click', function () {

                    const current = document.documentElement.getAttribute('data-theme');
                    const nextTheme = current === 'dark' ? 'light' : 'dark';

                    applyTheme(nextTheme);
                });
            }

            /* =========================
               SIDEBAR TOGGLE
            ========================= */

            const sidebarToggle = document.getElementById('vvSidebarToggle');
            const sidebarOverlay = document.getElementById('vvSidebarOverlay');

            function closeSidebar() {
                document.body.classList.remove('vv-sidebar-open');
            }

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function () {
                    document.body.classList.toggle('vv-sidebar-open');
                });
            }

            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', closeSidebar);
            }

            document.querySelectorAll('.vv-submenu a').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth <= 991) {
                        closeSidebar();
                    }
                });
            });

            /* =========================
               BACK TO TOP
            ========================= */

            const backToTop = document.getElementById('back-to-top');

            if (backToTop) {
                backToTop.addEventListener('click', function (e) {
                    e.preventDefault();
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

        });
    </script>

    @livewireScripts

    @stack('scripts')

</body>
</html>
