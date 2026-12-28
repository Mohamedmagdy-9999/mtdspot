@extends('website.layout')

@section('title', 'Your bag')

@section('content')
<main>
    <div class="page-header">
        <div class="container">
            <h1>Your bag</h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span>/</span><span>Bag</span>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="split" id="cart" hidden>
            <div id="cart-items"></div>
            <aside class="panel summary">
                <h3>Order summary</h3>
                <div class="summary__row"><span>Subtotal</span><span id="subtotal"></span></div>
                <div class="summary__row summary__row--total"><span>Total</span><span id="total"></span></div>
                <a href="{{ route('checkout') }}" class="btn btn--primary btn--block" style="margin-top: 1.25rem;">Checkout <i class="fas fa-arrow-right"></i></a>
                <a href="{{ route('home') }}" class="btn btn--block">Continue shopping</a>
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
</main>
@endsection

@push('scripts')
<script>
(function () {
    const removeUrl = @json(url('cart_item/remove'));
    const list = document.getElementById('cart-items');

    async function load() {
        const data = await VV.request(VV.urls.cartItems);
        const items = data.items;
        document.getElementById('cart').hidden = items.length === 0;
        document.getElementById('empty-cart').hidden = items.length > 0;

        list.innerHTML = items.map((item) => `
            <div class="line">
                <img src="${VV.escape(item.product_image)}" alt="">
                <div class="line__info">
                    <strong>${VV.escape(item.product_name)}</strong>
                    <span>${VV.money(item.price)} × ${VV.escape(item.quantity)}</span>
                </div>
                <div class="line__total">${VV.money(item.price * item.quantity)}</div>
                <button type="button" class="icon-btn" data-remove="${VV.escape(item.id)}" aria-label="Remove item">
                    <i class="far fa-trash-can"></i>
                </button>
            </div>
        `).join('');

        const total = items.reduce((sum, item) => sum + item.price * item.quantity, 0);
        document.getElementById('subtotal').textContent = VV.money(total);
        document.getElementById('total').textContent = VV.money(total);
    }

    list.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-remove]');
        if (!button) return;
        button.disabled = true;
        try {
            await VV.request(removeUrl + '/' + button.dataset.remove, 'DELETE');
            VV.toast('Removed from your bag');
            await load();
            VV.refreshCart();
        } catch (error) {
            button.disabled = false;
            VV.fail();
        }
    });

    load().catch(VV.fail);
})();
</script>
@endpush
