<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class SupportMessage extends Model
{
    protected $guarded = [];

    // Pictures are small: the browser shrinks them before sending
    const IMAGE_RULES = 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024';

    // Moves an uploaded picture under public/chat with a random name and returns that name
    public static function storeImage(UploadedFile $file)
    {
        $name = Str::random(40) . '.' . $file->extension();
        $file->move(public_path('chat'), $name);

        return $name;
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('chat/' . $this->image) : null;
    }
}
