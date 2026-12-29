{{-- Bag and checkout in one side panel. Behaviour is in public/website/js/bag.js. --}}
@php
    $governorates = App\Models\Governorate::latest()->get();
@endphp
<dialog class="bag" id="bag" data-step="bag" aria-labelledby="bag-title">
    <header class="bag__header">
        <button type="button" class="bag__icon bag__back" data-bag-back aria-label="Back to your bag"><i class="fas fa-arrow-left"></i></button>
        <h2 class="bag__title"><i class="fas fa-bag-shopping" aria-hidden="true"></i> <span id="bag-title">Your bag</span></h2>
        <button type="button" class="bag__icon bag__close" data-bag-close aria-label="Close"><i class="fas fa-xmark"></i></button>
    </header>

    <div class="bag__body" id="bag-body">
        <section class="bag__view" data-view="bag" aria-label="Items in your bag">
            <div id="bag-items"></div>
            <div class="bag__empty" id="bag-empty" hidden>
                <i class="fas fa-bag-shopping"></i>
                <h3>Your bag is empty</h3>
                <p>Find something you love.</p>
                <button type="button" class="btn btn--primary" data-bag-close>Continue shopping</button>
            </div>
        </section>

        <section class="bag__view" data-view="checkout">
            <div class="bag__section">
                <div class="box__title">
                    <h3><b class="co-num">1</b> Delivery address</h3>
                    <button type="button" class="btn btn--outline btn--sm" id="toggle-address" aria-expanded="false"><i class="fas fa-plus"></i> New</button>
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
            </div>

            <div class="bag__section">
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
            </div>

            <div class="bag__section co-summary">
                <div class="coupon">
                    <input id="coupon-code" class="form__input" placeholder="Coupon code" aria-label="Coupon code">
                    <button type="button" class="btn btn--outline btn--sm" id="apply-coupon">Apply</button>
                </div>
                <small id="coupon-msg" role="status"></small>

                <div class="summary__row"><span>Subtotal</span><span id="checkout-subtotal"></span></div>
                <div class="summary__row co-rows__discount" id="discount-row" hidden><span>Discount</span><span id="checkout-discount"></span></div>
                <div class="summary__row" id="shipping-row" hidden><span>Delivery</span><span id="checkout-shipping"></span></div>
                <div class="summary__row summary__row--total co-total"><span>Total</span><span id="checkout-total"></span></div>

                <div class="co-eta" id="days-row" hidden>
                    <i class="fas fa-truck-fast"></i>
                    <div><small>Estimated delivery</small><strong id="checkout-days"></strong></div>
                </div>
                <p class="co-note" id="checkout-note" hidden></p>
            </div>
        </section>

        <section class="bag__view" data-view="done">
            <div class="done">
                <i class="fas fa-check"></i>
                <h2>Thank you for your order!</h2>
                <p>We have received it. You can follow its status in your account.</p>
                <div>
                    <a href="{{ route('profile') }}#orders" class="btn btn--primary">View my orders</a>
                    <button type="button" class="btn btn--outline" data-bag-close>Continue shopping</button>
                </div>
            </div>
        </section>
    </div>

    <footer class="bag__footer" id="bag-footer" hidden>
        <button type="button" class="btn btn--primary btn--block bag__action" id="bag-action">
            <span id="bag-action-label">Complete order</span>
            <span aria-hidden="true">•</span>
            <strong id="bag-action-total"></strong>
        </button>
    </footer>
</dialog>

<script>
    window.VVBag = {
        // Delivery cost is shown only when the order can store it. The server prices it again.
        chargesDelivery: @json(\App\Models\UserPurchase::ensureShipping()),
        urls: {
            product: @json(url('product')),
            offer: @json(url('offer')),
            updateItem: @json(url('cart_item/update')),
            removeItem: @json(url('cart_item/remove')),
            updateOffer: @json(url('cart_offer/update')),
            removeOffer: @json(url('cart_offer/remove')),
            addresses: @json(route('user.addresses')),
            saveAddress: @json(route('user.address.store')),
            cities: @json(url('cities')),
            verifyCoupon: @json(route('verify_coupon')),
            createOrder: @json(route('create_order'))
        }
    };
</script>
