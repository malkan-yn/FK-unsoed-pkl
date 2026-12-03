<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Building;
use App\Models\Room;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {
    }

    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $summary = $this->reportService->generateSummary($filters);

        $buildings = Building::orderBy('name')->get();
        $rooms = Room::with('building')->orderBy('code')->get();
        $users = User::orderBy('name')->get();
        $statuses = Booking::STATUSES;

        return view('admin.reports.index', compact(
            'filters',
            'summary',
            'buildings',
            'rooms',
            'users',
            'statuses'
        ));
    }

    public function exportPdf(Request $request)
    {
        return $this->reportService->exportPdf($this->extractFilters($request));
    }

    public function exportExcel(Request $request)
    {
        return $this->reportService->exportExcel($this->extractFilters($request));
    }

    /**
     * @return array<string, mixed>
     */
    protected function extractFilters(Request $request): array
    {
        return $request->only([
            'start_date',
            'end_date',
            'building_id',
            'room_id',
            'user_id',
            'status',
        ]);
    }
}
