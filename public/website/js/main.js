/* Vibe Vamp website script. Server URLs and the CSRF token come from window.VV (set in layout.blade.php). */
(function () {
    const VV = window.VV;

    VV.escape = (value) => String(value ?? '').replace(/[&<>"']/g, (c) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[c]));

    VV.money = (value) => (Number(value) || 0).toLocaleString('en-US', {
        minimumFractionDigits: 2, maximumFractionDigits: 2
    }) + ' EGP';

    VV.toast = function (message, options = {}) {
        const toast = document.createElement('div');
        toast.className = 'toast' + (options.error ? ' toast--error' : '');
        toast.textContent = message;
        if (options.link) {
            const link = document.createElement('a');
            link.href = options.link;
            link.textContent = options.linkText;
            toast.appendChild(link);
        }
        document.getElementById('toasts').appendChild(toast);
        setTimeout(() => toast.remove(), 3500);
    };

    VV.request = async function (url, method = 'GET', body) {
        const response = await fetch(url, {
            method,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': VV.csrf
            },
            body: body ? JSON.stringify(body) : undefined
        });
        if (response.status === 401) {
            window.location.href = VV.urls.login;
        }
        if (!response.ok) {
            const error = new Error('Request failed');
            error.data = await response.json().catch(() => null);
            throw error;
        }
        return response.json();
    };

    VV.fail = () => VV.toast('Something went wrong. Please try again.', { error: true });

    function setBadge(name, count) {
        document.querySelectorAll('[data-badge="' + name + '"]').forEach((badge) => {
            badge.textContent = count;
            badge.classList.toggle('is-visible', count > 0);
        });
    }

    VV.refreshCart = async function () {
        if (!VV.auth) return;
        const data = await VV.request(VV.urls.cartItems);
        setBadge('cart', data.items.concat(data.offers || []).reduce((sum, item) => sum + Number(item.quantity), 0));
    };

    function markFavorite(button, isFavorite) {
        button.classList.toggle('is-active', isFavorite);
        button.setAttribute('aria-pressed', isFavorite);
        const icon = button.querySelector('i');
        icon.classList.toggle('fas', isFavorite);
        icon.classList.toggle('far', !isFavorite);
    }

    VV.refreshFavorites = async function () {
        if (!VV.auth) return;
        const data = await VV.request(VV.urls.favorites);
        const ids = (data.data || []).map((product) => String(product.id));
        const offers = (data.offers || []).map((offer) => String(offer.slider_id));
        setBadge('wishlist', ids.length + offers.length);
        document.querySelectorAll('[data-offer-favorite]').forEach((button) => {
            markFavorite(button, offers.includes(button.dataset.offerFavorite));
        });
        document.querySelectorAll('[data-favorite]').forEach((button) => {
            markFavorite(button, ids.includes(button.dataset.favorite));
        });
    };

    VV.addToCart = async function (productId, quantity = 1) {
        if (!VV.auth) {
            window.location.href = VV.urls.login;
            return;
        }
        try {
            const data = await VV.request(VV.urls.addToCart, 'POST', { product_id: productId, quantity });
            if (data.status !== 200) return VV.fail();
            VV.toast('Added to your bag', { link: VV.urls.cart, linkText: 'View bag' });
            VV.refreshCart();
        } catch (error) {
            VV.fail();
        }
    };

    VV.toggleFavorite = async function (productId) {
        if (!VV.auth) {
            window.location.href = VV.urls.login;
            return;
        }
        try {
            const data = await VV.request(VV.urls.toggleFavorite, 'POST', { product_id: productId });
            if (data.status !== 200) return VV.fail();
            VV.toast(data.data ? 'Saved to your wishlist' : 'Removed from your wishlist');
            await VV.refreshFavorites();
            document.dispatchEvent(new CustomEvent('favorites:changed'));
        } catch (error) {
            VV.fail();
        }
    };

    // A whole offer is bagged and saved as one item
    async function offerAction(id, action, message) {
        if (!VV.auth) {
            window.location.href = VV.urls.login;
            return;
        }
        try {
            const data = await VV.request(VV.urls.offer + '/' + id + '/' + action, 'POST');
            if (data.status !== 200) return VV.toast(data.message, { error: true });
            message(data);
        } catch (error) {
            VV.fail();
        }
    }

    VV.addOffer = (id) => offerAction(id, 'bag', () => {
        VV.toast('Offer added to your bag', { link: VV.urls.cart, linkText: 'View bag' });
        VV.refreshCart();
    });

    VV.toggleFavoriteOffer = (id) => offerAction(id, 'favorite', async (data) => {
        VV.toast(data.data ? 'Saved to your wishlist' : 'Removed from your wishlist');
        await VV.refreshFavorites();
        document.dispatchEvent(new CustomEvent('favorites:changed'));
    });

    document.addEventListener('click', (event) => {
        const addOffer = event.target.closest('[data-offer-add]');
        if (addOffer) VV.addOffer(addOffer.dataset.offerAdd);

        const favoriteOffer = event.target.closest('[data-offer-favorite]');
        if (favoriteOffer) VV.toggleFavoriteOffer(favoriteOffer.dataset.offerFavorite);

        const add = event.target.closest('[data-add-to-cart]');
        if (add) {
            const input = add.dataset.quantityInput && document.querySelector(add.dataset.quantityInput);
            VV.addToCart(add.dataset.addToCart, input ? Math.max(1, parseInt(input.value, 10) || 1) : 1);
        }

        const favorite = event.target.closest('[data-favorite]');
        if (favorite) VV.toggleFavorite(favorite.dataset.favorite);

        const password = event.target.closest('[data-toggle-password]');
        if (password) {
            const input = password.parentElement.querySelector('input');
            input.type = input.type === 'password' ? 'text' : 'password';
            password.querySelector('i').classList.toggle('fa-eye-slash');
        }

        // Dropdowns also work by tap
        const trigger = event.target.closest('[data-dropdown]');
        document.querySelectorAll('.has-dropdown').forEach((item) => {
            if (trigger && item === trigger.parentElement) {
                const open = item.classList.toggle('is-open');
                trigger.setAttribute('aria-expanded', open);
            } else {
                item.classList.remove('is-open');
            }
        });
    });

    // Notifications open in a panel under the bell. The newest one already seen is remembered in the browser.
    const bell = document.querySelector('.notify__btn');
    if (bell) {
        const panel = document.querySelector('.notify__panel');
        const count = document.querySelector('[data-notify-count]');
        const notes = Array.from(panel.querySelectorAll('[data-id]'));
        let seen = 0;
        try { seen = Number(localStorage.getItem('vv-notify-seen')) || 0; } catch (e) {}

        const unread = notes.filter((note) => Number(note.dataset.id) > seen);
        unread.forEach((note) => note.classList.add('is-new'));
        count.textContent = unread.length;
        count.classList.toggle('is-visible', unread.length > 0);

        const show = (open) => {
            panel.hidden = !open;
            bell.setAttribute('aria-expanded', open);
            if (open && notes.length) {
                count.classList.remove('is-visible');
                try { localStorage.setItem('vv-notify-seen', Math.max(...notes.map((note) => Number(note.dataset.id)))); } catch (e) {}
            }
        };
        bell.addEventListener('click', () => show(panel.hidden));
        document.addEventListener('click', (event) => {
            if (!event.target.closest('.notify')) show(false);
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !panel.hidden) {
                show(false);
                bell.focus();
            }
        });
    }

    const toggle = document.querySelector('.header__toggle');
    const nav = document.querySelector('.nav');
    toggle.addEventListener('click', () => {
        toggle.setAttribute('aria-expanded', nav.classList.toggle('is-open'));
    });
    nav.addEventListener('click', (event) => {
        if (event.target.closest('a')) nav.classList.remove('is-open');
    });

    document.querySelectorAll('[data-slider]').forEach((slider) => {
        const slides = slider.querySelectorAll('.hero__slide');
        const dots = slider.querySelectorAll('.hero__dot');
        if (slides.length < 2) return;

        let current = 0;
        let timer;
        const show = (index) => {
            current = (index + slides.length) % slides.length;
            slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
            dots.forEach((dot, i) => dot.classList.toggle('is-active', i === current));
            clearTimeout(timer);
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                timer = setTimeout(() => show(current + 1), 5000);
            }
        };

        slider.querySelector('.hero__nav--prev').addEventListener('click', () => show(current - 1));
        slider.querySelector('.hero__nav--next').addEventListener('click', () => show(current + 1));
        dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));

        let startX = null;
        slider.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
        slider.addEventListener('touchend', (e) => {
            const delta = e.changedTouches[0].clientX - startX;
            if (Math.abs(delta) > 40) show(current + (delta < 0 ? 1 : -1));
        });
        show(0);
    });

    // Message carried over from the previous page (for example after placing an order)
    const flash = sessionStorage.getItem('vv-flash');
    if (flash) {
        sessionStorage.removeItem('vv-flash');
        VV.toast(flash);
    }

    VV.refreshCart().catch(() => {});
    VV.refreshFavorites().catch(() => {});
})();
