<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'tagline',
        'logo_path',
        'favicon_path',
        'contact_email',
        'phone',
        'address',
        'social_links',
        'default_meta_description',
        'footer_about',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
        ];
    }

    public static function current(): ?self
    {
        return once(fn () => self::query()->first());
    }
}
