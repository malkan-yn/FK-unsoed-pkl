<?php

namespace App\Models;

use Database\Factories\RoomFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    /** @use HasFactory<RoomFactory> */
    use HasFactory;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_MAINTENANCE = 'maintenance';
    public const STATUS_INACTIVE = 'inactive';

    public const STATUSES = [
        self::STATUS_ACTIVE => 'Tersedia / Aktif',
        self::STATUS_MAINTENANCE => 'Maintenance',
        self::STATUS_INACTIVE => 'Nonaktif',
    ];

    public const ROOM_TYPES = [
        'ruang_kelas' => 'Ruang Kelas',
        'ruang_rapat' => 'Ruang Rapat',
        'auditorium' => 'Auditorium',
        'ruang_seminar' => 'Ruang Seminar',
        'laboratorium' => 'Laboratorium',
        'ruang_osce' => 'Ruang OSCE / Skill Lab',
        'ruang_lainnya' => 'Ruangan Lainnya',
    ];

    protected $fillable = [
        'building_id',
        'code',
        'name',
        'floor',
        'capacity',
        'room_type',
        'description',
        'image',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'room_facility')
            ->withPivot(['quantity', 'notes'])
            ->withTimestamps();
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function slotReservations(): HasMany
    {
        return $this->hasMany(RoomSlotReservation::class);
    }

    public function unavailabilities(): HasMany
    {
        return $this->hasMany(RoomUnavailability::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function roomTypeLabel(): string
    {
        return self::ROOM_TYPES[$this->room_type] ?? ucfirst(str_replace('_', ' ', $this->room_type));
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        return asset('storage/' . ltrim($this->image, '/'));
    }
}
