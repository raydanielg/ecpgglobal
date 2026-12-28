<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    public const ROLE_SUPER_ADMIN = 'super_admin';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_EDITOR = 'editor';

    public const ROLE_VIEWER = 'viewer';

    public const ROLES = [
        self::ROLE_SUPER_ADMIN => 'Super Administrator',
        self::ROLE_ADMIN => 'Website Administrator',
        self::ROLE_EDITOR => 'Content Editor',
        self::ROLE_VIEWER => 'Read-only Executive',
    ];

    /**
     * Public-facing portal account types selectable at registration.
     */
    public const ACCOUNT_TYPES = [
        'airline' => 'Airline',
        'postal_operator' => 'Postal Operator',
        'courier_company' => 'Courier Company',
        'freight_forwarder' => 'Freight Forwarder',
        'ecommerce_company' => 'E-Commerce Company',
        'individual_cargo_agent' => 'Individual Cargo Agent',
        'ground_handling_partner' => 'Ground Handling Partner',
        'institutional_user' => 'Institutional User',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'account_type',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'suspended_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_SUPER_ADMIN], true);
    }

    public function isSuspended(): bool
    {
        return $this->suspended_at !== null;
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst((string) $this->role);
    }

    public function accountTypeLabel(): ?string
    {
        return self::ACCOUNT_TYPES[$this->account_type] ?? null;
    }

    public function canEditLegal(): bool
    {
        return in_array($this->role, [self::ROLE_EDITOR, self::ROLE_ADMIN, self::ROLE_SUPER_ADMIN], true);
    }

    public function canPublishLegal(): bool
    {
        return $this->isAdmin();
    }

    public function canManageUsers(): bool
    {
        return $this->isSuperAdmin();
    }

    public function canManageSettings(): bool
    {
        return $this->isSuperAdmin();
    }

    public function canViewAudit(): bool
    {
        return $this->isAdmin();
    }

    public function canManageEnquiries(): bool
    {
        return $this->isAdmin();
    }

    public function canViewDashboard(): bool
    {
        return ! $this->isSuspended();
    }
}
