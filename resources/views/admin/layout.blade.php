@php
    $rtl = app()->isLocale('ar');
    $menu = [
        '' => [
            ['admin.dashboard', 'admin.dashboard', 'fa-dashboard', 'dashboard'],
            ['admin.report.index', 'admin.report.*', 'fa-bar-chart', 'reports'],
        ],
        'orders' => [
            ['admin.order.index', 'admin.order.*', 'fa-shopping-cart', 'orders'],
            ['admin.abandoned-carts.index', 'admin.abandoned-carts.*', 'fa-shopping-basket', 'abandoned_carts'],
        ],
        'products_setup' => [
            ['admin.product.index', 'admin.product.*', 'fa-cube', 'products'],
            ['admin.category.index', 'admin.category.*', 'fa-th-large', 'categories'],
            ['admin.color.index', 'admin.color.*', 'fa-tint', 'colors'],
            ['admin.coupon.index', 'admin.coupon.*', 'fa-ticket', 'coupon'],
        ],
        'accounts_section' => [
            ['admin.accounts.index', 'admin.accounts.*', 'fa-calculator', 'accounts'],
            ['admin.invoice.index', 'admin.invoice.*', 'fa-file-text', 'supplier_invoices'],
        ],
        'users' => [
            ['admin.user.index', 'admin.user.*', 'fa-users', 'users'],
            ['admin.supplier.index', 'admin.supplier.*', 'fa-truck', 'suppliers'],
            ['admin.team.index', 'admin.team.*', 'fa-id-badge', 'my_team'],
            ['admin.team_log.index', 'admin.team_log.*', 'fa-history', 'team_logs'],
            ['admin.support.index', 'admin.support.*', 'fa-comments', 'users_ask'],
        ],
        'reviews_section' => [
            ['admin.review.index', 'admin.review.*', 'fa-star', 'customer_reviews'],
            ['admin.expert-review.index', 'admin.expert-review.*', 'fa-certificate', 'expert_reviews'],
        ],
        'website_content' => [
            ['admin.slider.index', 'admin.slider.*', 'fa-picture-o', 'slider'],
            ['admin.about.index', 'admin.about.*', 'fa-info-circle', 'about_us'],
            ['admin.terms.index', 'admin.terms.*', 'fa-file-text-o', 'terms'],
            ['admin.notifications.index', 'admin.notifications.*', 'fa-bell', 'notifications'],
        ],
        'settings' => [
            ['admin.governorate.index', 'admin.governorate.*', 'fa-map', 'governorates'],
            ['admin.city.index', 'admin.city.*', 'fa-map-marker', 'cities'],
            ['admin.setting', 'admin.setting', 'fa-cog', 'settings'],
            ['admin.position.index', 'admin.position.*', 'fa-briefcase', 'positions'],
            ['admin.permission.index', 'admin.permission.*', 'fa-lock', 'permissions'],
        ],
    ];
    $bootstrap = $rtl && file_exists(public_path('admin/assets/plugins/bootstrap/css/bootstrap.rtl.min.css')) ? 'bootstrap.rtl.min.css' : 'bootstrap.min.css';

    // Each account sees only the pages it can open
    $me = auth()->guard('admin')->user();
    foreach ($menu as $group => $links) {
        $menu[$group] = array_filter($links, function ($link) use ($me) { return $me && $me->canRoute($link[0]); });
    }
    $menu = array_filter($menu);

    // Unread visitor messages, shown beside "Users ask"
    $unreadChats = \App\Models\SupportChat::ready() ? (int) \App\Models\SupportChat::sum('admin_unread') : 0;
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vibe Vamp | {{ trans('main.dashboard') }}</title>
    <link rel="icon" href="{{ asset('admin/vv/logo-mark.png') }}">

    <link href="{{ asset('admin/assets/plugins/bootstrap/css/' . $bootstrap) }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/plugins/icons/icons.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/css/select2.min.css" rel="stylesheet">
    <link href="{{ asset('admin/assets/plugins/datatable/css/dataTables.bootstrap5.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/plugins/datatable/css/buttons.bootstrap5.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/plugins/datatable/responsive.bootstrap5.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/vv/admin.css') }}?v=14" rel="stylesheet">
    @livewireStyles
    @stack('styles')

    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script>
        // Apply the saved theme before the page is drawn
        try { document.documentElement.setAttribute('data-theme', localStorage.getItem('vibe-vamp-theme') || 'light'); } catch (e) {}
        // Keep the side menu closed if it was left closed
        try { if (localStorage.getItem('vibe-vamp-menu') === 'closed') document.documentElement.classList.add('vv-collapsed'); } catch (e) {}
    </script>
</head>
@php
    $tableText = [];
    foreach (['search', 'export', 'columns', 'copy', 'info', 'info_empty', 'info_filtered', 'no_matches', 'no_data', 'per_page'] as $key) {
        $tableText[$key] = trans('main.dt_' . $key);
    }
@endphp
<body class="app" data-confirm="{{ trans('main.confirm_delete') }}" data-table-text="{{ json_encode($tableText) }}">

    <aside class="vv-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="vv-brand">
            <img src="{{ asset('admin/vv/logo-mark.png') }}" alt=""> <span>Vibe Vamp</span>
        </a>
        <nav class="vv-nav">
            @foreach($menu as $title => $links)
                @if($title)
                    <div class="vv-nav-title">{{ trans('main.' . $title) }}</div>
                @endif
                @foreach($links as [$route, $pattern, $icon, $label])
                    <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'active' : '' }}" title="{{ trans('main.' . $label) }}">
                        <i class="fa {{ $icon }}"></i> <span>{{ trans('main.' . $label) }}</span>
                        @if($route === 'admin.support.index' && $unreadChats)
                            <b class="vv-nav-badge">{{ $unreadChats }}</b>
                        @endif
                    </a>
                @endforeach
            @endforeach
        </nav>
    </aside>
    <div class="vv-overlay" id="vvOverlay"></div>

    <header class="vv-header">
        <button type="button" class="vv-icon-btn" id="vvSidebarToggle" aria-label="Menu"><i class="fa fa-bars"></i></button>
        <div class="vv-header-end">
            @if($me)
                <div class="vv-signed-in">{{ $me->name }}@if($me->is_team && $me->position)<small>{{ $me->position->localName() }}</small>@endif</div>
            @endif
            <a href="{{ url('/') }}" target="_blank" class="vv-icon-btn" title="{{ trans('main.view_website') }}"><i class="fa fa-external-link"></i></a>
            <button type="button" class="vv-icon-btn" id="vvThemeToggle" aria-label="Theme"><i class="fa fa-adjust"></i></button>
            <a href="{{ route('admin.switch_language', $rtl ? 'en' : 'ar') }}" class="vv-icon-btn">{{ $rtl ? 'English' : 'العربية' }}</a>
            <form action="{{ route('admin.logout_admin') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="vv-icon-btn" title="{{ trans('main.log_out') }}"><i class="fa fa-sign-out"></i></button>
            </form>
        </div>
    </header>

    <main class="vv-main">
        <div class="vv-content">
            @if(session('message'))
                <div class="vv-toast" role="status" data-autohide>
                    <i class="fa fa-check"></i>
                    <div><b>{{ trans('main.success_title') }}</b><p>{{ session('message') }}</p></div>
                    <button type="button" data-dismiss aria-label="{{ trans('main.close') }}">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="vv-alert vv-alert--error" role="alert">
                    <i class="fa fa-exclamation-circle"></i>
                    <div><b>{{ trans('main.error_title') }}</b><p>{{ session('error') }}</p></div>
                    <button type="button" data-dismiss aria-label="{{ trans('main.close') }}">&times;</button>
                </div>
            @endif
            @if(session('import_errors'))
                <div class="vv-alert vv-alert--warning" role="alert">
                    <i class="fa fa-exclamation-triangle"></i>
                    <div>
                        <b>{{ trans('main.warning_title') }}</b>
                        <ul dir="ltr">@foreach(session('import_errors') as $problem)<li>{{ $problem }}</li>@endforeach</ul>
                    </div>
                    <button type="button" data-dismiss aria-label="{{ trans('main.close') }}">&times;</button>
                </div>
            @endif
            @if($errors->any())
                <div class="vv-alert vv-alert--error" role="alert">
                    <i class="fa fa-exclamation-circle"></i>
                    <div>
                        <b>{{ trans('main.fix_errors') }}</b>
                        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                    <button type="button" data-dismiss aria-label="{{ trans('main.close') }}">&times;</button>
                </div>
            @endif

            {{-- Updates the feature pages do not ask for themselves --}}
            @if($me && $me->isOwner() && !(\App\Models\UserPurchase::hasShipping() && \App\Models\UserPurchaseDetail::canReturn() && \Illuminate\Support\Facades\Schema::hasColumn('user_purchases', 'stock_taken')))
                <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <span>{{ trans('main.orders_update_needed') }}</span>
                    <form action="{{ route('admin.update_database') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">{{ trans('main.update_database') }}</button>
                    </form>
                </div>
            @endif

            @yield('content')
        </div>
        <footer class="vv-footer">&copy; {{ date('Y') }} Vibe Vamp</footer>
    </main>

    <dialog class="vv-dialog" id="vvConfirm">
        <div class="vv-dialog__icon"><i class="fa fa-exclamation-triangle"></i></div>
        <h2>{{ trans('main.are_you_sure') }}</h2>
        <p></p>
        <div class="vv-dialog__actions">
            <button type="button" class="btn btn-light" data-cancel>{{ trans('main.cancel') }}</button>
            <button type="button" class="btn btn-primary" data-ok>{{ trans('main.confirm') }}</button>
        </div>
    </dialog>

    <script src="{{ asset('admin/assets/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/bootstrap/js/popper.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/select2/select2.full.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/formelementadvnced.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/js/dataTables.bootstrap5.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/responsive.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/js/buttons.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/js/jszip.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/pdfmake/vfs_fonts.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/datatable/js/buttons.colVis.min.js') }}"></script>
    <script src="{{ asset('admin/vv/admin.js') }}?v=4"></script>
    @livewireScripts
    @stack('scripts')
</body>
</html>
