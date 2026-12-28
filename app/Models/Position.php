<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/** A team job. Its permissions are the admin pages its members can open. */
class Position extends Model
{
    protected $guarded = [];
    protected $casts = ['permissions' => 'array'];

    public static function ready()
    {
        return Schema::hasTable('positions') && Schema::hasColumn('admins', 'is_team');
    }

    public function members()
    {
        return $this->hasMany(Admin::class)->where('is_team', true);
    }

    public function localName()
    {
        return app()->isLocale('ar') ? $this->name_ar : $this->name_en;
    }
}
