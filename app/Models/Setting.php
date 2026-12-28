<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $hidden = ['created_at', 'updated_at', 'logo'];
    protected $appends = ['logo_url'];

    // Contact details and social accounts that are filled in, ready to link to
    public function contacts()
    {
        $contacts = [];
        if ($this->email) {
            $contacts['email'] = ['label' => 'Email', 'icon' => 'far fa-envelope', 'url' => 'mailto:' . $this->email, 'text' => $this->email, 'external' => false];
        }
        if ($this->phone) {
            $contacts['phone'] = ['label' => 'Phone', 'icon' => 'fas fa-phone', 'url' => 'tel:' . preg_replace('/[^0-9+]/', '', $this->phone), 'text' => $this->phone, 'external' => false];
        }

        // field => [label, icon, address used when only a user name was typed]
        $networks = [
            'facebook'  => ['Facebook', 'fab fa-facebook-f', 'https://www.facebook.com/'],
            'instagram' => ['Instagram', 'fab fa-instagram', 'https://www.instagram.com/'],
            'linkedin'  => ['LinkedIn', 'fab fa-linkedin-in', 'https://www.linkedin.com/company/'],
            'twitter'   => ['Twitter / X', 'fab fa-x-twitter', 'https://x.com/'],
            'telegram'  => ['Telegram', 'fab fa-telegram', 'https://t.me/'],
        ];

        foreach ($networks as $field => [$label, $icon, $base]) {
            $value = trim((string) $this->$field);
            if ($value === '') {
                continue;
            }
            // Only web addresses are linked as typed; anything else is treated as a user name
            if (preg_match('#^https?://#i', $value)) {
                $url = $value;
            } elseif (preg_match('#^(www\.)?[a-z0-9-]+\.(com|me|net|org)/#i', $value)) {
                $url = 'https://' . $value;
            } else {
                $url = $base . rawurlencode(ltrim($value, '@'));
            }
            $contacts[$field] = ['label' => $label, 'icon' => $icon, 'url' => $url, 'text' => 'Visit our page', 'external' => true];
        }

        return $contacts;
    }

    public function getLogoUrlAttribute()
    {
        if ($this->logo) {
            return asset('admin/setting/' . $this->logo);
        }
        return null;
    }
}
