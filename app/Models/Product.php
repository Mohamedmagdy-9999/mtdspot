<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
     protected $guarded=[];

     protected $appends = ['images_urls', 'category_name', 'supplier_name', 'colors_names','is_favorite','ratings_summary','average_rating','clean_image_link_1','clean_image_link_2','clean_image_link_3','clean_image_link_4'];


    protected $hidden = ['category_id', 'supplier_id', 'images','created_at','updated_at','category','supplier','colors'];

    // Takes the ordered pieces ([product id => quantity]) out of stock. Call inside a transaction and roll it back
    // when this returns [product, pieces left]; null means everything was taken. An empty stock is not tracked.
    // Check and subtraction are one UPDATE, so two orders at the same moment cannot both get the last piece.
    public static function takeStock(array $needed)
    {
        // Always in the same order, so two orders cannot block each other
        ksort($needed);

        foreach ($needed as $id => $quantity) {
            $product = static::find($id);
            $quantity = (int) $quantity;

            if (!$product || !is_numeric($product->stock) || $quantity < 1) {
                continue;
            }

            $taken = \DB::table('products')->where('id', $id)
                ->whereRaw('CAST(stock AS SIGNED) >= ?', [$quantity])
                ->update(['stock' => \DB::raw('CAST(stock AS SIGNED) - ' . $quantity)]);

            if (!$taken) {
                $left = \DB::table('products')->where('id', $id)->lockForUpdate()->value('stock');

                return [$product, max(0, (int) $left)];
            }
        }

        return null;
    }

    public static function returnStock($id, $quantity)
    {
        $product = static::find($id);

        if ($product && is_numeric($product->stock) && (int) $quantity > 0) {
            \DB::table('products')->where('id', $id)
                ->update(['stock' => \DB::raw('CAST(stock AS SIGNED) + ' . (int) $quantity)]);
        }
    }

    public function getImagesUrlsAttribute()
    {
        if (!$this->images) {
            return [];
        }

        $images = explode(',', $this->images);

        return array_map(function ($img) {
            return asset('products/' . $img);
        }, $images);
    }

    public function getCleanImageLink1Attribute()
    {
        if (!$this->image_link_1) {
            return "";
        }

        // لو فيه <img src="">
        if (preg_match('/src="([^"]+)"/', $this->image_link_1, $matches)) {
            return $matches[1];
        }

        return $this->image_link_1;
    }
    
    
    public function getCleanImageLink2Attribute()
    {
        if (!$this->image_link_2) {
            return "";
        }

        // لو فيه <img src="">
        if (preg_match('/src="([^"]+)"/', $this->image_link_2, $matches)) {
            return $matches[1];
        }

        return $this->image_link_2;
    }
    
    public function getCleanImageLink3Attribute()
    {
        if (!$this->image_link_3) {
            return "";
        }

        // لو فيه <img src="">
        if (preg_match('/src="([^"]+)"/', $this->image_link_3, $matches)) {
            return $matches[1];
        }

        return $this->image_link_3;
    }
    
    public function getCleanImageLink4Attribute()
    {
        if (!$this->image_link_4) {
            return "";
        }

        // لو فيه <img src="">
        if (preg_match('/src="([^"]+)"/', $this->image_link_4, $matches)) {
            return $matches[1];
        }

        return $this->image_link_4;
    }

    public function category()
    {
        return $this->belongsTo(Category::class,'category_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class,'supplier_id');
    }

    public function colors()
    {
        return $this->belongsToMany(Color::class, 'product_colors');
    }

    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name_ar : null;
    }

    // اسم المورد فقط
    public function getSupplierNameAttribute()
    {
        return $this->supplier ? $this->supplier->name : null;
    }

    // أسماء الألوان فقط
    public function getColorsNamesAttribute()
    {
        return $this->colors->pluck('color')->toArray();
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function getIsFavoriteAttribute()
    {
        $user = auth('api')->user(); // أو حسب الجارد بتاعك
        if (!$user) {
            return false;
        }
        return $user->favorites()->where('product_id', $this->id)->exists();
    }

    // public function comments()
    // {
    //     return $this->hasMany(Comment::class)->where('comment','!=',null);
    // }

    public function comments()
    {
        return $this->hasMany(Comment::class)->whereNotNull('comment');
    }

    public function getRatingsSummaryAttribute()
    {
        // مثال: [1 => 2, 2 => 0, 3 => 1, 4 => 5, 5 => 10]
        $summary = [];
        for ($i = 1; $i <= 5; $i++) {
            $summary[$i] = $this->comments()->where('rate', $i)->count();
        }
        return $summary;
    }

    public function getAverageRatingAttribute()
    {
        return round($this->comments()->avg('rate'), 1); // متوسط التقييم
    }
}
