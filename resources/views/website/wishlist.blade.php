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
    let products = [];

    async function load() {
        const data = await VV.request(VV.urls.favorites);
        products = data.status === 200 ? data.data : [];
        $('empty-wishlist').hidden = products.length > 0;
        $('add-all').hidden = products.length < 2;
        $('wish-count').textContent = products.length + (products.length === 1 ? ' saved product' : ' saved products');
        $('wishlist-items').innerHTML = products.map((p) => `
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
