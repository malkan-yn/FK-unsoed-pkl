<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use App\Models\TimeSlot;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportService
{
    public function __construct(
        protected SettingService $settings
    ) {
    }

    /**
     * @param array<string, mixed> $filters
     */
    public function buildFilteredQuery(array $filters): Builder
    {
        return Booking::query()
            ->with(['user', 'room.building', 'timeSlots', 'approver'])
            ->when(! empty($filters['start_date']), fn (Builder $q) => $q->whereDate('booking_date', '>=', $filters['start_date']))
            ->when(! empty($filters['end_date']), fn (Builder $q) => $q->whereDate('booking_date', '<=', $filters['end_date']))
            ->when(! empty($filters['building_id']), function (Builder $q) use ($filters) {
                $q->whereHas('room', fn (Builder $r) => $r->where('building_id', $filters['building_id']));
            })
            ->when(! empty($filters['room_id']), fn (Builder $q) => $q->where('room_id', $filters['room_id']))
            ->when(! empty($filters['user_id']), fn (Builder $q) => $q->where('user_id', $filters['user_id']))
            ->when(! empty($filters['status']), fn (Builder $q) => $q->where('status', $filters['status']))
            ->orderByDesc('booking_date')
            ->orderByDesc('created_at');
    }

    /**
     * @param array<string, mixed> $filters
     * @return array<string, mixed>
     */
    public function generateSummary(array $filters): array
    {
        $bookings = $this->buildFilteredQuery($filters)->get();

        $totalBookings = $bookings->count();
        $byStatus = [];
        foreach (array_keys(Booking::STATUSES) as $status) {
            $byStatus[$status] = $bookings->where('status', $status)->count();
        }

        $usedBookings = $bookings->whereIn('status', [Booking::STATUS_APPROVED, Booking::STATUS_COMPLETED]);

        $topRooms = $usedBookings
            ->groupBy('room_id')
            ->map(function (Collection $group) {
                /** @var Booking $first */
                $first = $group->first();
                $totalSlots = $group->sum(fn (Booking $b) => $b->timeSlots->count());

                return [
                    'room_id' => $first->room_id,
                    'room_code' => $first->room?->code ?? '-',
                    'room_name' => $first->room?->name ?? '-',
                    'building_name' => $first->room?->building?->name ?? '-',
                    'booking_count' => $group->count(),
                    'slot_count' => $totalSlots,
                ];
            })
            ->sortByDesc('booking_count')
            ->values();

        // Utilization rate calculation
        $startDate = ! empty($filters['start_date']) ? Carbon::parse($filters['start_date']) : now()->startOfMonth();
        $endDate = ! empty($filters['end_date']) ? Carbon::parse($filters['end_date']) : now()->endOfMonth();
        $daysCount = max(1, $startDate->diffInDays($endDate) + 1);

        $activeRoomsCount = Room::query()
            ->when(! empty($filters['room_id']), fn (Builder $q) => $q->where('id', $filters['room_id']))
            ->when(! empty($filters['building_id']), fn (Builder $q) => $q->where('building_id', $filters['building_id']))
            ->where('status', Room::STATUS_ACTIVE)
            ->count();

        $activeSlotsPerDay = max(1, TimeSlot::active()->count());
        $totalPossibleSlots = max(1, $activeRoomsCount * $daysCount * $activeSlotsPerDay);
        $bookedSlotsCount = $usedBookings->sum(fn (Booking $b) => $b->timeSlots->count());
        $utilizationRate = round(($bookedSlotsCount / $totalPossibleSlots) * 100, 1);

        return [
            'bookings' => $bookings,
            'total_bookings' => $totalBookings,
            'by_status' => $byStatus,
            'top_rooms' => $topRooms,
            'booked_slots_count' => $bookedSlotsCount,
            'total_possible_slots' => $totalPossibleSlots,
            'utilization_rate' => min(100, $utilizationRate),
        ];
    }

    /**
     * @param array<string, mixed> $filters
     */
    public function exportPdf(array $filters)
    {
        $summary = $this->generateSummary($filters);
        $facultyName = $this->settings->facultyName();

        $pdf = Pdf::loadView('reports.pdf', [
            'summary' => $summary,
            'filters' => $filters,
            'facultyName' => $facultyName,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        $filename = 'laporan-booking-ruangan-fk-unsoed-' . now()->format('Ymd-His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * @param array<string, mixed> $filters
     */
    public function exportExcel(array $filters): StreamedResponse
    {
        $summary = $this->generateSummary($filters);
        $facultyName = $this->settings->facultyName();

        $spreadsheet = new Spreadsheet();

        // Sheet 1: Riwayat & Data Pengajuan
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Booking');

        $sheet->setCellValue('A1', 'LAPORAN PENGGUNAAN RUANGAN - ' . strtoupper($facultyName));
        $sheet->mergeCells('A1:J1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);

        $periodText = 'Periode: ' . (! empty($filters['start_date']) ? $filters['start_date'] : 'Semua') . ' s.d. ' . (! empty($filters['end_date']) ? $filters['end_date'] : 'Semua');
        $sheet->setCellValue('A2', $periodText . ' | Dicetak: ' . now()->format('d/m/Y H:i'));
        $sheet->mergeCells('A2:J2');

        $headers = [
            'No',
            'Kode Booking',
            'Tanggal',
            'Gedung',
            'Ruangan',
            'Slot Waktu',
            'Kegiatan',
            'Pemohon',
            'Peserta',
            'Status',
        ];

        $headerRow = 4;
        foreach ($headers as $colIndex => $title) {
            $colLetter = chr(65 + $colIndex);
            $sheet->setCellValue("{$colLetter}{$headerRow}", $title);
        }

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'F6F4EC']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '153D32']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ];
        $sheet->getStyle("A{$headerRow}:J{$headerRow}")->applyFromArray($headerStyle);

        $row = 5;
        foreach ($summary['bookings'] as $idx => $booking) {
            $sheet->setCellValue("A{$row}", $idx + 1);
            $sheet->setCellValue("B{$row}", $booking->booking_code);
            $sheet->setCellValue("C{$row}", $booking->booking_date?->format('d/m/Y'));
            $sheet->setCellValue("D{$row}", $booking->room?->building?->name ?? '-');
            $sheet->setCellValue("E{$row}", $booking->room?->name ?? '-');
            $sheet->setCellValue("F{$row}", $booking->timeRangeSummary());
            $sheet->setCellValue("G{$row}", $booking->activity_name);
            $sheet->setCellValue("H{$row}", $booking->user?->name ?? '-');
            $sheet->setCellValue("I{$row}", $booking->participant_count);
            $sheet->setCellValue("J{$row}", $booking->statusLabel());
            $sheet->getStyle("A{$row}:J{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $row++;
        }

        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Sheet 2: Ringkasan & Statistik Ruangan
        $statSheet = $spreadsheet->createSheet();
        $statSheet->setTitle('Ringkasan Penggunaan');

        $statSheet->setCellValue('A1', 'RINGKASAN PENGGUNAAN RUANGAN');
        $statSheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);

        $statSheet->setCellValue('A3', 'Total Pengajuan');
        $statSheet->setCellValue('B3', $summary['total_bookings']);
        $statSheet->setCellValue('A4', 'Tingkat Utilisasi Ruangan (%)');
        $statSheet->setCellValue('B4', $summary['utilization_rate'] . '%');
        $statSheet->setCellValue('A5', 'Total Slot Terpakai (Approved/Completed)');
        $statSheet->setCellValue('B5', $summary['booked_slots_count']);

        $statusRow = 7;
        $statSheet->setCellValue("A{$statusRow}", 'Status');
        $statSheet->setCellValue("B{$statusRow}", 'Jumlah');
        $statSheet->getStyle("A{$statusRow}:B{$statusRow}")->getFont()->setBold(true);
        foreach ($summary['by_status'] as $statusKey => $count) {
            $statusRow++;
            $statSheet->setCellValue("A{$statusRow}", Booking::STATUSES[$statusKey] ?? $statusKey);
            $statSheet->setCellValue("B{$statusRow}", $count);
        }

        $roomRow = $statusRow + 2;
        $statSheet->setCellValue("A{$roomRow}", 'Ruangan Paling Sering Digunakan');
        $statSheet->getStyle("A{$roomRow}")->getFont()->setBold(true);
        $roomRow++;
        $statSheet->setCellValue("A{$roomRow}", 'Kode');
        $statSheet->setCellValue("B{$roomRow}", 'Ruangan');
        $statSheet->setCellValue("C{$roomRow}", 'Gedung');
        $statSheet->setCellValue("D{$roomRow}", 'Jumlah Booking');
        $statSheet->setCellValue("E{$roomRow}", 'Total Slot');
        $statSheet->getStyle("A{$roomRow}:E{$roomRow}")->applyFromArray($headerStyle);

        foreach ($summary['top_rooms'] as $item) {
            $roomRow++;
            $statSheet->setCellValue("A{$roomRow}", $item['room_code']);
            $statSheet->setCellValue("B{$roomRow}", $item['room_name']);
            $statSheet->setCellValue("C{$roomRow}", $item['building_name']);
            $statSheet->setCellValue("D{$roomRow}", $item['booking_count']);
            $statSheet->setCellValue("E{$roomRow}", $item['slot_count']);
        }

        foreach (range('A', 'E') as $col) {
            $statSheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'laporan-booking-ruangan-fk-unsoed-' . now()->format('Ymd-His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
