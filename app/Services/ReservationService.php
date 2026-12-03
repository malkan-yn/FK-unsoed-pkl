<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomSlotReservation;
use App\Models\RoomUnavailability;
use App\Models\TimeSlot;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    /**
     * Acquire exclusive slot locks inside an active database transaction.
     *
     * @param Collection<int, TimeSlot> $slots
     */
    public function acquireReservations(Booking $booking, Room $room, string $date, Collection $slots): void
    {
        // Lock the room row to serialize concurrent bookings targeting the same room.
        $lockedRoom = Room::whereKey($room->id)->lockForUpdate()->firstOrFail();

        if (! $lockedRoom->isActive()) {
            throw ValidationException::withMessages([
                'room_id' => 'Ruangan tidak lagi aktif untuk pemesanan.',
            ]);
        }

        $slotIds = $slots->pluck('id')->all();

        // Re-check maintenance/unavailability under lock.
        $unavailabilities = RoomUnavailability::query()
            ->where('room_id', $lockedRoom->id)
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->lockForUpdate()
            ->get();

        foreach ($slots as $slot) {
            $blocking = $unavailabilities->first(fn (RoomUnavailability $u) => $u->overlapsTimeSlot($slot));
            if ($blocking) {
                throw ValidationException::withMessages([
                    'time_slot_ids' => "Slot {$slot->name} sedang diblokir ({$blocking->reason}).",
                ]);
            }
        }

        // Re-check existing reservations under lock.
        $existing = RoomSlotReservation::query()
            ->where('room_id', $lockedRoom->id)
            ->whereDate('booking_date', $date)
            ->whereIn('time_slot_id', $slotIds)
            ->lockForUpdate()
            ->get();

        if ($existing->isNotEmpty()) {
            throw ValidationException::withMessages([
                'time_slot_ids' => 'Satu atau lebih slot waktu yang dipilih baru saja dipesan oleh pengguna lain.',
            ]);
        }

        try {
            foreach ($slots as $slot) {
                RoomSlotReservation::create([
                    'room_id' => $lockedRoom->id,
                    'booking_date' => $date,
                    'time_slot_id' => $slot->id,
                    'booking_id' => $booking->id,
                ]);
            }
        } catch (QueryException $e) {
            // Database unique constraint (room_id, booking_date, time_slot_id) protection
            throw ValidationException::withMessages([
                'time_slot_ids' => 'Terjadi bentrok jadwal bersamaan pada slot yang dipilih. Silakan pilih slot lain.',
            ]);
        }
    }

    public function releaseReservations(Booking $booking): int
    {
        return RoomSlotReservation::where('booking_id', $booking->id)->delete();
    }

    public function hasValidReservations(Booking $booking): bool
    {
        $booking->loadMissing('timeSlots');
        $expectedCount = $booking->timeSlots->count();

        if ($expectedCount === 0) {
            return false;
        }

        $slotIds = $booking->timeSlots->pluck('id')->all();

        $activeCount = RoomSlotReservation::query()
            ->where('booking_id', $booking->id)
            ->where('room_id', $booking->room_id)
            ->whereDate('booking_date', $booking->booking_date->toDateString())
            ->whereIn('time_slot_id', $slotIds)
            ->count();

        return $activeCount === $expectedCount;
    }
}
