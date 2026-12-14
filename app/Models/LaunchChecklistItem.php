<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaunchChecklistItem extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PASSED = 'passed';

    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'key',
        'category',
        'label',
        'hint',
        'auto',
        'required',
        'status',
        'detail',
        'checked_at',
        'confirmed_by',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'auto' => 'boolean',
            'required' => 'boolean',
            'checked_at' => 'datetime',
            'confirmed_at' => 'datetime',
        ];
    }

    /**
     * An item only counts as done when the auto-check passed or an
     * administrator explicitly confirmed it.
     */
    public function isDone(): bool
    {
        return $this->status === self::STATUS_PASSED || $this->confirmed_at !== null;
    }

    public function confirmedByAdmin(): bool
    {
        return $this->confirmed_at !== null;
    }
}
