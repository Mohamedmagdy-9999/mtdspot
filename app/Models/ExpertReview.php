<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpertReview extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $hidden = ['image', 'created_at', 'updated_at'];
    protected $appends = ['image_url'];
    protected $casts = ['is_active' => 'boolean'];

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('expert-reviews/' . $this->image) : null;
    }

    public static function rules($imageRequired)
    {
        return [
            'image' => ($imageRequired ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:4096',
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_ar' => 'required|string|max:2000',
            'description_en' => 'required|string|max:2000',
        ];
    }

    /** Fill from a validated request (admin panel and admin API). */
    public function fillFromRequest($request)
    {
        $this->fill($request->only(['title_ar', 'title_en', 'description_ar', 'description_en']));
        $this->is_active = $request->boolean('is_active');

        if ($file = $request->file('image')) {
            $name = time() . '_' . uniqid() . '.' . $file->extension();
            $file->move(public_path('expert-reviews'), $name);
            $this->image = $name;
        }

        $this->save();

        return $this;
    }
}
