<?php

namespace App\Http\Controllers\Concerns;

// Shared by the website checkout and the mobile API
trait OfferOrderLines
{
    // Turns bagged offers into order lines. The offer price is shared between its products in proportion to
    // their normal prices; the last line takes the rounding difference so the lines add up exactly.
    protected function offerOrderLines($cartOffers)
    {
        $lines = [];

        foreach ($cartOffers as $cartOffer) {
            $products = $cartOffer->slider->products->values();
            $price = $cartOffer->slider->bagPrice();
            $normal = $products->sum(function ($product) {
                return (float) $product->price;
            });
            $left = $price;

            foreach ($products as $index => $product) {
                $share = $index === $products->count() - 1 ? round($left, 2)
                    : round($normal > 0 ? $price * (float) $product->price / $normal : $price / $products->count(), 2);
                $left -= $share;

                $lines[] = [
                    'product' => $product,
                    'slider_id' => $cartOffer->slider_id,
                    'quantity' => $cartOffer->quantity,
                    'price' => $share,
                ];
            }
        }

        return $lines;
    }
}
