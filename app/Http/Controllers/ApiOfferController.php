<?php

namespace App\Http\Controllers;

use App\Models\CartOffer;
use App\Models\FavoriteOffer;
use App\Models\Slider;
use Illuminate\Http\Request;

// A whole offer as one bag or wishlist item, for the mobile app
class ApiOfferController extends Controller
{
    public function cart()
    {
        return $this->reply($this->offers(CartOffer::class)->map(function ($item) {
            return $this->offerData($item->slider) + ['id' => $item->id, 'quantity' => (int) $item->quantity];
        })->values());
    }

    // Sets the quantity, the same as add_to_cart does for products
    public function addToCart(Request $request)
    {
        $data = $request->validate([
            'slider_id' => 'required|integer',
            'quantity' => 'required|integer|min:1|max:99',
        ]);
        abort_unless(Slider::hasShopTables(), 404);
        $slider = Slider::with('products')->findOrFail($data['slider_id']);

        if (!$slider->isAvailable()) {
            return $this->reply([], 400, 'This offer has ended');
        }

        CartOffer::updateOrCreate(
            ['user_id' => auth('api')->id(), 'slider_id' => $slider->id],
            ['quantity' => $data['quantity']]
        );

        return $this->reply([]);
    }

    public function removeFromCart($id)
    {
        abort_unless(Slider::hasShopTables(), 404);
        CartOffer::where('user_id', auth('api')->id())->findOrFail($id)->delete();

        return $this->reply([]);
    }

    public function favorites()
    {
        return $this->reply($this->offers(FavoriteOffer::class)->map(function ($item) {
            return $this->offerData($item->slider);
        })->values());
    }

    public function toggleFavorite($id)
    {
        abort_unless(Slider::hasShopTables(), 404);
        $slider = Slider::findOrFail($id);
        $favorite = FavoriteOffer::where('user_id', auth('api')->id())->where('slider_id', $slider->id)->first();
        $favorite ? $favorite->delete() : FavoriteOffer::create(['user_id' => auth('api')->id(), 'slider_id' => $slider->id]);

        return $this->reply(!$favorite);
    }

    // The signed-in user's bagged or saved offers. Deleted offers are left out.
    private function offers($model)
    {
        if (!Slider::hasShopTables()) {
            return collect();
        }

        return $model::with('slider.products')->has('slider')->where('user_id', auth('api')->id())->latest()->get();
    }

    private function offerData(Slider $slider)
    {
        return [
            'slider_id' => $slider->id,
            'name_ar' => $slider->name_ar,
            'name_en' => $slider->name_en,
            'image_url' => $slider->image_url,
            'price' => $slider->bagPrice(),
            'available' => $slider->isAvailable(),
        ];
    }

    private function reply($data, $status = 200, $message = 'success')
    {
        return response()->json(['message' => $message, 'status' => $status, 'data' => $data]);
    }
}
