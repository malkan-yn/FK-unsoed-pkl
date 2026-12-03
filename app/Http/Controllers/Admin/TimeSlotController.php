<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TimeSlotRequest;
use App\Models\TimeSlot;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TimeSlotController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', TimeSlot::class);

        $timeSlots = TimeSlot::withCount(['bookings', 'reservations'])
            ->ordered()
            ->get();

        return view('admin.time-slots.index', compact('timeSlots'));
    }

    public function store(TimeSlotRequest $request): RedirectResponse
    {
        $this->authorize('create', TimeSlot::class);

        $data = $request->validated();
        $data['start_time'] = $data['start_time'] . ':00';
        $data['end_time'] = $data['end_time'] . ':00';
        $data['is_active'] = $request->boolean('is_active', true);

        TimeSlot::create($data);

        return back()->with('success', 'Slot waktu berhasil ditambahkan.');
    }

    public function update(TimeSlotRequest $request, TimeSlot $timeSlot): RedirectResponse
    {
        $this->authorize('update', $timeSlot);

        $data = $request->validated();
        $data['start_time'] = $data['start_time'] . ':00';
        $data['end_time'] = $data['end_time'] . ':00';
        $data['is_active'] = $request->boolean('is_active');

        $timeSlot->update($data);

        return back()->with('success', 'Slot waktu berhasil diperbarui.');
    }

    public function toggle(TimeSlot $timeSlot): RedirectResponse
    {
        $this->authorize('update', $timeSlot);

        $timeSlot->update(['is_active' => ! $timeSlot->is_active]);

        return back()->with('success', 'Status slot waktu berhasil diubah.');
    }

    public function destroy(TimeSlot $timeSlot): RedirectResponse
    {
        $this->authorize('delete', $timeSlot);

        if ($timeSlot->bookings()->exists() || $timeSlot->reservations()->exists()) {
            return back()->with('error', 'Slot waktu tidak dapat dihapus karena sudah pernah digunakan dalam pengajuan booking. Nonaktifkan slot jika tidak lagi dipakai.');
        }

        $timeSlot->delete();

        return back()->with('success', 'Slot waktu berhasil dihapus.');
    }
}
