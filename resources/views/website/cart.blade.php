@extends('website.layout')

@section('title', 'Your bag')

@section('content')
<main>
    <div class="container shop-head">
        <div class="shop-head__row">
            <div>
                <h1>Your bag</h1>
                <p id="bag-count">Loading your bag…</p>
            </div>
            <ol class="steps">
                <li class="is-current"><b>1</b><span>Bag</span></li>
                <li><b>2</b><span>Checkout</span></li>
                <li><b>3</b><span>Done</span></li>
            </ol>
        </div>
    </div>

    <div class="container">
        <div class="shop" id="cart" hidden>
            <section class="box" id="cart-items" aria-label="Items in your bag"></section>

            <aside class="box order-box">
                <div class="box__title"><h3>Order summary</h3></div>
                <div class="summary__row"><span>Items</span><span id="quantity"></span></div>
                <div class="summary__row"><span>Subtotal</span><span id="subtotal"></span></div>
                <div class="summary__row summary__row--total"><span>Total</span><span id="total"></span></div>
                <a href="{{ route('checkout') }}" class="btn btn--primary btn--block" style="margin-top: 1.25rem;">Checkout <i class="fas fa-arrow-right"></i></a>
                <a href="{{ route('home') }}" class="btn btn--block">Continue shopping</a>
                <div class="trust">
                    <span><i class="fas fa-money-bill-wave"></i>Cash on delivery</span>
                    <span><i class="fas fa-truck-fast"></i>Delivered to your door</span>
                </div>
            </aside>
        </div>

        <div class="grid" id="empty-cart" hidden>
            <div class="empty">
                <i class="fas fa-bag-shopping"></i>
                <h3>Your bag is empty</h3>
                <p>Find something you love.</p>
                <a href="{{ route('home') }}" class="btn btn--primary">Start shopping</a>
            </div>
        </div>
    </div>

    <div class="mobile-bar" id="mobile-bar" hidden>
        <div><small>Total</small><strong id="mobile-total"></strong></div>
        <a href="{{ route('checkout') }}" class="btn btn--primary">Checkout</a>
    </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const removeUrl = @json(url('cart_item/remove'));
    const updateUrl = @json(url('cart_item/update'));
    const productUrl = @json(url('product'));
    const $ = (id) => document.getElementById(id);
    const list = $('cart-items');
    const offerUrl = @json(url('offer'));
    let items = [];
    let offers = [];

    function render() {
        // Ended offers stay visible so they can be removed, but are not counted
        const counted = items.concat(offers.filter((offer) => offer.available));
        const quantity = counted.reduce((sum, item) => sum + Number(item.quantity), 0);
        const total = counted.reduce((sum, item) => sum + item.price * item.quantity, 0);
        const empty = items.length + offers.length === 0;

        $('cart').hidden = $('mobile-bar').hidden = empty;
        $('empty-cart').hidden = !empty;
        $('bag-count').textContent = quantity + (quantity === 1 ? ' item' : ' items');
        $('quantity').textContent = quantity;
        $('subtotal').textContent = $('total').textContent = $('mobile-total').textContent = VV.money(total);

        list.innerHTML = items.map((item) => `
            <article class="item" data-id="${VV.escape(item.id)}">
                <a href="${productUrl}/${VV.escape(item.product_id)}"><img class="item__image" src="${VV.escape(item.product_image)}" alt=""></a>
                <div class="item__info">
                    <a class="item__name" href="${productUrl}/${VV.escape(item.product_id)}">${VV.escape(item.product_name)}</a>
                    <span class="item__price">${VV.money(item.price)} each</span>
                    <div class="qty qty--sm">
                        <button type="button" data-step="-1" aria-label="Decrease quantity" ${item.quantity <= 1 ? 'disabled' : ''}>−</button>
                        <output>${VV.escape(item.quantity)}</output>
                        <button type="button" data-step="1" aria-label="Increase quantity" ${item.quantity >= 99 ? 'disabled' : ''}>+</button>
                    </div>
                </div>
                <div class="item__side">
                    <span class="item__total">${VV.money(item.price * item.quantity)}</span>
                    <div class="item__actions">
                        <button type="button" data-save><i class="far fa-heart"></i> Save for later</button>
                        <button type="button" data-remove><i class="far fa-trash-can"></i> Remove</button>
                    </div>
                </div>
            </article>
        `).join('') + offers.map((offer) => `
            <article class="item" data-offer="${VV.escape(offer.id)}">
                <a href="${offerUrl}/${VV.escape(offer.slider_id)}"><img class="item__image" src="${VV.escape(offer.image)}" alt=""></a>
                <div class="item__info">
                    <a class="item__name" href="${offerUrl}/${VV.escape(offer.slider_id)}">${VV.escape(offer.name)}</a>
                    <span class="item__price">${offer.available ? 'Offer · ' + VV.money(offer.price) + ' each' : 'This offer has ended'}</span>
                    ${offer.available ? `
                        <div class="qty qty--sm">
                            <button type="button" data-step="-1" aria-label="Decrease quantity" ${offer.quantity <= 1 ? 'disabled' : ''}>−</button>
                            <output>${VV.escape(offer.quantity)}</output>
                            <button type="button" data-step="1" aria-label="Increase quantity" ${offer.quantity >= 99 ? 'disabled' : ''}>+</button>
                        </div>` : ''}
                </div>
                <div class="item__side">
                    <span class="item__total">${offer.available ? VV.money(offer.price * offer.quantity) : ''}</span>
                    <div class="item__actions">
                        <button type="button" data-save><i class="far fa-heart"></i> Save for later</button>
                        <button type="button" data-remove><i class="far fa-trash-can"></i> Remove</button>
                    </div>
                </div>
            </article>
        `).join('');
    }

    async function load() {
        const data = await VV.request(VV.urls.cartItems);
        items = data.items;
        offers = data.offers || [];
        render();
    }

    list.addEventListener('click', async (event) => {
        const button = event.target.closest('button');
        if (!button) return;
        const row = button.closest('.item');

        if (row.dataset.offer) {
            changeOffer(button, row);
            return;
        }

        const item = items.find((i) => String(i.id) === row.dataset.id);
        row.classList.add('is-busy');

        try {
            if (button.dataset.step) {
                const quantity = Number(item.quantity) + Number(button.dataset.step);
                await VV.request(updateUrl + '/' + item.id, 'POST', { quantity });
            } else {
                if (button.hasAttribute('data-save')) {
                    // The wishlist endpoint toggles, so only call it when the product is not saved yet
                    const saved = (await VV.request(VV.urls.favorites)).data || [];
                    if (!saved.some((p) => p.id == item.product_id)) {
                        await VV.request(VV.urls.toggleFavorite, 'POST', { product_id: item.product_id });
                    }
                    VV.refreshFavorites();
                }
                await VV.request(removeUrl + '/' + item.id, 'DELETE');
                VV.toast(button.hasAttribute('data-save') ? 'Moved to your wishlist' : 'Removed from your bag');
            }
            await load();
            VV.refreshCart();
        } catch (error) {
            row.classList.remove('is-busy');
            VV.fail();
        }
    });

    async function changeOffer(button, row) {
        const offer = offers.find((o) => String(o.id) === row.dataset.offer);
        row.classList.add('is-busy');

        try {
            if (button.dataset.step) {
                const quantity = Number(offer.quantity) + Number(button.dataset.step);
                await VV.request(@json(url('cart_offer/update')) + '/' + offer.id, 'POST', { quantity });
            } else {
                if (button.hasAttribute('data-save')) {
                    const saved = (await VV.request(VV.urls.favorites)).offers || [];
                    if (!saved.some((o) => o.slider_id == offer.slider_id)) {
                        await VV.request(offerUrl + '/' + offer.slider_id + '/favorite', 'POST');
                    }
                    VV.refreshFavorites();
                }
                await VV.request(@json(url('cart_offer/remove')) + '/' + offer.id, 'DELETE');
                VV.toast(button.hasAttribute('data-save') ? 'Moved to your wishlist' : 'Removed from your bag');
            }
            await load();
            VV.refreshCart();
        } catch (error) {
            row.classList.remove('is-busy');
            VV.fail();
        }
    }

    load().catch(VV.fail);
})();
</script>
@endpush
