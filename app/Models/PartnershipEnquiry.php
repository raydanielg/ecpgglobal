<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnershipEnquiry extends Model
{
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
    ];
}
