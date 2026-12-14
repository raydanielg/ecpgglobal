<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class MediaAsset extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'placement',
        'label',
        'description',
        'file_path',
        'original_file',
        'alt_text',
        'width',
        'height',
        'size_bytes',
        'mime',
        'source_name',
        'source_url',
        'creator',
        'license',
        'license_notes',
        'downloaded_at',
        'ai_generated',
        'status',
        'approved_by',
        'approved_at',
        'review_note',
    ];

    protected function casts(): array
    {
        return [
            'ai_generated' => 'boolean',
            'downloaded_at' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('media.approved_paths'));
    }

    public function url(): string
    {
        return '/'.ltrim($this->file_path, '/');
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function fileExists(): bool
    {
        return is_file(public_path($this->file_path));
    }

    /**
     * Map of placement => file_path for approved assets.
     * Cached as a plain array (safe under serializable_classes=false).
     */
    public static function approvedPathMap(): array
    {
        return Cache::rememberForever('media.approved_paths', function () {
            try {
                return static::where('status', self::STATUS_APPROVED)
                    ->pluck('file_path', 'placement')
                    ->all();
            } catch (\Throwable) {
                return [];
            }
        });
    }
}
