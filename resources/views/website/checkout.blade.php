@extends('website.layout')

@section('title', 'Checkout')

@section('content')
@php
    $governorates = App\Models\Governorate::latest()->get();
@endphp
<main>
    <div class="container shop-head">
        <div class="shop-head__row">
            <div>
                <h1>Checkout</h1>
                <p><a href="{{ route('user_cart') }}"><i class="fas fa-arrow-left"></i> Back to your bag</a></p>
            </div>
            <ol class="steps">
                <li class="is-done"><b><i class="fas fa-check"></i></b><span>Bag</span></li>
                <li class="is-current" id="step-checkout"><b>2</b><span>Checkout</span></li>
                <li id="step-done"><b>3</b><span>Done</span></li>
            </ol>
        </div>
    </div>

    <div class="container">
        <div class="shop" id="checkout">
            <div>
                <section class="box">
                    <div class="box__title">
                        <h3><b class="co-num">1</b> Delivery address</h3>
                        <button type="button" class="btn btn--outline btn--sm" id="toggle-address" aria-expanded="false"><i class="fas fa-plus"></i> New address</button>
                    </div>
                    <div class="choices co-addresses" id="addresses-list"><p>Loading addresses…</p></div>

                    <form class="address-form" id="address-form" hidden>
                        <div class="form__grid">
                            <div class="form__group">
                                <label class="form__label" for="governorate_id">Governorate</label>
                                <select id="governorate_id" name="governorate_id" class="form__input" required>
                                    <option value="">Select governorate</option>
                                    @foreach($governorates as $governorate)
                                        <option value="{{ $governorate->id }}">{{ $governorate->name_en }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form__group">
                                <label class="form__label" for="city_id">City</label>
                                <select id="city_id" name="city_id" class="form__input" required>
                                    <option value="">Select city</option>
                                </select>
                            </div>
                            <div class="form__group form__full">
                                <label class="form__label" for="address">Street address</label>
                                <input id="address" name="address" class="form__input" required>
                            </div>
                            <div class="form__group">
                                <label class="form__label" for="building_no">Building no.</label>
                                <input id="building_no" name="building_no" class="form__input" required>
                            </div>
                            <div class="form__group">
                                <label class="form__label" for="floor_no">Floor no.</label>
                                <input id="floor_no" name="floor_no" class="form__input" required>
                            </div>
                            <div class="form__group">
                                <label class="form__label" for="flat_no">Flat no.</label>
                                <input id="flat_no" name="flat_no" class="form__input" required>
                            </div>
                            <div class="form__group">
                                <label class="form__label" for="phone">Phone number</label>
                                <input type="tel" id="phone" name="phone" class="form__input" value="{{ auth()->user()->phone }}" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn--primary btn--sm">Save and use this address</button>
                    </form>
                </section>

                <section class="box">
                    <div class="box__title"><h3><b class="co-num">2</b> Payment method</h3></div>
                    <div class="choices">
                        <label class="choice">
                            <i class="fas fa-money-bill-wave"></i>
                            <div><strong>Cash on delivery</strong><span>Pay when your order arrives</span></div>
                            <input type="radio" name="status" value="0" checked>
                        </label>
                        <label class="choice">
                            <i class="fas fa-credit-card"></i>
                            <div><strong>Visa / Mastercard</strong><span>Pay by card</span></div>
                            <input type="radio" name="status" value="1">
                        </label>
                    </div>
                </section>
            </div>

            <aside class="box order-box co-summary">
                <div class="box__title">
                    <h3>Order summary</h3>
                    <span class="co-count" id="checkout-count"></span>
                </div>
                <div class="mini-list" id="checkout-items"></div>

                <div class="coupon">
                    <input id="coupon-code" class="form__input" placeholder="Coupon code" aria-label="Coupon code">
                    <button type="button" class="btn btn--outline btn--sm" id="apply-coupon">Apply</button>
                </div>
                <small id="coupon-msg" role="status"></small>

                <div class="co-rows">
                    <div class="summary__row"><span>Subtotal</span><span id="checkout-subtotal"></span></div>
                    <div class="summary__row co-rows__discount" id="discount-row" hidden><span>Discount</span><span id="checkout-discount"></span></div>
                    <div class="summary__row" id="shipping-row" hidden><span>Delivery</span><span id="checkout-shipping"></span></div>
                </div>
                <div class="summary__row summary__row--total co-total"><span>Total</span><span id="checkout-total"></span></div>

                <div class="co-eta" id="days-row" hidden>
                    <i class="fas fa-truck-fast"></i>
                    <div><small>Estimated delivery</small><strong id="checkout-days"></strong></div>
                </div>

                <button type="button" class="btn btn--primary btn--block" data-place-order disabled>Place order</button>
                <p class="co-note" id="checkout-note" hidden></p>
            </aside>
        </div>

        <div class="box done" id="done" hidden>
            <i class="fas fa-check"></i>
            <h2>Thank you for your order!</h2>
            <p>We have received it. You can follow its status in your account.</p>
            <div>
                <a href="{{ route('profile') }}#orders" class="btn btn--primary">View my orders</a>
                <a href="{{ route('home') }}" class="btn btn--outline">Continue shopping</a>
            </div>
        </div>
    </div>

    <div class="mobile-bar" id="mobile-bar">
        <div><small>Total</small><strong id="mobile-total"></strong></div>
        <button type="button" class="btn btn--primary" data-place-order disabled>Place order</button>
    </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const $ = (id) => document.getElementById(id);
    const buttons = document.querySelectorAll('[data-place-order]');
    const form = $('address-form');
    let cartItems = [];
    let cartOffers = [];
    let productsSubtotal = 0;
    let subtotal = 0;
    // Delivery cost of each saved address. The server works it out again when the order is placed.
    const chargesDelivery = @json(\App\Models\UserPurchase::ensureShipping());
    let shippingByAddress = {};
    let daysByAddress = {};

    // The admin types delivery days as free text: a bare number or range gets the word "days"
    function deliveryTime(city) {
        const days = String((city && city.delivery_days) || '').trim();
        if (!/^\d+(\s*-\s*\d+)?$/.test(days)) return days;
        return days + (days === '1' ? ' day' : ' days');
    }
    let discount = 0;
    let appliedCoupon = null;

    const setOrderButtons = (disabled, label = 'Place order') => buttons.forEach((button) => {
        button.disabled = disabled;
        button.textContent = label;
    });

    function updateTotals() {
        $('checkout-subtotal').textContent = VV.money(subtotal);
        $('discount-row').hidden = discount === 0;
        $('checkout-discount').textContent = '−' + VV.money(discount);
        const selected = document.querySelector('input[name="address_id"]:checked');
        const shipping = selected ? shippingByAddress[selected.value] || 0 : 0;
        $('shipping-row').hidden = !chargesDelivery;
        $('checkout-shipping').textContent = !selected ? 'Choose an address' : (shipping ? VV.money(shipping) : 'Free');
        const days = selected ? daysByAddress[selected.value] || '' : '';
        $('days-row').hidden = !days;
        // Cash is collected on delivery, so say how much to have ready
        const cash = document.querySelector('input[name="status"]:checked').value === '0';
        $('checkout-note').hidden = !cash || !selected || !subtotal;
        $('checkout-note').textContent = 'You pay ' + VV.money(subtotal - discount + shipping) + ' in cash when your order arrives.';
        $('checkout-days').textContent = days;
        $('checkout-total').textContent = $('mobile-total').textContent = VV.money(subtotal - discount + shipping);
    }

    async function loadItems() {
        const data = await VV.request(VV.urls.cartItems);
        cartItems = data.items || [];
        cartOffers = (data.offers || []).filter((offer) => offer.available);
        const lines = cartItems.concat(cartOffers.map((offer) => ({
            product_image: offer.image, product_name: offer.name, price: offer.price, quantity: offer.quantity
        })));
        if (!lines.length) {
            window.location.href = VV.urls.cart;
            return;
        }
        const pieces = lines.reduce((sum, item) => sum + Number(item.quantity), 0);
        $('checkout-count').textContent = pieces + (pieces === 1 ? ' item' : ' items');
        productsSubtotal = cartItems.reduce((sum, item) => sum + item.quantity * item.price, 0);
        subtotal = lines.reduce((sum, item) => sum + item.quantity * item.price, 0);
        $('checkout-items').innerHTML = lines.map((item) => `
            <div class="mini">
                <span class="mini__image"><img src="${VV.escape(item.product_image)}" alt=""><b>${VV.escape(item.quantity)}</b></span>
                <span>${VV.escape(item.product_name)}</span>
                <strong>${VV.money(item.quantity * item.price)}</strong>
            </div>
        `).join('');
        setOrderButtons(false);
        updateTotals();
    }

    async function loadAddresses(selectId) {
        const data = await VV.request(@json(route('user.addresses')));
        const addresses = data.data || [];
        daysByAddress = Object.fromEntries(addresses.map((a) => [a.id, deliveryTime(a.city)]));
        shippingByAddress = chargesDelivery
            ? Object.fromEntries(addresses.map((a) => [a.id, Number(a.city && a.city.shipping_price) || 0]))
            : {};
        $('addresses-list').innerHTML = addresses.length ? addresses.map((a, index) => {
            const price = Number(a.city && a.city.shipping_price) || 0;
            const time = deliveryTime(a.city);
            return `
            <label class="choice co-address">
                <i class="fas fa-house"></i>
                <div class="co-address__body">
                    <strong>${VV.escape((a.city && a.city.name_en) || a.city_name || 'Shipping address')}</strong>
                    <span dir="auto">${VV.escape(a.address)}</span>
                    <span>Building ${VV.escape(a.building_no)} · Floor ${VV.escape(a.floor_no)} · Flat ${VV.escape(a.flat_no)}</span>
                    ${a.phone ? `<span><i class="fas fa-phone"></i> ${VV.escape(a.phone)}</span>` : ''}
                    <span class="co-tags">
                        ${chargesDelivery ? `<span class="co-tag co-tag--price">${price ? 'Delivery ' + VV.money(price) : 'Free delivery'}</span>` : ''}
                        ${time ? `<span class="co-tag"><i class="far fa-clock"></i> ${VV.escape(time)}</span>` : ''}
                    </span>
                </div>
                <input type="radio" name="address_id" value="${VV.escape(a.id)}" ${(selectId ? a.id == selectId : index === 0) ? 'checked' : ''}>
            </label>`;
        }).join('') : '';
        // With no saved address, show the form straight away
        if (!addresses.length) showForm(true);
        updateTotals();
    }

    function showForm(show) {
        form.hidden = !show;
        $('toggle-address').setAttribute('aria-expanded', show);
    }

    $('addresses-list').addEventListener('change', updateTotals);
    document.querySelectorAll('input[name="status"]').forEach((input) => input.addEventListener('change', updateTotals));

    $('toggle-address').addEventListener('click', () => showForm(form.hidden));

    $('governorate_id').addEventListener('change', async function () {
        const city = $('city_id');
        city.length = 1;
        if (!this.value) return;
        try {
            const cities = await VV.request(@json(url('cities')) + '/' + this.value);
            cities.forEach((c) => city.add(new Option(c.name_en, c.id)));
        } catch (error) {
            VV.fail();
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const button = form.querySelector('[type="submit"]');
        button.disabled = true;
        try {
            const res = await VV.request(@json(route('user.address.store')), 'POST', Object.fromEntries(new FormData(form)));
            form.reset();
            showForm(false);
            await loadAddresses(res.data.id);
            VV.toast('Address saved');
        } catch (error) {
            const errors = error.data && error.data.errors;
            errors ? VV.toast(Object.values(errors)[0][0], { error: true }) : VV.fail();
        }
        button.disabled = false;
    });

    $('apply-coupon').addEventListener('click', async () => {
        const code = $('coupon-code').value.trim();
        if (!code) return;
        try {
            const res = await VV.request(@json(route('verify_coupon')), 'POST', { code });
            const ok = res.status === 200;
            discount = ok ? subtotal * 0.1 : 0;
            appliedCoupon = ok ? code : null;
            $('coupon-msg').textContent = ok ? 'Coupon applied' : res.message;
            $('coupon-msg').classList.toggle('is-ok', ok);
            updateTotals();
        } catch (error) {
            VV.fail();
        }
    });

    async function placeOrder() {
        const address = document.querySelector('input[name="address_id"]:checked');
        if (!address) {
            showForm(true);
            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            VV.toast('Please add or choose a delivery address', { error: true });
            return;
        }

        setOrderButtons(true, 'Placing your order…');

        try {
            const res = await VV.request(@json(route('create_order')), 'POST', {
                // Products only: the server prices the offers and adds them
                total: productsSubtotal,
                total_after_coupon: productsSubtotal * (appliedCoupon ? 0.9 : 1),
                offers: cartOffers.map((offer) => offer.id),
                status: document.querySelector('input[name="status"]:checked').value,
                service: 0,
                code: appliedCoupon,
                payment_referrence: 'ref_' + Date.now(),
                user_address_id: address.value,
                items: cartItems.map((item) => ({
                    product_id: item.product_id,
                    price: item.price,
                    quantity: item.quantity,
                    color_id: item.color_id ?? null
                }))
            });
            if (res.status === 200) {
                $('checkout').hidden = $('mobile-bar').hidden = true;
                $('done').hidden = false;
                $('step-checkout').className = 'is-done';
                $('step-done').className = 'is-current';
                window.scrollTo({ top: 0, behavior: 'smooth' });
                VV.refreshCart();
                return;
            }
            res.status === 400 ? VV.toast(res.message, { error: true }) : VV.fail();
        } catch (error) {
            VV.fail();
        }
        setOrderButtons(false);
    }

    buttons.forEach((button) => button.addEventListener('click', placeOrder));

    loadItems().catch(VV.fail);
    loadAddresses().catch(VV.fail);
})();
</script>
@endpush
