<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FooterNavLink extends Model
{
    protected $fillable = [
        'footer_nav_group_id',
        'label',
        'url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(FooterNavGroup::class, 'footer_nav_group_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Whether the link points outside this application.
     */
    public function isExternal(): bool
    {
        return str_starts_with($this->url, 'http://') || str_starts_with($this->url, 'https://');
    }
}
