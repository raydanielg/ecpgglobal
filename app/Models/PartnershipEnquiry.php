<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnershipEnquiry extends Model
{
    public const STATUSES = ['new', 'contacted', 'in_progress', 'closed'];

    protected $fillable = [
        'full_name',
        'company_name',
        'country',
        'position',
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
    ];

    protected function casts(): array
    {
        return ['handled_at' => 'datetime'];
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
