<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPurchaseDetail extends Model
{
    use HasFactory;

    protected $guarded  = [];

    // slider_id and returned_quantity are for the admin order page only, so API responses keep their shape
    protected $hidden = ['product','color','slider_id','slider','returned_quantity'];
    protected $appends = ['product_name','product_images_url','color_name','product_code','product_stock'];
    public static function canReturn()
    {
        return \Illuminate\Support\Facades\Schema::hasColumn('user_purchase_details', 'returned_quantity');
    }

    // The offer this line was bought in, if any
    public function slider()
    {
        return $this->belongsTo(Slider::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }

    public function getProductNameAttribute()
    {
        return $this->product ? $this->product->name_ar : null;
    }

    public function getProductCodeAttribute()
    {
        return $this->product ? $this->product->light_bulb_type : null;
    }

    public function getProductStockAttribute()
    {
        return $this->product ? $this->product->stock : null;
    }

     public function color()
    {
        return $this->belongsTo(Color::class,'color_id');
    }

    public function getColorNameAttribute()
    {
        return $this->color ? $this->color->name : null;
    }

    public function getProductImagesUrlAttribute()
    {
        return $this->product ? $this->product->images_urls : null;
    }

    public function category()
    {
        return $this->belongsTo(Category::class,'category_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class,'supplier_id');
    }

    public function userPurchase()
    {
        return $this->belongsTo(UserPurchase::class, 'user_purchase_id');
    }
}
