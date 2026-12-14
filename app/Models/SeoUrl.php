<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoUrl extends Model
{
    protected $fillable = [
        'url',
        'path',
        'label',
        'source',
        'http_status',
        'title',
        'meta_description',
        'canonical_url',
        'noindex',
        'jsonld_count',
        'h1_count',
        'issues',
        'fetched_url',
        'fetch_error',
        'checked_at',
        'inspection',
        'inspected_at',
        'indexnow_submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'issues' => 'array',
            'inspection' => 'array',
            'noindex' => 'boolean',
            'checked_at' => 'datetime',
            'inspected_at' => 'datetime',
            'indexnow_submitted_at' => 'datetime',
        ];
    }

    /**
     * Whether the last audit found the URL healthy enough for indexing.
     */
    public function isHealthy(): bool
    {
        return $this->http_status === 200
            && ! $this->noindex
            && empty($this->issues)
            && blank($this->fetch_error);
    }

    public function indexVerdict(): ?string
    {
        return data_get($this->inspection, 'indexStatusResult.verdict')
            ?: data_get($this->inspection, 'indexStatusResult.indexingState');
    }
}
