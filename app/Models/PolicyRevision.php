<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PolicyRevision extends Model
{
    protected $fillable = [
        'policy_id',
        'title',
        'intro',
        'content',
        'meta_title',
        'meta_description',
        'saved_by',
    ];

    public function policy(): BelongsTo
    {
        return $this->belongsTo(Policy::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'saved_by');
    }
}
