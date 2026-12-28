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
     * Pages a position can be given: key (also its translation) => route names.
     * Anything not listed here (team, positions, permissions, database update)
     * is for the owner accounts only.
     */
    const PERMISSIONS = [
        'dashboard'        => ['admin.dashboard'],
        'reports'          => ['admin.report.*'],
        'orders'           => ['admin.order.*', 'admin.start_order'],
        'abandoned_carts'  => ['admin.abandoned-carts.*'],
        'products'         => ['admin.product.*', 'admin.product_import_excel', 'admin.product_import_template'],
        'categories'       => ['admin.category.*'],
        'colors'           => ['admin.color.*'],
        'coupon'           => ['admin.coupon.*'],
        'users'            => ['admin.user.*', 'admin.activate_user', 'admin.suspend_user'],
        'suppliers'        => ['admin.supplier.*', 'admin.upload_supplier', 'admin.supplier_import_excel'],
        'users_ask'        => ['admin.support.*'],
        'customer_reviews' => ['admin.review.*'],
        'expert_reviews'   => ['admin.expert-review.*'],
        'slider'           => ['admin.slider.*'],
        'about_us'         => ['admin.about.*'],
        'terms'            => ['admin.terms.*'],
        'notifications'    => ['admin.notifications.*'],
        'governorates'     => ['admin.governorate.*'],
        'cities'           => ['admin.city.*'],
        'settings'         => ['admin.setting', 'admin.update_setting'],
    ];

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

    public function allowedPages()
    {
        return (array) optional($this->position)->permissions;
    }

    public function canRoute($route)
    {
        if ($this->isOwner() || in_array($route, self::ALWAYS, true)) {
            return true;
        }

        foreach ($this->allowedPages() as $page) {
            if (Str::is(self::PERMISSIONS[$page] ?? [], (string) $route)) {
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
        ];

        if ($this->isOwner()) {
            return 'admin.dashboard';
        }

        foreach ($routes as $page => $route) {
            if (in_array($page, $this->allowedPages(), true)) {
                return $route;
            }
        }

        return 'admin.no_access';
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('admin/team/' . $this->image) : null;
    }
}
