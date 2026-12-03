<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Room;
use App\Models\RoomSlotReservation;
use App\Models\TimeSlot;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('dashboard');
        }

        $buildings = Building::active()->orderBy('name')->get();
        $featuredRooms = Room::with(['building', 'facilities'])
            ->where('status', Room::STATUS_ACTIVE)
            ->whereHas('building', fn ($q) => $q->where('is_active', true))
            ->orderByDesc('capacity')
            ->limit(4)
            ->get();

        $timeSlots = TimeSlot::active()->ordered()->get();
        $todayReservations = RoomSlotReservation::query()
            ->whereDate('booking_date', now()->toDateString())
            ->get()
            ->groupBy('room_id');

        $roomTypes = Room::ROOM_TYPES;

        return view('home', compact(
            'buildings',
            'featuredRooms',
            'timeSlots',
            'todayReservations',
            'roomTypes'
        ));
    }
}
