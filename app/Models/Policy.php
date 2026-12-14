<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Policy extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_SCHEDULED = 'scheduled';

    public const GROUPS = [
        'terms' => 'Website Terms',
        'privacy' => 'Privacy and Data Protection',
        'policies' => 'Corporate Policies',
        'transparency' => 'Accessibility and Transparency',
    ];

    protected $fillable = [
        'slug',
        'title',
        'category',
        'group',
        'intro',
        'content',
        'status',
        'published_at',
        'scheduled_for',
        'last_reviewed_at',
        'meta_title',
        'meta_description',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'scheduled_for' => 'datetime',
            'last_reviewed_at' => 'datetime',
        ];
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(PolicyRevision::class)->latest();
    }

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && (! $this->published_at || $this->published_at->isPast());
    }

    /**
     * Persist a new revision snapshot of the current state.
     */
    public function snapshot(?int $userId = null): PolicyRevision
    {
        return $this->revisions()->create([
            'title' => $this->title,
            'intro' => $this->intro,
            'content' => $this->content,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'saved_by' => $userId,
        ]);
    }

    /**
     * Route name used for the public page (slugs map onto named routes).
     */
    public function routeName(): string
    {
        return match ($this->slug) {
            'terms-of-use' => 'terms',
            'privacy-policy' => 'privacy-policy',
            'cookie-policy' => 'legal.cookie-policy',
            'disclaimer' => 'legal.disclaimer',
            'data-protection' => 'legal.data-protection',
            'acceptable-use' => 'legal.acceptable-use',
            'intellectual-property' => 'legal.intellectual-property',
            'accessibility' => 'legal.accessibility',
            'governance' => 'legal.corporate-governance',
            default => 'legal.policy',
        };
    }

    public function url(): string
    {
        $name = $this->routeName();

        return $name === 'legal.policy'
            ? route('legal.policy', $this->slug)
            : route($name);
    }

    public function pdfUrl(): string
    {
        return route('legal.pdf', ['slug' => $this->slug]);
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }
}
