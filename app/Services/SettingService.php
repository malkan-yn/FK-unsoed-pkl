<?php

namespace App\Services;

use App\Models\Room;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SettingService
{
    public function get(string $key, mixed $default = null): mixed
    {
        if (! Schema::hasTable('settings')) {
            return $default;
        }

        $setting = Setting::where('key', $key)->first();

        if (! $setting) {
            return $default;
        }

        return match ($setting->type) {
            'integer' => (int) $setting->value,
            'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode((string) $setting->value, true) ?? $default,
            default => $setting->value ?? $default,
        };
    }

    public function set(string $key, mixed $value): void
    {
        $setting = Setting::where('key', $key)->first();
        if (! $setting) {
            return;
        }

        $stored = match ($setting->type) {
            'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN) ? '1' : '0',
            'json' => json_encode(is_array($value) ? array_values($value) : []),
            default => (string) $value,
        };

        $setting->update(['value' => $stored]);
        Cache::forget("setting.{$key}");
    }

    public function allGrouped(): Collection
    {
        return Setting::orderBy('group')->orderBy('id')->get()->groupBy('group');
    }

    public function facultyName(): string
    {
        return (string) $this->get('faculty_name', 'Fakultas Kedokteran Universitas Jenderal Soedirman');
    }

    public function facultyShortName(): string
    {
        return (string) $this->get('faculty_short_name', 'FK UNSOED');
    }

    public function maxSlotsPerBooking(): int
    {
        return max(1, (int) $this->get('max_slots_per_booking', 4));
    }

    public function minBookingDaysAhead(): int
    {
        return max(0, (int) $this->get('min_booking_days_ahead', 0));
    }

    public function maxBookingDaysAhead(): int
    {
        return max(1, (int) $this->get('max_booking_days_ahead', 30));
    }

    public function cancellationDeadlineHours(): int
    {
        return max(0, (int) $this->get('cancellation_deadline_hours', 2));
    }

    public function allowMahasiswaBooking(): bool
    {
        return (bool) $this->get('allow_mahasiswa_booking', true);
    }

    /**
     * @return list<string>
     */
    public function mahasiswaAllowedRoomTypes(): array
    {
        $value = $this->get('mahasiswa_allowed_room_types', array_keys(Room::ROOM_TYPES));

        return is_array($value) ? $value : array_keys(Room::ROOM_TYPES);
    }

    public function notifyAdminOnNewBooking(): bool
    {
        return (bool) $this->get('notify_admin_on_new_booking', true);
    }

    public function notifyUserOnStatusChange(): bool
    {
        return (bool) $this->get('notify_user_on_status_change', true);
    }

    public function upcomingReminderHours(): int
    {
        return max(1, (int) $this->get('upcoming_reminder_hours', 24));
    }
}
