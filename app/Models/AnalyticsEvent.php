<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticsEvent extends Model
{
    public const EVENTS = ['page_view', 'cta_click', 'form_start', 'form_submit', 'form_error'];

    public const UPDATED_AT = null;

    protected $fillable = [
        'event',
        'session_id',
        'path',
        'referrer_host',
        'device_type',
        'meta',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
