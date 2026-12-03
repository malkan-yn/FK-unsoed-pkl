<?php

namespace App\Models;

use Database\Factories\TimeSlotFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimeSlot extends Model
{
    /** @use HasFactory<TimeSlotFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'start_time',
        'end_time',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class, 'booking_time_slots')->withTimestamps();
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(RoomSlotReservation::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('start_time');
    }

    public function startTimeShort(): string
    {
        return substr((string) $this->start_time, 0, 5);
    }

    public function endTimeShort(): string
    {
        return substr((string) $this->end_time, 0, 5);
    }

    public function formattedRange(): string
    {
        return str_replace(':', '.', $this->startTimeShort()) . '–' . str_replace(':', '.', $this->endTimeShort());
    }
}
