<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Services\NotificationService;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(
        protected SettingService $settings,
        protected NotificationService $notificationService
    ) {
    }

    public function index(): View
    {
        $groups = $this->settings->allGrouped();
        $roomTypes = Room::ROOM_TYPES;
        $allowedMahasiswaRoomTypes = $this->settings->mahasiswaAllowedRoomTypes();

        return view('admin.settings.index', compact('groups', 'roomTypes', 'allowedMahasiswaRoomTypes'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'faculty_name' => ['required', 'string', 'max:255'],
            'faculty_short_name' => ['required', 'string', 'max:50'],
            'max_slots_per_booking' => ['required', 'integer', 'min:1', 'max:12'],
            'min_booking_days_ahead' => ['required', 'integer', 'min:0', 'max:30'],
            'max_booking_days_ahead' => ['required', 'integer', 'min:1', 'max:365'],
            'cancellation_deadline_hours' => ['required', 'integer', 'min:0', 'max:72'],
            'upcoming_reminder_hours' => ['required', 'integer', 'min:1', 'max:168'],
            'mahasiswa_allowed_room_types' => ['nullable', 'array'],
            'mahasiswa_allowed_room_types.*' => ['string'],
        ]);

        foreach (['faculty_name', 'faculty_short_name', 'max_slots_per_booking', 'min_booking_days_ahead', 'max_booking_days_ahead', 'cancellation_deadline_hours', 'upcoming_reminder_hours'] as $key) {
            $this->settings->set($key, $validated[$key]);
        }

        $this->settings->set('allow_mahasiswa_booking', $request->boolean('allow_mahasiswa_booking'));
        $this->settings->set('notify_admin_on_new_booking', $request->boolean('notify_admin_on_new_booking'));
        $this->settings->set('notify_user_on_status_change', $request->boolean('notify_user_on_status_change'));
        $this->settings->set('mahasiswa_allowed_room_types', $validated['mahasiswa_allowed_room_types'] ?? []);

        return back()->with('success', 'Konfigurasi sistem dan kebijakan fakultas berhasil disimpan.');
    }

    public function sendReminders(): RedirectResponse
    {
        $count = $this->notificationService->sendUpcomingReminders();

        return back()->with('success', "Berhasil mengirim {$count} notifikasi pengingat kegiatan mendatang.");
    }
}
