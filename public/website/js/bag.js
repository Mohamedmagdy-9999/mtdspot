/* Bag and checkout side panel. Needs main.js (window.VV) and partials/bag-drawer.blade.php (window.VVBag). */
(function () {
    const VV = window.VV;
    const config = window.VVBag;
    const urls = config && config.urls;
    const $ = (id) => document.getElementById(id);
    const drawer = $('bag');
    if (!drawer) return;

    const list = $('bag-items');
    const form = $('address-form');
    const action = $('bag-action');
    const toasts = $('toasts');
    let items = [];
    let offers = [];
    let shippingByAddress = {};
    let daysByAddress = {};
    let appliedCoupon = null;
    let loaded = false;
    let busy = false;

    // Ended offers can be removed but are not counted or ordered
    const openOffers = () => offers.filter((offer) => offer.available);
    const lines = () => items.concat(openOffers());
    const sum = (rows) => rows.reduce((total, row) => total + row.price * row.quantity, 0);

    function totals() {
        const subtotal = sum(lines());
        const discount = appliedCoupon ? subtotal * 0.1 : 0;
        const selected = document.querySelector('input[name="address_id"]:checked');
        const shipping = selected && step() === 'checkout' ? shippingByAddress[selected.value] || 0 : 0;
        return { subtotal, discount, shipping, selected, total: subtotal - discount + shipping };
    }

    const step = () => drawer.dataset.step;

    function setStep(name) {
        drawer.dataset.step = name;
        $('bag-body').scrollTop = 0;
        update();
    }

    // Everything outside the item list: title, sums and the button at the bottom
    function update() {
        const count = lines().reduce((total, row) => total + Number(row.quantity), 0);
        const { subtotal, discount, shipping, selected, total } = totals();

        $('bag-title').textContent = step() === 'checkout' ? 'Checkout'
            : step() === 'done' ? 'Order placed'
            : loaded ? count + (count === 1 ? ' item' : ' items') : 'Your bag';
        $('bag-empty').hidden = !loaded || items.length + offers.length > 0;
        $('bag-footer').hidden = step() === 'done' || !count;
        $('bag-action-label').textContent = step() === 'checkout' ? 'Place order' : 'Complete order';
        $('bag-action-total').textContent = VV.money(total);
        action.disabled = busy || !loaded;

        $('checkout-subtotal').textContent = VV.money(subtotal);
        $('discount-row').hidden = discount === 0;
        $('checkout-discount').textContent = '−' + VV.money(discount);
        $('shipping-row').hidden = !config.chargesDelivery;
        $('checkout-shipping').textContent = !selected ? 'Choose an address' : (shipping ? VV.money(shipping) : 'Free');
        $('checkout-total').textContent = VV.money(total);

        const days = selected ? daysByAddress[selected.value] || '' : '';
        $('days-row').hidden = !days;
        $('checkout-days').textContent = days;

        // Cash is collected on delivery, so say how much to have ready
        const cash = document.querySelector('input[name="status"]:checked').value === '0';
        $('checkout-note').hidden = !cash || !selected || !count;
        $('checkout-note').textContent = 'You pay ' + VV.money(total) + ' in cash when your order arrives.';
    }

    function row(item, isOffer) {
        const name = isOffer ? item.name : item.product_name;
        const link = isOffer ? urls.offer + '/' + item.slider_id : urls.product + '/' + item.product_id;
        const available = !isOffer || item.available;

        return `
            <article class="bag-item" data-id="${VV.escape(item.id)}" ${isOffer ? 'data-offer' : ''}>
                <a href="${VV.escape(link)}"><img class="bag-item__image" src="${VV.escape(isOffer ? item.image : item.product_image)}" alt=""></a>
                <div class="bag-item__info">
                    <a class="bag-item__name" href="${VV.escape(link)}">${VV.escape(name)}</a>
                    <span class="bag-item__total">${available ? (isOffer ? 'Offer total ' : 'Total ') + VV.money(item.price * item.quantity) : 'This offer has ended'}</span>
                    <div class="bag-item__controls">
                        ${available ? `
                            <div class="bag-qty">
                                <button type="button" data-change="-1" aria-label="Decrease quantity" ${item.quantity <= 1 ? 'disabled' : ''}>−</button>
                                <output>${VV.escape(item.quantity)}</output>
                                <button type="button" data-change="1" aria-label="Increase quantity" ${item.quantity >= 99 ? 'disabled' : ''}>+</button>
                            </div>` : ''}
                        <button type="button" class="bag-item__link" data-remove>Remove</button>
                        <button type="button" class="bag-item__link" data-save>Save for later</button>
                    </div>
                </div>
            </article>`;
    }

    async function load() {
        const data = await VV.request(VV.urls.cartItems);
        items = data.items || [];
        offers = data.offers || [];
        loaded = true;
        list.innerHTML = items.map((item) => row(item, false)).join('') + offers.map((offer) => row(offer, true)).join('');
        if (step() === 'checkout' && !lines().length) setStep('bag');
        update();
    }

    list.addEventListener('click', async (event) => {
        const button = event.target.closest('button');
        if (!button || busy) return;
        const element = button.closest('.bag-item');
        const isOffer = element.hasAttribute('data-offer');
        const item = (isOffer ? offers : items).find((i) => String(i.id) === element.dataset.id);

        busy = true;
        element.classList.add('is-busy');
        update();

        try {
            if (button.dataset.change) {
                const quantity = Number(item.quantity) + Number(button.dataset.change);
                await VV.request((isOffer ? urls.updateOffer : urls.updateItem) + '/' + item.id, 'POST', { quantity });
            } else {
                const save = button.hasAttribute('data-save');
                if (save) {
                    // The wishlist endpoints toggle, so only call them when it is not saved yet
                    const favorites = await VV.request(VV.urls.favorites);
                    if (isOffer) {
                        if (!(favorites.offers || []).some((o) => o.slider_id == item.slider_id)) {
                            await VV.request(urls.offer + '/' + item.slider_id + '/favorite', 'POST');
                        }
                    } else if (!(favorites.data || []).some((p) => p.id == item.product_id)) {
                        await VV.request(VV.urls.toggleFavorite, 'POST', { product_id: item.product_id });
                    }
                    VV.refreshFavorites();
                }
                await VV.request((isOffer ? urls.removeOffer : urls.removeItem) + '/' + item.id, 'DELETE');
                VV.toast(save ? 'Moved to your wishlist' : 'Removed from your bag');
            }
            await load();
            VV.refreshCart();
        } catch (error) {
            element.classList.remove('is-busy');
            VV.fail();
        }
        busy = false;
        update();
    });

    // The admin types delivery days as free text: a bare number or range gets the word "days"
    function deliveryTime(city) {
        const days = String((city && city.delivery_days) || '').trim();
        if (!/^\d+(\s*-\s*\d+)?$/.test(days)) return days;
        return days + (days === '1' ? ' day' : ' days');
    }

    async function loadAddresses(selectId) {
        const checked = document.querySelector('input[name="address_id"]:checked');
        const keep = selectId || (checked && checked.value);
        const data = await VV.request(urls.addresses);
        const addresses = data.data || [];
        const chosen = addresses.some((a) => a.id == keep) ? keep : addresses.length && addresses[0].id;

        daysByAddress = Object.fromEntries(addresses.map((a) => [a.id, deliveryTime(a.city)]));
        shippingByAddress = config.chargesDelivery
            ? Object.fromEntries(addresses.map((a) => [a.id, Number(a.city && a.city.shipping_price) || 0]))
            : {};

        $('addresses-list').innerHTML = addresses.map((a) => {
            const price = shippingByAddress[a.id];
            const time = daysByAddress[a.id];
            return `
            <label class="choice co-address">
                <i class="fas fa-house"></i>
                <div class="co-address__body">
                    <strong>${VV.escape((a.city && a.city.name_en) || a.city_name || 'Shipping address')}</strong>
                    <span dir="auto">${VV.escape(a.address)}</span>
                    <span>Building ${VV.escape(a.building_no)} · Floor ${VV.escape(a.floor_no)} · Flat ${VV.escape(a.flat_no)}</span>
                    ${a.phone ? `<span><i class="fas fa-phone"></i> ${VV.escape(a.phone)}</span>` : ''}
                    <span class="co-tags">
                        ${config.chargesDelivery ? `<span class="co-tag co-tag--price">${price ? 'Delivery ' + VV.money(price) : 'Free delivery'}</span>` : ''}
                        ${time ? `<span class="co-tag"><i class="far fa-clock"></i> ${VV.escape(time)}</span>` : ''}
                    </span>
                </div>
                <input type="radio" name="address_id" value="${VV.escape(a.id)}" ${a.id == chosen ? 'checked' : ''}>
            </label>`;
        }).join('');

        // With no saved address, show the form straight away
        if (!addresses.length) showForm(true);
        update();
    }

    function showForm(show) {
        form.hidden = !show;
        $('toggle-address').setAttribute('aria-expanded', show);
    }

    $('toggle-address').addEventListener('click', () => showForm(form.hidden));
    $('addresses-list').addEventListener('change', update);
    document.querySelectorAll('input[name="status"]').forEach((input) => input.addEventListener('change', update));

    $('governorate_id').addEventListener('change', async function () {
        const city = $('city_id');
        city.length = 1;
        if (!this.value) return;
        try {
            const cities = await VV.request(urls.cities + '/' + this.value);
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
            const res = await VV.request(urls.saveAddress, 'POST', Object.fromEntries(new FormData(form)));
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
            const res = await VV.request(urls.verifyCoupon, 'POST', { code });
            const ok = res.status === 200;
            appliedCoupon = ok ? code : null;
            $('coupon-msg').textContent = ok ? 'Coupon applied' : res.message;
            $('coupon-msg').classList.toggle('is-ok', ok);
            update();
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

        busy = true;
        update();
        $('bag-action-label').textContent = 'Placing your order…';

        try {
            const productsSubtotal = sum(items);
            const res = await VV.request(urls.createOrder, 'POST', {
                // Products only: the server prices the offers and the delivery and adds them
                total: productsSubtotal,
                total_after_coupon: productsSubtotal * (appliedCoupon ? 0.9 : 1),
                offers: openOffers().map((offer) => offer.id),
                status: document.querySelector('input[name="status"]:checked').value,
                service: 0,
                code: appliedCoupon,
                payment_referrence: 'ref_' + Date.now(),
                user_address_id: address.value,
                items: items.map((item) => ({
                    product_id: item.product_id,
                    price: item.price,
                    quantity: item.quantity,
                    color_id: item.color_id ?? null
                }))
            });
            busy = false;
            if (res.status === 200) {
                items = [];
                offers = [];
                list.innerHTML = '';
                appliedCoupon = null;
                $('coupon-code').value = $('coupon-msg').textContent = '';
                setStep('done');
                VV.refreshCart();
                return;
            }
            res.status === 400 ? VV.toast(res.message, { error: true }) : VV.fail();
            await load();
        } catch (error) {
            VV.fail();
        }
        busy = false;
        update();
    }

    action.addEventListener('click', () => {
        if (step() === 'checkout') return placeOrder();
        setStep('checkout');
        loadAddresses().catch(VV.fail);
    });

    async function open(name = 'bag') {
        if (!drawer.open) {
            drawer.showModal();
            // Messages must sit inside the open dialog to be seen above it
            drawer.appendChild(toasts);
            document.body.classList.add('has-bag');
        }
        setStep('bag');
        try {
            await load();
            if (name === 'checkout' && lines().length) action.click();
        } catch (error) {
            VV.fail();
        }
    }

    drawer.addEventListener('close', () => {
        document.body.appendChild(toasts);
        document.body.classList.remove('has-bag');
    });
    // A click on the dark area closes the panel
    drawer.addEventListener('click', (event) => {
        if (event.target === drawer || event.target.closest('[data-bag-close]')) drawer.close();
        if (event.target.closest('[data-bag-back]')) setStep('bag');
    });
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a');
        if (link && link.href === VV.urls.cart) {
            event.preventDefault();
            open();
        }
    });

    // /user_cart and /checkout lead here
    const params = new URLSearchParams(window.location.search);
    if (params.has('bag')) {
        const name = params.get('bag');
        params.delete('bag');
        history.replaceState(null, '', window.location.pathname + (params.toString() ? '?' + params : ''));
        open(name);
    }
})();
