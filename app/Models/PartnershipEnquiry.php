<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnershipEnquiry extends Model
{
    public const STATUS_NEW = 'new';

    public const STATUS_REVIEW = 'under_review';

    public const STATUS_CONTACTED = 'contacted';

    public const STATUS_FOLLOW_UP = 'follow_up';

    public const STATUS_DISCUSSION = 'in_discussion';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_ARCHIVED = 'archived';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_CLOSED = 'closed';

    public const STATUSES = [
        self::STATUS_NEW,
        self::STATUS_REVIEW,
        self::STATUS_CONTACTED,
        self::STATUS_FOLLOW_UP,
        self::STATUS_DISCUSSION,
        self::STATUS_COMPLETED,
        self::STATUS_ARCHIVED,
        self::STATUS_IN_PROGRESS,
        self::STATUS_CLOSED,
    ];

    public const STATUS_LABELS = [
        self::STATUS_NEW => 'New',
        self::STATUS_REVIEW => 'Under Review',
        self::STATUS_CONTACTED => 'Contacted',
        self::STATUS_FOLLOW_UP => 'Follow-up Required',
        self::STATUS_DISCUSSION => 'In Discussion',
        self::STATUS_COMPLETED => 'Completed',
        self::STATUS_ARCHIVED => 'Archived',
        self::STATUS_IN_PROGRESS => 'In Progress',
        self::STATUS_CLOSED => 'Closed',
    ];

    protected $fillable = [
        'full_name',
        'company_name',
        'country',
        'position',
        'stakeholder_type',
        'shipment_origin',
        'shipment_destination',
        'shipment_type',
        'enquiry_type',
        'meta',
        'email',
        'phone',
        'interest',
        'message',
        'ip_address',
        'user_agent',
        'status',
        'assigned_to',
        'internal_notes',
        'handled_at',
        'follow_up_at',
    ];

    protected function casts(): array
    {
        return [
            'handled_at' => 'datetime',
            'follow_up_at' => 'datetime',
            'meta' => 'array',
        ];
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }
}
