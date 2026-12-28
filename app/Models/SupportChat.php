<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/** One conversation between a visitor or customer and the store. */
class SupportChat extends Model
{
    protected $guarded = [];

    public static function ready()
    {
        return Schema::hasTable('support_chats') && Schema::hasTable('support_messages');
    }

    public function messages()
    {
        return $this->hasMany(SupportMessage::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function displayName()
    {
        return optional($this->user)->name ?: ($this->name ?: 'Visitor #' . $this->id);
    }

    public function displayContact()
    {
        return optional($this->user)->phone ?: ($this->contact ?: optional($this->user)->email);
    }
}
