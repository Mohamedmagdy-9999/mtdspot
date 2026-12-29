@php
    $categories = App\Models\Category::latest()->get();
    $setting = App\Models\Setting::latest()->first();
    $notifications = App\Models\Notification::visibleTo(auth()->id())->latest()->take(10)->get();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Vibe Vamp beauty. Shop online with delivery across Egypt.">
    <meta name="theme-color" content="#3b0d24">
    <title>@hasSection('title')@yield('title') | @endif Vibe Vamp</title>
    <link rel="icon" href="{{ asset('website/assets/logo-mark.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('website/css/main.css') }}?v=16">
</head>
<body>
    <a href="#content" class="skip-link">Skip to content</a>

    <header class="header">
        <div class="container header__content">
            <button type="button" class="header__btn header__toggle" aria-label="Menu" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>

            <a href="{{ route('home') }}" class="header__logo">
                <img src="{{ asset('website/assets/logo-mark.png') }}" alt="">
                <span><b>Vibe</b>Vamp</span>
            </a>

            <nav class="nav" aria-label="Main">
                <ul class="nav__list">
                    <li><a href="{{ route('home') }}" class="nav__link {{ request()->routeIs('home') ? 'nav__link--active' : '' }}">Home</a></li>
                    @foreach($categories as $item)
                        <li><a href="{{ route('single_category', $item->id) }}" class="nav__link {{ request()->is('category/' . $item->id) ? 'nav__link--active' : '' }}">{{ $item->name_en }}</a></li>
                    @endforeach
                    <li><a href="{{ route('website_about_us') }}" class="nav__link {{ request()->routeIs('website_about_us') ? 'nav__link--active' : '' }}">About Us</a></li>
                    <li><a href="{{ route('website_contact') }}" class="nav__link {{ request()->routeIs('website_contact') ? 'nav__link--active' : '' }}">Contact us</a></li>
                </ul>
            </nav>

            <div class="header__actions">
                <div class="notify">
                    <button type="button" class="header__btn notify__btn" aria-label="Notifications" aria-expanded="false" aria-controls="notify-panel">
                        <i class="far fa-bell"></i>
                        <span class="header__badge" data-notify-count>0</span>
                    </button>
                    <div class="notify__panel" id="notify-panel" role="region" aria-label="Notifications" hidden>
                        <div class="notify__head">Notifications</div>
                        <ul class="notify__list">
                            @forelse($notifications as $note)
                                <li class="notify__item" data-id="{{ $note->id }}">
                                    <span class="notify__icon"><i class="far fa-bell" aria-hidden="true"></i></span>
                                    <div>
                                        <strong dir="auto">{{ $note->name }}</strong>
                                        <p dir="auto">{{ $note->desc }}</p>
                                        <small>{{ optional($note->created_at)->diffForHumans() }}</small>
                                    </div>
                                </li>
                            @empty
                                <li class="notify__empty">No notifications yet.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
                @auth
                    <div class="nav__item has-dropdown">
                        <button type="button" class="header__btn" data-dropdown aria-label="My account" aria-expanded="false">
                            <i class="far fa-user"></i>
                        </button>
                        <div class="dropdown dropdown--right">
                            <a href="{{ route('profile') }}">My profile</a>
                            <a href="{{ route('profile') }}#orders">My orders</a>
                            <form method="POST" action="{{ route('user_logout') }}">
                                @csrf
                                <button type="submit">Log out</button>
                            </form>
                        </div>
                    </div>
                    <a href="{{ route('user_wishlist') }}" class="header__btn" aria-label="Wishlist">
                        <i class="far fa-heart"></i>
                        <span class="header__badge" data-badge="wishlist">0</span>
                    </a>
                    <a href="{{ route('user_cart') }}" class="header__btn" aria-label="Shopping bag">
                        <i class="fas fa-bag-shopping"></i>
                        <span class="header__badge" data-badge="cart">0</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn--outline btn--sm">Log in</a>
                @endauth
            </div>
        </div>
    </header>

    <div id="content">
        @yield('content')
    </div>

    <footer class="footer" id="contact">
        <div class="container">
            <div class="footer__grid">
                <div>
                    <div class="footer__brand"><b>Vibe</b>Vamp</div>
                    <p>Beauty picked to match your vibe.</p>
                    <div class="footer__social">
                        @foreach(optional($setting)->contacts() ?? [] as $contact)
                            @if($contact['external'])
                                <a href="{{ $contact['url'] }}" target="_blank" rel="noopener" aria-label="{{ $contact['label'] }}"><i class="{{ $contact['icon'] }}"></i></a>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div>
                    <h3>Shop</h3>
                    <ul>
                        @foreach($categories->take(5) as $item)
                            <li><a href="{{ route('single_category', $item->id) }}">{{ $item->name_en }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3>Your account</h3>
                    <ul>
                        @auth
                            <li><a href="{{ route('profile') }}">My profile</a></li>
                            <li><a href="{{ route('profile') }}#orders">Track orders</a></li>
                            <li><a href="{{ route('user_wishlist') }}">Wishlist</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Log in</a></li>
                            <li><a href="{{ route('register') }}">Create account</a></li>
                        @endauth
                        <li><a href="{{ route('website_about_us') }}">About us</a></li>
                        <li><a href="{{ route('website_contact') }}">Contact us</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Contact us</h3>
                    <ul>
                        @if(optional($setting)->phone)
                            <li><i class="fas fa-phone"></i> <a href="tel:{{ $setting->phone }}">{{ $setting->phone }}</a></li>
                        @endif
                        @if(optional($setting)->email)
                            <li><i class="far fa-envelope"></i> <a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a></li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="footer__bottom">
                &copy; {{ date('Y') }} Vibe Vamp. All rights reserved. By
                <a href="https://wa.me/2011144862907" target="_blank" rel="noopener">Eng. Mohamed Magdy</a>
            </div>
        </div>
    </footer>

    @php
        $chatReady = \App\Models\SupportChat::ready();
    @endphp
    @if($chatReady)
        @include('website.partials.chat')
    @endif

    <div class="toasts" id="toasts" role="status" aria-live="polite"></div>

    @auth
        @include('website.partials.bag-drawer')
    @endauth

    <script>
        window.VV = {
            auth: @json(auth()->check()),
            csrf: @json(csrf_token()),
            urls: {
                login: @json(route('login')),
                cart: @json(route('user_cart')),
                cartItems: @json(route('getCartItems')),
                addToCart: @json(route('addtocart')),
                favorites: @json(route('myFavorites')),
                offer: @json(url('offer')),
                toggleFavorite: @json(route('toggleFavorite'))
            }
        };
    </script>
    <script src="{{ asset('website/js/main.js') }}?v=5"></script>
    @auth
        <script src="{{ asset('website/js/bag.js') }}?v=1"></script>
    @endauth
    @if($chatReady)
        <script src="{{ asset('website/js/chat.js') }}?v=1"></script>
    @endif
    @stack('scripts')
</body>
</html>
