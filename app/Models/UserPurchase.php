<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPurchase extends Model
{
    use HasFactory;
     protected $guarded  = [];

     protected $appends = ['delivery_date'];

    // Kept out of the mobile API responses, which keep their shape
    protected $hidden = ['shipping_price', 'stock_taken'];

    public static function hasShipping()
    {
        return \Illuminate\Support\Facades\Schema::hasColumn('user_purchases', 'shipping_price');
    }

    // Adds the delivery column when the "Update database" button has not been pressed, so checkout can
    // charge delivery. The same change as the add_shipping_to_orders migration; safe to run again.
    public static function ensureShipping()
    {
        if (static::hasShipping()) {
            return true;
        }

        try {
            \Illuminate\Support\Facades\Schema::table('user_purchases', function ($table) {
                $table->decimal('shipping_price', 10, 2)->default(0);
            });
        } catch (\Throwable $e) {
            report($e);
        }

        return static::hasShipping();
    }

    // Only orders marked stock_taken give pieces back when they are edited or deleted: older orders never took any.
    // Adds the column when missing, like ensureShipping().
    public static function ensureStockTaken()
    {
        $has = function () {
            return \Illuminate\Support\Facades\Schema::hasColumn('user_purchases', 'stock_taken');
        };

        if ($has()) {
            return true;
        }

        try {
            \Illuminate\Support\Facades\Schema::table('user_purchases', function ($table) {
                $table->boolean('stock_taken')->default(false);
            });
        } catch (\Throwable $e) {
            report($e);
        }

        return $has();
    }

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function details()
    {
        return $this->hasMany(UserPurchaseDetail::class,'user_purchase_id');
    }


    public function coupon()
    {
        return $this->belongsTo(Coupon::class,'coupon_id');
    }

    public function address()
    {
        return $this->belongsTo(UserAddress::class,'user_address_id');
    }

    public function getDeliveryDateAttribute()
    {
        // ✅ تأكد من وجود علاقة العنوان والمدينة
        return optional(optional($this->address)->city)->delivery_days;
    }
}
