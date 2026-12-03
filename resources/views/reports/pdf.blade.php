<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penggunaan Ruangan - FK UNSOED</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #20251F; }
        .header { border-bottom: 3px solid #153D32; padding-bottom: 10px; margin-bottom: 14px; }
        .header h1 { margin: 0; font-size: 15px; color: #153D32; }
        .header p { margin: 3px 0 0; font-size: 10px; color: #285B47; }
        .kpi-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .kpi-table td { border: 1px solid #d4d0c3; padding: 8px; width: 25%; background: #F6F4EC; }
        .kpi-label { font-size: 8.5px; color: #285B47; text-transform: uppercase; font-weight: bold; }
        .kpi-value { font-size: 14px; font-weight: bold; color: #153D32; margin-top: 2px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.data th { background: #153D32; color: #F6F4EC; padding: 6px; text-align: left; font-size: 9px; }
        table.data td { border: 1px solid #d4d0c3; padding: 5px 6px; font-size: 9px; vertical-align: top; }
        .section-title { font-size: 11px; font-weight: bold; color: #153D32; margin: 14px 0 6px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PENGGUNAAN RUANGAN — {{ strtoupper($facultyName) }}</h1>
        <p>
            Periode: {{ !empty($filters['start_date']) ? $filters['start_date'] : 'Semua' }} s.d. {{ !empty($filters['end_date']) ? $filters['end_date'] : 'Semua' }}
            &nbsp;|&nbsp; Dicetak pada: {{ $generatedAt->format('d/m/Y H:i') }} WIB
        </p>
    </div>

    <table class="kpi-table">
        <tr>
            <td>
                <div class="kpi-label">Total Pengajuan</div>
                <div class="kpi-value">{{ $summary['total_bookings'] }}</div>
            </td>
            <td>
                <div class="kpi-label">Tingkat Utilisasi</div>
                <div class="kpi-value">{{ $summary['utilization_rate'] }}%</div>
            </td>
            <td>
                <div class="kpi-label">Disetujui / Selesai</div>
                <div class="kpi-value">{{ ($summary['by_status']['approved'] ?? 0) + ($summary['by_status']['completed'] ?? 0) }}</div>
            </td>
            <td>
                <div class="kpi-label">Ditolak / Dibatalkan</div>
                <div class="kpi-value">{{ ($summary['by_status']['rejected'] ?? 0) + ($summary['by_status']['cancelled'] ?? 0) }}</div>
            </td>
        </tr>
    </table>

    @if($summary['top_rooms']->isNotEmpty())
        <div class="section-title">Ruangan Paling Sering Digunakan</div>
        <table class="data">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Ruangan</th>
                    <th>Gedung</th>
                    <th>Jumlah Booking</th>
                    <th>Total Slot Terpakai</th>
                </tr>
            </thead>
            <tbody>
                @foreach($summary['top_rooms'] as $r)
                    <tr>
                        <td>{{ $r['room_code'] }}</td>
                        <td>{{ $r['room_name'] }}</td>
                        <td>{{ $r['building_name'] }}</td>
                        <td>{{ $r['booking_count'] }}</td>
                        <td>{{ $r['slot_count'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="section-title">Daftar Riwayat Pengajuan &amp; Penggunaan Ruangan</div>
    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Ruangan</th>
                <th>Slot Waktu</th>
                <th>Kegiatan</th>
                <th>Pemohon</th>
                <th>Peserta</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($summary['bookings'] as $idx => $b)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $b->booking_code }}</td>
                    <td>{{ $b->booking_date?->format('d/m/Y') }}</td>
                    <td>{{ $b->room?->code }} - {{ $b->room?->name }}</td>
                    <td>{{ $b->timeRangeSummary() }}</td>
                    <td>{{ $b->activity_name }}</td>
                    <td>{{ $b->user?->name }}</td>
                    <td>{{ $b->participant_count }}</td>
                    <td>{{ $b->statusLabel() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;">Tidak ada data pengajuan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
