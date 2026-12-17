<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // Relationships

    public function outgoingTransactions(): HasMany
    {
        return $this->hasMany(OutgoingTransaction::class, 'created_by');
    }

    public function returnTransactions(): HasMany
    {
        return $this->hasMany(ReturnTransaction::class, 'created_by');
    }

    // Helpers

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isSupervisor(): bool
    {
        return $this->role === 'supervisor';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function canManageTransactions(): bool
    {
        return in_array($this->role, ['admin', 'staff']);
    }

    public function canViewReports(): bool
    {
        return in_array($this->role, ['admin', 'supervisor', 'manager']);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin'      => 'Administrator',
            'staff'      => 'Staff Operasional',
            'supervisor' => 'Supervisor',
            'manager'    => 'Manager',
            default      => ucfirst($this->role),
        };
    }
}
