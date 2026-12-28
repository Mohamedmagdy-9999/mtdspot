<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Comment extends Model
{
    use HasFactory;

    protected $table = "comments";
    protected $guarded = [];

    // نضيفهم دايمًا كـ attributes
    protected $appends = ['user_name', 'user_image'];
    protected $hidden = ['user', 'reviewer_name'];

    /** Customer review as shown publicly: no email, phone or ids of the user. */
    public function toPublicReview()
    {
        return [
            'id' => $this->id,
            'user_name' => $this->user_name ?? 'Customer',
            'user_image' => optional($this->user)->image ? $this->user->image_url : null,
            'product_id' => $this->product_id,
            'product_name_ar' => $this->product->name_ar ?? null,
            'product_name_en' => $this->product->name_en ?? null,
            'rate' => (int) $this->rate,
            'comment' => $this->comment,
        ];
    }

    public static function canAddManually()
    {
        return Schema::hasColumn('comments', 'reviewer_name');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // اسم اليوزر
    public function getUserNameAttribute()
    {
        // Reviews added by the admin have a typed name and no user
        return $this->user ? $this->user->name : $this->reviewer_name;
    }

    // صورة اليوزر
    public function getUserImageAttribute()
    {
        return $this->user ? $this->user->image_url : null;
    }
}
