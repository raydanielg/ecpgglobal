<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NetworkLocation extends Model
{
    public const CATEGORY_FLAGSHIP = 'flagship';

    public const CATEGORY_FUTURE_AFRICAN = 'future_african';

    public const CATEGORY_INTERNATIONAL_HUB = 'international_hub';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'country',
        'city',
        'category',
        'facility_type',
        'status',
        'operator_relationship',
        'services',
        'description',
        'image',
        'contact',
        'cta_label',
        'cta_url',
        'sort_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'live' => 'Live',
            'ready' => 'Ready',
            'development' => 'In development',
            'planned' => 'Planned',
            default => 'Potential',
        };
    }
}
