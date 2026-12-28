<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/** One action of an admin account. Shown under "Team logs". */
class TeamLog extends Model
{
    protected $guarded = [];

    const ACTIONS = ['login', 'logout', 'failed_login', 'add', 'edit', 'delete', 'status', 'reply', 'start_order', 'import', 'payment', 'cancel', 'database_update'];

    // Sections that are not in Admin::PERMISSIONS because only owners open them
    const OWNER_SECTIONS = ['my_team' => 'admin.team.*', 'positions' => 'admin.position.*', 'permissions' => 'admin.permission.*'];

    public static function ready()
    {
        return Schema::hasTable('team_logs');
    }

    // A failure to write the log must never break what the admin was doing
    public static function record($admin, $action, $section = null, $details = null)
    {
        try {
            if (!$admin || !static::ready()) {
                return;
            }

            static::create([
                'admin_id'   => $admin->id,
                'admin_name' => $admin->name,
                'is_team'    => (bool) $admin->is_team,
                'action'     => $action,
                'section'    => $section,
                'details'    => $details ? Str::limit($details, 1000) : null,
                'ip'         => request()->ip(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public static function sections()
    {
        return array_merge(array_keys(Admin::PERMISSIONS), array_keys(self::OWNER_SECTIONS), ['account', 'database']);
    }

    public static function sectionFor($route)
    {
        foreach (Admin::PERMISSIONS + self::OWNER_SECTIONS as $section => $patterns) {
            if (Str::is(Arr::flatten((array) $patterns), (string) $route)) {
                return $section;
            }
        }

        return $route === 'admin.update_database' ? 'database' : null;
    }
}
