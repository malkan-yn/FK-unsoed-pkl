<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_DOSEN_STAFF = 'dosen_staff';
    public const ROLE_MAHASISWA = 'mahasiswa';

    public const ROLES = [
        self::ROLE_ADMIN => 'Admin Fakultas',
        self::ROLE_DOSEN_STAFF => 'Dosen / Staff',
        self::ROLE_MAHASISWA => 'Mahasiswa',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'identity_number',
        'email',
        'password',
        'role',
        'unit',
        'phone',
        'is_active',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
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

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function approvedBookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'approved_by');
    }

    public function bookingLogs(): HasMany
    {
        return $this->hasMany(BookingLog::class);
    }

    public function createdUnavailabilities(): HasMany
    {
        return $this->hasMany(RoomUnavailability::class, 'created_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isDosenStaff(): bool
    {
        return $this->role === self::ROLE_DOSEN_STAFF;
    }

    public function isMahasiswa(): bool
    {
        return $this->role === self::ROLE_MAHASISWA;
    }

    public function hasRole(string|array $roles): bool
    {
        $roles = is_array($roles) ? $roles : [$roles];

        return in_array($this->role, $roles, true);
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst($this->role);
    }
}
