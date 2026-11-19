<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'is_active', 'phone', 'unit', 'barangay'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
            'is_active' => 'boolean',
        ];
    }

    /** Staff roles and how they are shown in the accounts screen. */
    public const ROLES = [
        'admin' => 'City admin',
        'barangay' => 'Barangay official',
        'technician' => 'Field technician',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Barangay officials triage and dispatch reports for their own barangay (users.barangay). */
    public function isBarangayOfficial(): bool
    {
        return $this->role === 'barangay';
    }

    /** Where this staff member lands after logging in. */
    public function homeRoute(): string
    {
        return match ($this->role) {
            'barangay' => route('barangay.dashboard'),
            'technician' => route('tech.dashboard'),
            default => route('admin.performance'),
        };
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? ucfirst((string) $this->role);
    }

    public function isTechnician(): bool
    {
        return $this->role === 'technician';
    }
}
