<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Notification extends Model
{
    use HasFactory;
    protected $table = "notificatins";
    protected $guarded = [];
    // Keeps the API response as it was
    protected $hidden = ['user_id'];

    // Whether a notification can be addressed to one customer
    public static function canTarget()
    {
        return Schema::hasColumn('notificatins', 'user_id');
    }

    // Those sent to everyone
    public function scopeForEveryone($query)
    {
        return static::canTarget() ? $query->whereNull('user_id') : $query;
    }

    // What one visitor may read: everyone's, plus their own when signed in
    public function scopeVisibleTo($query, $userId)
    {
        if (!static::canTarget()) {
            return $query;
        }

        return $query->where(function ($q) use ($userId) {
            $q->whereNull('user_id');
            if ($userId) {
                $q->orWhere('user_id', $userId);
            }
        });
    }
}
