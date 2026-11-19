<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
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

    /** Public resident account (signs up on /register). Not a staff role, so not in ROLES. */
    public const RESIDENT = 'resident';

    public function isResident(): bool
    {
        return $this->role === self::RESIDENT;
    }

    /** Reports this resident sent while signed in. */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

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
            self::RESIDENT => route('resident.dashboard'),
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
