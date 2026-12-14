<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecurityEvent extends Model
{
    public const TYPE_LOGIN = 'login';
    public const TYPE_LOGIN_FAILED = 'login_failed';
    public const TYPE_LOGOUT = 'logout';
    public const TYPE_ROLE_CHANGED = 'role_changed';
    public const TYPE_USER_SUSPENDED = 'user_suspended';
    public const TYPE_USER_REACTIVATED = 'user_reactivated';
    public const TYPE_PASSWORD_RESET = 'password_reset';
    public const TYPE_SESSION_REVOKED = 'session_revoked';
    public const TYPE_USER_CREATED = 'user_created';
    public const TYPE_USER_DELETED = 'user_deleted';

    public const TYPES = [
        self::TYPE_LOGIN => 'Successful login',
        self::TYPE_LOGIN_FAILED => 'Failed login attempt',
        self::TYPE_LOGOUT => 'Logout',
        self::TYPE_ROLE_CHANGED => 'Role changed',
        self::TYPE_USER_SUSPENDED => 'Account suspended',
        self::TYPE_USER_REACTIVATED => 'Account reactivated',
        self::TYPE_PASSWORD_RESET => 'Password reset',
        self::TYPE_SESSION_REVOKED => 'Session revoked',
        self::TYPE_USER_CREATED => 'Account created',
        self::TYPE_USER_DELETED => 'Account deleted',
    ];

    protected $fillable = [
        'user_id',
        'type',
        'email',
        'ip',
        'user_agent',
        'result',
        'meta',
    ];

    protected function casts(): array
    {
        return ['meta' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst(str_replace('_', ' ', $this->type));
    }
}
