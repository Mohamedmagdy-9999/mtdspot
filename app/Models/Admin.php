<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $guarded=[];
    protected $hidden = [
        'password',
        'salary',
    ];
    protected $casts = ['is_team' => 'boolean'];

    /**
     * What a position can be given: page (also its translation) => action => route names.
     * A stored permission reads "page.action". Anything not listed here (the database
     * update) is for the owner accounts only.
     */
    const PERMISSIONS = [
        'dashboard' => ['view' => ['admin.dashboard']],
        'reports' => ['view' => ['admin.report.*']],
        'orders' => [
            'view' => ['admin.order.index', 'admin.order.show'],
            'edit' => ['admin.order.updateQuantity', 'admin.order.removeItem'],
            'start' => ['admin.start_order'],
            'delete' => ['admin.order.destroy'],
        ],
        'abandoned_carts' => [
            'view' => ['admin.abandoned-carts.index', 'admin.abandoned-carts.show'],
            'edit' => ['admin.abandoned-carts.update', 'admin.abandoned-carts.removeItem'],
            'delete' => ['admin.abandoned-carts.destroy'],
        ],
        'products' => [
            'view' => ['admin.product.index'],
            'add' => ['admin.product.create', 'admin.product.store'],
            'edit' => ['admin.product.edit', 'admin.product.update'],
            'delete' => ['admin.product.destroy'],
            'import' => ['admin.product_import_excel', 'admin.product_import_template'],
        ],
        'categories' => [
            'view' => ['admin.category.index'],
            'add' => ['admin.category.store'],
            'edit' => ['admin.category.edit', 'admin.category.update'],
            'delete' => ['admin.category.destroy'],
        ],
        'colors' => [
            'view' => ['admin.color.index'],
            'add' => ['admin.color.store'],
            'edit' => ['admin.color.edit', 'admin.color.update'],
            'delete' => ['admin.color.destroy'],
        ],
        'coupon' => [
            'view' => ['admin.coupon.index'],
            'add' => ['admin.coupon.store'],
            'edit' => ['admin.coupon.edit', 'admin.coupon.update'],
            'delete' => ['admin.coupon.destroy'],
        ],
        'users' => [
            'view' => ['admin.user.index', 'admin.user.show'],
            'edit' => ['admin.user.edit', 'admin.user.update'],
            'status' => ['admin.activate_user', 'admin.suspend_user'],
            'delete' => ['admin.user.destroy'],
        ],
        'suppliers' => [
            'view' => ['admin.supplier.index', 'admin.supplier.show'],
            'add' => ['admin.supplier.create', 'admin.supplier.store'],
            'edit' => ['admin.supplier.edit', 'admin.supplier.update'],
            'delete' => ['admin.supplier.destroy'],
            'import' => ['admin.upload_supplier', 'admin.supplier_import_excel'],
        ],
        'users_ask' => [
            'view' => ['admin.support.index', 'admin.support.show'],
            'reply' => ['admin.support.reply'],
            'delete' => ['admin.support.destroy'],
        ],
        'customer_reviews' => [
            'view' => ['admin.review.index'],
            'add' => ['admin.review.store'],
            'edit' => ['admin.review.edit', 'admin.review.update'],
            'status' => ['admin.review.toggle'],
            'delete' => ['admin.review.destroy'],
        ],
        'expert_reviews' => [
            'view' => ['admin.expert-review.index'],
            'add' => ['admin.expert-review.store'],
            'edit' => ['admin.expert-review.edit', 'admin.expert-review.update'],
            'delete' => ['admin.expert-review.destroy'],
        ],
        'slider' => [
            'view' => ['admin.slider.index'],
            'add' => ['admin.slider.store'],
            'edit' => ['admin.slider.edit', 'admin.slider.update'],
            'status' => ['admin.slider.toggle'],
            'delete' => ['admin.slider.destroy'],
        ],
        'about_us' => [
            'view' => ['admin.about.index'],
            'edit' => ['admin.about.edit', 'admin.about.update'],
        ],
        'terms' => [
            'view' => ['admin.terms.index'],
            'edit' => ['admin.terms.edit', 'admin.terms.update'],
        ],
        'notifications' => [
            'view' => ['admin.notifications.index'],
            'add' => ['admin.notifications.store'],
            'edit' => ['admin.notifications.edit', 'admin.notifications.update'],
            'delete' => ['admin.notifications.destroy'],
        ],
        'governorates' => [
            'view' => ['admin.governorate.index'],
            'add' => ['admin.governorate.store'],
            'edit' => ['admin.governorate.edit', 'admin.governorate.update'],
            'delete' => ['admin.governorate.destroy'],
        ],
        'cities' => [
            'view' => ['admin.city.index'],
            'add' => ['admin.city.store'],
            'edit' => ['admin.city.edit', 'admin.city.update'],
            'delete' => ['admin.city.destroy'],
        ],
        'accounts' => ['view' => ['admin.accounts.*']],
        'supplier_invoices' => [
            'view' => ['admin.invoice.index', 'admin.invoice.show', 'admin.invoice.print'],
            'add' => ['admin.invoice.create', 'admin.invoice.store'],
            'edit' => ['admin.invoice.edit', 'admin.invoice.update'],
            'pay' => ['admin.invoice.pay'],
            'cancel' => ['admin.invoice.cancel'],
            'delete' => ['admin.invoice.destroy', 'admin.invoice.payment_destroy'],
        ],
        'my_team' => [
            'view' => ['admin.team.index'],
            'add' => ['admin.team.store'],
            'edit' => ['admin.team.edit', 'admin.team.update'],
            'delete' => ['admin.team.destroy'],
        ],
        'team_logs' => ['view' => ['admin.team_log.*']],
        'positions' => [
            'view' => ['admin.position.index'],
            'add' => ['admin.position.store'],
            'edit' => ['admin.position.edit', 'admin.position.update'],
            'delete' => ['admin.position.destroy'],
        ],
        'permissions' => [
            'view' => ['admin.permission.index'],
            'edit' => ['admin.permission.update'],
        ],
        'settings' => [
            'view' => ['admin.setting'],
            'edit' => ['admin.update_setting'],
        ],
    ];

    // Column order on the Permissions page
    const ACTIONS = ['view', 'add', 'edit', 'delete', 'status', 'import', 'reply', 'start', 'pay', 'cancel'];

    // Open to every signed-in admin
    const ALWAYS = ['admin.logout_admin', 'admin.switch_language', 'admin.no_access'];

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    // Accounts that were not added under "My team" can do everything
    public function isOwner()
    {
        return !$this->is_team;
    }

    // The position's permissions as "page.action". Any action on a page also lets it be seen.
    public static function normalizePermissions(array $permissions)
    {
        $grants = [];
        foreach ($permissions as $permission) {
            [$page, $action] = array_pad(explode('.', $permission, 2), 2, 'view');
            if (isset(self::PERMISSIONS[$page][$action])) {
                $grants[] = $page . '.view';
                $grants[] = $page . '.' . $action;
            }
        }

        return array_values(array_unique($grants));
    }

    public function grants()
    {
        return self::normalizePermissions((array) optional($this->position)->permissions);
    }

    // Team members can never hand out more than they were given
    public function covers(array $permissions)
    {
        return $this->isOwner() || !array_diff(self::normalizePermissions($permissions), $this->grants());
    }

    // Changing permissions: never of one's own position, nor of a position above one's own
    public function canChangePosition(Position $position)
    {
        return $this->isOwner() || ((int) $position->id !== (int) $this->position_id && $this->covers((array) $position->permissions));
    }

    // Editing or removing a member: never oneself, nor someone with more access
    public function canManageMember(Admin $member)
    {
        return $this->isOwner() || ((int) $member->id !== (int) $this->id && $this->covers((array) optional($member->position)->permissions));
    }

    public function canRoute($route)
    {
        if ($this->isOwner() || in_array($route, self::ALWAYS, true)) {
            return true;
        }

        foreach ($this->grants() as $grant) {
            [$page, $action] = explode('.', $grant);
            if (Str::is(self::PERMISSIONS[$page][$action], (string) $route)) {
                return true;
            }
        }

        return false;
    }

    // The first page this account may open
    public function homeRoute()
    {
        $routes = [
            'dashboard' => 'admin.dashboard', 'reports' => 'admin.report.index', 'orders' => 'admin.order.index',
            'abandoned_carts' => 'admin.abandoned-carts.index', 'products' => 'admin.product.index',
            'categories' => 'admin.category.index', 'colors' => 'admin.color.index', 'coupon' => 'admin.coupon.index',
            'users' => 'admin.user.index', 'suppliers' => 'admin.supplier.index', 'users_ask' => 'admin.support.index',
            'customer_reviews' => 'admin.review.index', 'expert_reviews' => 'admin.expert-review.index',
            'slider' => 'admin.slider.index', 'about_us' => 'admin.about.index', 'terms' => 'admin.terms.index',
            'notifications' => 'admin.notifications.index', 'governorates' => 'admin.governorate.index',
            'cities' => 'admin.city.index', 'settings' => 'admin.setting',
            'accounts' => 'admin.accounts.index', 'supplier_invoices' => 'admin.invoice.index',
            'my_team' => 'admin.team.index', 'team_logs' => 'admin.team_log.index',
            'positions' => 'admin.position.index', 'permissions' => 'admin.permission.index',
        ];

        if ($this->isOwner()) {
            return 'admin.dashboard';
        }

        foreach ($routes as $page => $route) {
            if (in_array($page . '.view', $this->grants(), true)) {
                return $route;
            }
        }

        return 'admin.no_access';
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('team_photos/' . $this->image) : null;
    }
}
