@extends('website.layout')

@section('title', 'Wishlist')

@section('content')
<main>
    <div class="container shop-head">
        <div class="shop-head__row">
            <div>
                <h1>Your wishlist</h1>
                <p id="wish-count">Loading your wishlist…</p>
            </div>
            <button type="button" class="btn btn--primary" id="add-all" hidden><i class="fas fa-bag-shopping"></i> Add all to bag</button>
        </div>
    </div>

    <div class="container">
        <div id="wishlist-items" class="grid grid--products"></div>
        <div class="grid" id="empty-wishlist" hidden>
            <div class="empty">
                <i class="far fa-heart"></i>
                <h3>Your wishlist is empty</h3>
                <p>Tap the heart on a product to save it here.</p>
                <a href="{{ route('home') }}" class="btn btn--primary">Browse products</a>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const productUrl = @json(url('product'));
    const $ = (id) => document.getElementById(id);
    const offerUrl = @json(url('offer'));
    let products = [];
    let offers = [];

    async function load() {
        const data = await VV.request(VV.urls.favorites);
        products = data.status === 200 ? data.data : [];
        offers = data.offers || [];
        const count = products.length + offers.length;
        $('empty-wishlist').hidden = count > 0;
        $('add-all').hidden = count < 2;
        $('wish-count').textContent = count + (count === 1 ? ' saved item' : ' saved items');
        $('wishlist-items').innerHTML = offers.map((offer) => `
            <article class="card">
                <div class="card__media wish__media">
                    <a href="${offerUrl}/${VV.escape(offer.slider_id)}" tabindex="-1">
                        <img src="${VV.escape(offer.image)}" alt="${VV.escape(offer.name)}">
                    </a>
                    <button type="button" class="icon-btn card__fav is-active" data-offer-favorite="${VV.escape(offer.slider_id)}" aria-label="Remove from wishlist">
                        <i class="fas fa-heart"></i>
                    </button>
                    ${offer.available ? `<button type="button" class="btn btn--sm wish__add" data-offer-add="${VV.escape(offer.slider_id)}"><i class="fas fa-bag-shopping"></i> Add to bag</button>` : ''}
                </div>
                <div class="card__body">
                    <a href="${offerUrl}/${VV.escape(offer.slider_id)}"><h3 class="card__title">${VV.escape(offer.name)}</h3></a>
                    <div class="wish__price">${offer.available ? 'Offer · ' + VV.money(offer.price) : 'This offer has ended'}</div>
                </div>
            </article>
        `).join('') + products.map((p) => `
            <article class="card">
                <div class="card__media wish__media">
                    <a href="${productUrl}/${VV.escape(p.id)}" tabindex="-1">
                        <img src="${VV.escape(p.clean_image_link_1 || (p.images_urls || [])[0])}" alt="${VV.escape(p.name_en)}">
                    </a>
                    <button type="button" class="icon-btn card__fav is-active" data-favorite="${VV.escape(p.id)}" aria-label="Remove from wishlist">
                        <i class="fas fa-heart"></i>
                    </button>
                    <button type="button" class="btn btn--sm wish__add" data-add-to-cart="${VV.escape(p.id)}"><i class="fas fa-bag-shopping"></i> Add to bag</button>
                </div>
                <div class="card__body">
                    <a href="${productUrl}/${VV.escape(p.id)}"><h3 class="card__title">${VV.escape(p.name_en)}</h3></a>
                    <div class="wish__price">${VV.money(p.price)}</div>
                </div>
            </article>
        `).join('');
    }

    $('add-all').addEventListener('click', async function () {
        this.disabled = true;
        try {
            for (const product of products) {
                await VV.request(VV.urls.addToCart, 'POST', { product_id: product.id, quantity: 1 });
            }
            for (const offer of offers.filter((o) => o.available)) {
                await VV.request(offerUrl + '/' + offer.slider_id + '/bag', 'POST');
            }
            VV.toast('Everything is in your bag', { link: VV.urls.cart, linkText: 'View bag' });
            await VV.refreshCart();
        } catch (error) {
            VV.fail();
        }
        this.disabled = false;
    });

    document.addEventListener('favorites:changed', () => load().catch(VV.fail));
    load().catch(VV.fail);
})();
</script>
@endpush
