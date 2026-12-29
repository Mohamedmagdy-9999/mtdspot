@extends('website.layout')

@section('title', 'My account')

@section('content')
@php
    $governorates = App\Models\Governorate::latest()->get();
@endphp
<main>
    <div class="page-header">
        <div class="container">
            <h1>My account</h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span>/</span><span>My account</span>
            </nav>
        </div>
    </div>

    <div class="container">
        @if(session('message'))
            <div class="alert alert--success">{{ session('message') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert--danger">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <div class="account">
            <nav class="panel account__menu" aria-label="Account">
                <button type="button" data-account="info"><i class="far fa-user"></i> My details</button>
                <button type="button" data-account="orders"><i class="fas fa-box"></i> My orders</button>
                <button type="button" data-account="addresses"><i class="fas fa-location-dot"></i> Addresses</button>
                <form method="POST" action="{{ route('user_logout') }}">
                    @csrf
                    <button type="submit"><i class="fas fa-arrow-right-from-bracket"></i> Log out</button>
                </form>
            </nav>

            <div>
                <section class="account__tab" id="tab-info">
                    <div class="panel">
                        <div class="account__user">
                            <span class="avatar">
                                @if($user->image)
                                    <img src="{{ $user->image_url }}" alt="">
                                @else
                                    <i class="far fa-user"></i>
                                @endif
                            </span>
                            <div>
                                <h3>{{ $user->name }}</h3>
                                <div>{{ $user->email }}</div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form__grid">
                                <div class="form__group">
                                    <label class="form__label" for="name">Full name</label>
                                    <input class="form__input" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                </div>
                                <div class="form__group">
                                    <label class="form__label" for="email">Email address</label>
                                    <input type="email" class="form__input" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                </div>
                                <div class="form__group">
                                    <label class="form__label" for="phone">Phone number</label>
                                    <input type="tel" class="form__input" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required>
                                </div>
                                <div class="form__group">
                                    <label class="form__label" for="image">Profile photo</label>
                                    <input type="file" class="form__input" id="image" name="image" accept="image/png,image/jpeg">
                                </div>
                                <div class="form__group">
                                    <label class="form__label" for="password">New password <small>(leave blank to keep)</small></label>
                                    <input type="password" class="form__input" id="password" name="password" autocomplete="new-password">
                                </div>
                                <div class="form__group">
                                    <label class="form__label" for="password_confirmation">Confirm new password</label>
                                    <input type="password" class="form__input" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                                </div>
                            </div>
                            <button type="submit" class="btn btn--primary">Save changes</button>
                        </form>
                    </div>
                </section>

                <section class="account__tab" id="tab-orders">
                    @forelse($orders as $order)
                        <div class="panel">
                            <div class="order__head">
                                <div>
                                    <h3>Order {{ $order->order_code ?? '#' . $order->id }}</h3>
                                    <small>{{ optional($order->created_at)->format('d M Y, h:i A') }}</small>
                                </div>
                                <div class="card__price">{{ number_format((float) ($order->total_after_coupon ?? $order->total) + (float) $order->shipping_price, 2) }} EGP</div>
                            </div>

                            @if($order->order_status)
                                <span class="chip">{{ ucfirst($order->order_status) }}</span>
                            @endif

                            @foreach($order->details as $item)
                                <div class="line line--small">
                                    <img src="{{ optional($item->product)->clean_image_link_1 ?: asset('website/assets/logo-mark.png') }}" alt="">
                                    <div class="line__info">
                                        <strong>{{ optional($item->product)->name_en ?? 'Product no longer available' }}</strong>
                                        <span>Qty {{ $item->quantity }}@if($item->color_name) · {{ $item->color_name }}@endif</span>
                                    </div>
                                </div>
                            @endforeach

                            <div class="order__note">
                                @if($order->delivery_date)
                                    <div><i class="fas fa-truck-fast"></i> Delivery in about {{ $order->delivery_date }} days</div>
                                @endif
                                @if($order->address)
                                    <div><i class="fas fa-location-dot"></i> {{ $order->address->address }}, Building {{ $order->address->building_no }}, Floor {{ $order->address->floor_no }}, Flat {{ $order->address->flat_no }}</div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="grid">
                            <div class="empty">
                                <i class="fas fa-box-open"></i>
                                <h3>No orders yet</h3>
                                <p>Your orders will appear here.</p>
                                <a href="{{ route('home') }}" class="btn btn--primary">Start shopping</a>
                            </div>
                        </div>
                    @endforelse
                </section>

                <section class="account__tab" id="tab-addresses">
                    @if($addresses->count())
                        <div class="addresses">
                            @foreach($addresses as $address)
                                <div class="address">
                                    <strong>{{ optional($address->city)->name_en ?? $address->city_name }}, {{ optional($address->governorate)->name_en ?? $address->governorate_name }}</strong>
                                    <div>{{ $address->address }}</div>
                                    <div>Building {{ $address->building_no }}, Floor {{ $address->floor_no }}, Flat {{ $address->flat_no }}</div>
                                    <div>{{ $address->phone }}</div>
                                    <form method="POST" action="{{ route('profile.address.delete', $address->id) }}#addresses" onsubmit="return confirm('Delete this address?')">
                                        @csrf
                                        <button type="submit" aria-label="Delete address"><i class="far fa-trash-can"></i></button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="panel">
                        <h3>Add a new address</h3>
                        <form method="POST" action="{{ route('profile.address.add') }}#addresses">
                            @csrf
                            <div class="form__grid">
                                <div class="form__group">
                                    <label class="form__label" for="governorate">Governorate</label>
                                    <select name="governorate_id" class="form__input" id="governorate" required>
                                        <option value="">Select governorate</option>
                                        @foreach($governorates as $governorate)
                                            <option value="{{ $governorate->id }}">{{ $governorate->name_en }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form__group">
                                    <label class="form__label" for="city">City</label>
                                    <select name="city_id" class="form__input" id="city" required>
                                        <option value="">Select city</option>
                                    </select>
                                </div>
                                <div class="form__group form__full">
                                    <label class="form__label" for="address">Street address</label>
                                    <input class="form__input" id="address" name="address" value="{{ old('address') }}" required>
                                </div>
                                <div class="form__group">
                                    <label class="form__label" for="building_no">Building no.</label>
                                    <input class="form__input" id="building_no" name="building_no" value="{{ old('building_no') }}" required>
                                </div>
                                <div class="form__group">
                                    <label class="form__label" for="floor_no">Floor no.</label>
                                    <input class="form__input" id="floor_no" name="floor_no" value="{{ old('floor_no') }}" required>
                                </div>
                                <div class="form__group">
                                    <label class="form__label" for="flat_no">Flat no.</label>
                                    <input class="form__input" id="flat_no" name="flat_no" value="{{ old('flat_no') }}" required>
                                </div>
                                <div class="form__group">
                                    <label class="form__label" for="contact_phone">Contact phone <small>(optional)</small></label>
                                    <input type="tel" class="form__input" id="contact_phone" name="phone">
                                </div>
                            </div>
                            <button type="submit" class="btn btn--primary">Save address</button>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const names = ['info', 'orders', 'addresses'];

    function show(name) {
        names.forEach((n) => {
            document.getElementById('tab-' + n).classList.toggle('is-active', n === name);
            document.querySelector('[data-account="' + n + '"]').classList.toggle('is-active', n === name);
        });
    }

    const fromHash = () => names.includes(location.hash.slice(1)) ? location.hash.slice(1) : 'info';

    document.querySelectorAll('[data-account]').forEach((button) => {
        button.addEventListener('click', () => {
            history.replaceState(null, '', '#' + button.dataset.account);
            show(button.dataset.account);
        });
    });
    window.addEventListener('hashchange', () => show(fromHash()));
    show(fromHash());

    const citiesUrl = @json(url('cities'));
    const city = document.getElementById('city');

    document.getElementById('governorate').addEventListener('change', async function () {
        city.length = 1;
        if (!this.value) return;
        try {
            const cities = await VV.request(citiesUrl + '/' + this.value);
            cities.forEach((c) => city.add(new Option(c.name_en, c.id)));
        } catch (error) {
            VV.fail();
        }
    });
})();
</script>
@endpush
