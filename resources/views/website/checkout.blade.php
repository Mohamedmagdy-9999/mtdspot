@extends('website.layout')

@section('title', 'Checkout')

@section('content')
<main>
    <div class="page-header">
        <div class="container">
            <h1>Checkout</h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span>/</span>
                <a href="{{ route('user_cart') }}">Bag</a><span>/</span><span>Checkout</span>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="split">
            <form id="checkout-form">
                <section class="panel">
                    <h3>1. Shipping address</h3>
                    <div id="addresses-list"><p>Loading addresses…</p></div>
                    <a href="{{ route('profile') }}#addresses" class="btn btn--outline btn--sm"><i class="fas fa-plus"></i> Add a new address</a>
                </section>

                <section class="panel">
                    <h3>2. Payment method</h3>
                    <label class="option">
                        <input type="radio" name="status" value="0" checked>
                        <div><strong>Cash on delivery</strong><span>Pay when your order arrives</span></div>
                    </label>
                    <label class="option">
                        <input type="radio" name="status" value="1">
                        <div><strong>Visa / Mastercard</strong><span>Pay by card</span></div>
                    </label>
                </section>
            </form>

            <aside class="panel summary">
                <h3>Order summary</h3>
                <div id="checkout-items"></div>
                <div class="coupon">
                    <input id="coupon-code" class="form__input" placeholder="Coupon code" aria-label="Coupon code">
                    <button type="button" class="btn btn--outline btn--sm" id="apply-coupon">Apply</button>
                </div>
                <small id="coupon-msg" role="status"></small>
                <div class="summary__row"><span>Subtotal</span><span id="checkout-subtotal"></span></div>
                <div class="summary__row" id="discount-row" hidden><span>Discount</span><span id="checkout-discount"></span></div>
                <div class="summary__row summary__row--total"><span>Total</span><span id="checkout-total"></span></div>
                <button type="submit" form="checkout-form" class="btn btn--primary btn--block" id="place-order" style="margin-top: 1.25rem;" disabled>Place order</button>
            </aside>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const $ = (id) => document.getElementById(id);
    let cartItems = [];
    let subtotal = 0;
    let discount = 0;
    let appliedCoupon = null;

    function updateTotals() {
        $('checkout-subtotal').textContent = VV.money(subtotal);
        $('discount-row').hidden = discount === 0;
        $('checkout-discount').textContent = '−' + VV.money(discount);
        $('checkout-total').textContent = VV.money(subtotal - discount);
    }

    async function loadItems() {
        const data = await VV.request(VV.urls.cartItems);
        cartItems = data.items || [];
        subtotal = cartItems.reduce((sum, item) => sum + item.quantity * item.price, 0);
        $('checkout-items').innerHTML = cartItems.length ? cartItems.map((item) => `
            <div class="line line--small">
                <img src="${VV.escape(item.product_image)}" alt="">
                <div class="line__info">
                    <strong>${VV.escape(item.product_name)}</strong>
                    <span>Qty ${VV.escape(item.quantity)}</span>
                </div>
                <div class="line__total">${VV.money(item.quantity * item.price)}</div>
            </div>
        `).join('') : '<p>Your bag is empty.</p>';
        $('place-order').disabled = cartItems.length === 0;
        updateTotals();
    }

    async function loadAddresses() {
        const data = await VV.request(@json(route('user.addresses')));
        const addresses = data.data || [];
        $('addresses-list').innerHTML = addresses.length ? addresses.map((a, index) => `
            <label class="option">
                <input type="radio" name="address_id" value="${VV.escape(a.id)}" ${index === 0 ? 'checked' : ''}>
                <div>
                    <strong>${VV.escape((a.city && a.city.name_en) || a.city_name || 'Shipping address')}</strong>
                    <span>${VV.escape(a.address)}, Building ${VV.escape(a.building_no)}, Floor ${VV.escape(a.floor_no)}, Flat ${VV.escape(a.flat_no)}<br>${VV.escape(a.phone || 'No phone added')}</span>
                </div>
            </label>
        `).join('') : '<p style="margin-bottom: 1rem;">You have no saved address yet.</p>';
    }

    $('apply-coupon').addEventListener('click', async () => {
        const code = $('coupon-code').value.trim();
        if (!code) return;
        try {
            const res = await VV.request(@json(route('verify_coupon')), 'POST', { code });
            const ok = res.status === 200;
            discount = ok ? subtotal * 0.1 : 0;
            appliedCoupon = ok ? code : null;
            $('coupon-msg').textContent = ok ? 'Coupon applied' : res.message;
            updateTotals();
        } catch (error) {
            VV.fail();
        }
    });

    $('checkout-form').addEventListener('submit', async (event) => {
        event.preventDefault();
        const address = document.querySelector('input[name="address_id"]:checked');
        if (!address) {
            VV.toast('Please add or choose a shipping address', { error: true });
            return;
        }

        const button = $('place-order');
        button.disabled = true;
        button.textContent = 'Placing your order…';

        try {
            const res = await VV.request(@json(route('create_order')), 'POST', {
                total: subtotal,
                total_after_coupon: subtotal - discount,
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
                sessionStorage.setItem('vv-flash', 'Thank you! Your order has been placed.');
                window.location.href = @json(route('profile')) + '#orders';
                return;
            }
            VV.fail();
        } catch (error) {
            VV.fail();
        }
        button.disabled = false;
        button.textContent = 'Place order';
    });

    loadItems().catch(VV.fail);
    loadAddresses().catch(VV.fail);
})();
</script>
@endpush
