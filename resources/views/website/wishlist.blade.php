@extends('website.layout')

@section('title', 'Wishlist')

@section('content')
<main>
    <div class="page-header">
        <div class="container">
            <h1>Your wishlist</h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span>/</span><span>Wishlist</span>
            </nav>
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

    async function load() {
        const data = await VV.request(VV.urls.favorites);
        const products = data.status === 200 ? data.data : [];
        document.getElementById('empty-wishlist').hidden = products.length > 0;
        document.getElementById('wishlist-items').innerHTML = products.map((p) => `
            <article class="card">
                <div class="card__media">
                    <a href="${productUrl}/${VV.escape(p.id)}" tabindex="-1">
                        <img src="${VV.escape(p.clean_image_link_1 || (p.images_urls || [])[0])}" alt="${VV.escape(p.name_en)}">
                    </a>
                    <button type="button" class="icon-btn card__fav is-active" data-favorite="${VV.escape(p.id)}" aria-label="Remove from wishlist">
                        <i class="fas fa-heart"></i>
                    </button>
                </div>
                <div class="card__body">
                    <a href="${productUrl}/${VV.escape(p.id)}"><h3 class="card__title">${VV.escape(p.name_en)}</h3></a>
                    <div class="card__price">${VV.money(p.price)}</div>
                </div>
                <button type="button" class="btn btn--outline btn--sm btn--block" data-add-to-cart="${VV.escape(p.id)}">Add to bag</button>
            </article>
        `).join('');
    }

    document.addEventListener('favorites:changed', () => load().catch(VV.fail));
    load().catch(VV.fail);
})();
</script>
@endpush
