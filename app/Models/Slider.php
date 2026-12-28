<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Slider extends Model
{
    use HasFactory;
    protected $guarded =[];
    protected $hidden = ['created_at', 'updated_at', 'image','text'];
    protected $appends = ['image_url'];
    protected $casts = ['expire_date' => 'datetime:Y-m-d H:i:s', 'is_active' => 'boolean'];

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('sliders/' . $this->image);
        }
        return null;
    }
    public function products()
    {
        return $this->belongsToMany(Product::class, 'slider_products');
    }

    // Offers customers can see: not stopped and not expired
    public function scopeLive($query)
    {
        // Until the database is updated no offer can be stopped or expired, so show them all
        if (!static::hasOfferColumns()) {
            return $query;
        }

        return $query->where('is_active', true)->where(function ($q) {
            $q->whereNull('expire_date')->orWhere('expire_date', '>', now());
        });
    }

    public static function hasOfferColumns()
    {
        return Schema::hasColumn('sliders', 'is_active') && Schema::hasColumn('sliders', 'expire_date');
    }

    // The tables that let a whole offer be bagged, saved and ordered
    public static function hasShopTables()
    {
        return Schema::hasTable('cart_offers') && Schema::hasTable('favorite_offers')
            && Schema::hasColumn('user_purchase_details', 'slider_id');
    }

    // What one offer costs: its own price, or the items added up when it has none
    public function bagPrice()
    {
        return round((float) ($this->price ?: $this->products->sum(function ($product) {
            return (float) $product->price;
        })), 2);
    }

    // Stopped, expired and empty offers cannot be bought
    public function isAvailable()
    {
        return $this->is_active && !$this->isExpired() && $this->products->isNotEmpty();
    }

    public function isExpired()
    {
        return $this->expire_date !== null && $this->expire_date->isPast();
    }
}
