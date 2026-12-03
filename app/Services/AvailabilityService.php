<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomSlotReservation;
use App\Models\RoomUnavailability;
use App\Models\TimeSlot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class AvailabilityService
{
    public function __construct(
        protected SettingService $settings
    ) {
    }

    /**
     * Get detailed slot availability for a given room and date.
     *
     * @return array<string, mixed>
     */
    public function getRoomAvailabilityForDate(Room $room, string $date, ?User $user = null): array
    {
        $room->loadMissing('building');

        $targetDate = Carbon::parse($date)->startOfDay();
        $today = now()->startOfDay();
        $minDate = $today->copy()->addDays($this->settings->minBookingDaysAhead());
        $maxDate = $today->copy()->addDays($this->settings->maxBookingDaysAhead());

        $roomBlockReason = $this->resolveRoomLevelBlockReason($room, $targetDate, $today, $minDate, $maxDate, $user);

        $slots = TimeSlot::active()->ordered()->get();

        $reservations = RoomSlotReservation::query()
            ->with('booking:id,status,booking_code')
            ->where('room_id', $room->id)
            ->whereDate('booking_date', $targetDate->toDateString())
            ->get()
            ->keyBy('time_slot_id');

        $unavailabilities = RoomUnavailability::query()
            ->where('room_id', $room->id)
            ->whereDate('start_date', '<=', $targetDate->toDateString())
            ->whereDate('end_date', '>=', $targetDate->toDateString())
            ->get();

        $now = now();

        $evaluatedSlots = $slots->map(function (TimeSlot $slot) use ($roomBlockReason, $targetDate, $today, $now, $reservations, $unavailabilities) {
            $status = 'available';
            $reason = null;
            $bookingStatus = null;

            if ($roomBlockReason !== null) {
                $status = 'room_unavailable';
                $reason = $roomBlockReason;
            } elseif ($targetDate->equalTo($today)) {
                $slotStart = Carbon::parse($targetDate->toDateString() . ' ' . $slot->start_time);
                if ($now->greaterThanOrEqualTo($slotStart)) {
                    $status = 'past';
                    $reason = 'Waktu slot sudah dimulai atau terlewat.';
                }
            }

            if ($status === 'available') {
                /** @var RoomUnavailability|null $blocking */
                $blocking = $unavailabilities->first(fn (RoomUnavailability $u) => $u->overlapsTimeSlot($slot));
                if ($blocking) {
                    $status = 'maintenance';
                    $reason = $blocking->typeLabel() . ': ' . $blocking->reason;
                }
            }

            if ($status === 'available' && $reservations->has($slot->id)) {
                $reservation = $reservations->get($slot->id);
                $bookingStatus = $reservation->booking?->status;
                $status = 'booked';
                $reason = $bookingStatus === Booking::STATUS_APPROVED
                    ? 'Sudah disetujui untuk kegiatan lain.'
                    : 'Sedang ditahan oleh pengajuan Pending.';
            }

            return [
                'id' => $slot->id,
                'name' => $slot->name,
                'start_time' => $slot->startTimeShort(),
                'end_time' => $slot->endTimeShort(),
                'formatted_range' => $slot->formattedRange(),
                'is_available' => $status === 'available',
                'status' => $status,
                'booking_status' => $bookingStatus,
                'reason' => $reason,
            ];
        });

        return [
            'room_id' => $room->id,
            'date' => $targetDate->toDateString(),
            'room_available' => $roomBlockReason === null,
            'room_block_reason' => $roomBlockReason,
            'slots' => $evaluatedSlots->values()->all(),
            'available_count' => $evaluatedSlots->where('is_available', true)->count(),
        ];
    }

    /**
     * Validate booking request parameters against room status, capacity, date policy, maintenance, and active slots.
     *
     * @param list<int> $timeSlotIds
     * @return \Illuminate\Support\Collection<int, TimeSlot>
     */
    public function validateBookingInputs(Room $room, string $date, array $timeSlotIds, int $participantCount, User $user)
    {
        $room->loadMissing('building');

        $targetDate = Carbon::parse($date)->startOfDay();
        $today = now()->startOfDay();
        $minDate = $today->copy()->addDays($this->settings->minBookingDaysAhead());
        $maxDate = $today->copy()->addDays($this->settings->maxBookingDaysAhead());

        $roomBlockReason = $this->resolveRoomLevelBlockReason($room, $targetDate, $today, $minDate, $maxDate, $user);
        if ($roomBlockReason !== null) {
            throw ValidationException::withMessages(['room_id' => $roomBlockReason]);
        }

        if ($participantCount < 1) {
            throw ValidationException::withMessages([
                'participant_count' => 'Jumlah peserta minimal 1 orang.',
            ]);
        }

        if ($participantCount > $room->capacity) {
            throw ValidationException::withMessages([
                'participant_count' => "Jumlah peserta ({$participantCount}) melebihi kapasitas ruangan ({$room->capacity} orang).",
            ]);
        }

        $uniqueSlotIds = array_values(array_unique(array_map('intval', $timeSlotIds)));
        if (empty($uniqueSlotIds)) {
            throw ValidationException::withMessages([
                'time_slot_ids' => 'Pilih minimal satu slot waktu.',
            ]);
        }

        $maxSlots = $this->settings->maxSlotsPerBooking();
        if (count($uniqueSlotIds) > $maxSlots) {
            throw ValidationException::withMessages([
                'time_slot_ids' => "Maksimal pemilihan slot dalam satu pengajuan adalah {$maxSlots} slot.",
            ]);
        }

        $slots = TimeSlot::active()
            ->whereIn('id', $uniqueSlotIds)
            ->ordered()
            ->get();

        if ($slots->count() !== count($uniqueSlotIds)) {
            throw ValidationException::withMessages([
                'time_slot_ids' => 'Terdapat slot waktu yang tidak valid atau sudah dinonaktifkan.',
            ]);
        }

        // Check if any selected slots overlap each other (defense in depth)
        $ordered = $slots->values();
        for ($i = 0; $i < $ordered->count() - 1; $i++) {
            if ($ordered[$i]->end_time > $ordered[$i + 1]->start_time) {
                throw ValidationException::withMessages([
                    'time_slot_ids' => 'Slot waktu yang dipilih saling bertabrakan.',
                ]);
            }
        }

        // Re-check past slot on same day
        if ($targetDate->equalTo($today)) {
            $now = now();
            foreach ($slots as $slot) {
                $slotStart = Carbon::parse($targetDate->toDateString() . ' ' . $slot->start_time);
                if ($now->greaterThanOrEqualTo($slotStart)) {
                    throw ValidationException::withMessages([
                        'time_slot_ids' => "Slot {$slot->name} ({$slot->formattedRange()}) sudah melewati waktu mulai.",
                    ]);
                }
            }
        }

        // Check room unavailabilities
        $unavailabilities = RoomUnavailability::query()
            ->where('room_id', $room->id)
            ->whereDate('start_date', '<=', $targetDate->toDateString())
            ->whereDate('end_date', '>=', $targetDate->toDateString())
            ->get();

        foreach ($slots as $slot) {
            $blocking = $unavailabilities->first(fn (RoomUnavailability $u) => $u->overlapsTimeSlot($slot));
            if ($blocking) {
                throw ValidationException::withMessages([
                    'time_slot_ids' => "Slot {$slot->name} tidak tersedia karena {$blocking->typeLabel()}: {$blocking->reason}.",
                ]);
            }
        }

        // Check active reservations
        $conflicts = RoomSlotReservation::query()
            ->where('room_id', $room->id)
            ->whereDate('booking_date', $targetDate->toDateString())
            ->whereIn('time_slot_id', $uniqueSlotIds)
            ->with('timeSlot')
            ->get();

        if ($conflicts->isNotEmpty()) {
            $names = $conflicts->map(fn ($r) => $r->timeSlot?->name ?? ('#' . $r->time_slot_id))->implode(', ');
            throw ValidationException::withMessages([
                'time_slot_ids' => "Slot berikut sudah dipesan pada tanggal tersebut: {$names}.",
            ]);
        }

        return $slots;
    }

    protected function resolveRoomLevelBlockReason(
        Room $room,
        Carbon $targetDate,
        Carbon $today,
        Carbon $minDate,
        Carbon $maxDate,
        ?User $user
    ): ?string {
        if (! $room->building || ! $room->building->is_active) {
            return 'Gedung untuk ruangan ini sedang tidak aktif.';
        }

        if (! $room->isActive()) {
            return 'Ruangan sedang berstatus ' . $room->statusLabel() . ' dan tidak dapat dipesan.';
        }

        if ($targetDate->lessThan($today)) {
            return 'Tanggal peminjaman tidak boleh di masa lalu.';
        }

        if ($targetDate->lessThan($minDate)) {
            $days = $this->settings->minBookingDaysAhead();
            return "Pengajuan minimal harus dilakukan {$days} hari sebelum tanggal penggunaan.";
        }

        if ($targetDate->greaterThan($maxDate)) {
            $days = $this->settings->maxBookingDaysAhead();
            return "Pengajuan maksimal hanya dapat dilakukan untuk {$days} hari ke depan.";
        }

        if ($user && $user->isMahasiswa()) {
            if (! $this->settings->allowMahasiswaBooking()) {
                return 'Kebijakan fakultas saat ini menonaktifkan pengajuan booking untuk Mahasiswa.';
            }

            $allowedTypes = $this->settings->mahasiswaAllowedRoomTypes();
            if (! in_array($room->room_type, $allowedTypes, true)) {
                return 'Jenis ruangan ' . $room->roomTypeLabel() . ' hanya dapat diajukan oleh Dosen/Staff atau Admin.';
            }
        }

        return null;
    }
}
