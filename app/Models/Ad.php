<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    public const POSITION_HEADER = 'header';
    public const POSITION_BELOW_HEADLINE = 'below_headline';
    public const POSITION_SIDEBAR_TOP = 'sidebar_top';
    public const POSITION_SIDEBAR_BOTTOM = 'sidebar_bottom';
    public const POSITION_IN_ARTICLE = 'in_article';
    public const POSITION_FOOTER = 'footer';

    public const TYPE_IMAGE = 'image';
    public const TYPE_SCRIPT = 'script';

    protected $fillable = [
        'name',
        'position',
        'type',
        'image_path',
        'target_url',
        'alt_text',
        'script_code',
        'open_new_tab',
        'starts_at',
        'ends_at',
        'clicks_count',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'open_new_tab' => 'boolean',
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'clicks_count' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where(function (Builder $q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function (Builder $q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }

    public function scopeForPosition(Builder $query, string $position): Builder
    {
        return $query->where('position', $position)->orderBy('sort_order');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        if (str_starts_with($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return asset('storage/' . ltrim($this->image_path, '/'));
    }
}
