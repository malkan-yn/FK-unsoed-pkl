<?php

namespace App\Models;

use Database\Factories\RoomUnavailabilityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomUnavailability extends Model
{
    /** @use HasFactory<RoomUnavailabilityFactory> */
    use HasFactory;

    public const TYPE_MAINTENANCE = 'maintenance';
    public const TYPE_BLOCKED = 'blocked';
    public const TYPE_EVENT = 'event';

    public const TYPES = [
        self::TYPE_MAINTENANCE => 'Maintenance / Perbaikan',
        self::TYPE_BLOCKED => 'Pemblokiran Jadwal',
        self::TYPE_EVENT => 'Agenda Khusus Fakultas',
    ];

    protected $fillable = [
        'room_id',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'type',
        'reason',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }

    public function isFullDay(): bool
    {
        return empty($this->start_time) || empty($this->end_time);
    }

    public function overlapsTimeSlot(TimeSlot $slot): bool
    {
        if ($this->isFullDay()) {
            return true;
        }

        $unavailStart = substr((string) $this->start_time, 0, 8);
        $unavailEnd = substr((string) $this->end_time, 0, 8);
        $slotStart = substr((string) $slot->start_time, 0, 8);
        $slotEnd = substr((string) $slot->end_time, 0, 8);

        return $unavailStart < $slotEnd && $unavailEnd > $slotStart;
    }
}
