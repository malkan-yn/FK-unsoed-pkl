@extends('layouts.app')

@section('title', 'Laporan Penggunaan Ruangan')
@section('page-eyebrow', 'Analitik & Pelaporan Dekanat')
@section('page-title', 'Laporan Penggunaan Ruangan')
@section('page-subtitle', 'Rekapitulasi data peminjaman ruangan Fakultas Kedokteran UNSOED dengan ekspor PDF dan Excel.')

@section('content')
<div class="space-y-6">
    <!-- Filters & Export Actions -->
    <form method="GET" action="{{ route('admin.reports.index') }}" class="editorial-card p-5 space-y-4">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <div>
                <label class="input-label">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="input-field py-2 text-xs">
            </div>
            <div>
                <label class="input-label">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="input-field py-2 text-xs">
            </div>
            <div>
                <label class="input-label">Gedung</label>
                <select name="building_id" class="input-field py-2 text-xs">
                    <option value="">Semua Gedung</option>
                    @foreach($buildings as $b)
                        <option value="{{ $b->id }}" @selected(($filters['building_id'] ?? '') == $b->id)>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="input-label">Ruangan</label>
                <select name="room_id" class="input-field py-2 text-xs">
                    <option value="">Semua Ruangan</option>
                    @foreach($rooms as $r)
                        <option value="{{ $r->id }}" @selected(($filters['room_id'] ?? '') == $r->id)>{{ $r->code }} — {{ $r->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="input-label">Pemohon</label>
                <select name="user_id" class="input-field py-2 text-xs">
                    <option value="">Semua Pemohon</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" @selected(($filters['user_id'] ?? '') == $u->id)>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="input-label">Status</label>
                <select name="status" class="input-field py-2 text-xs">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $k => $v)
                        <option value="{{ $k }}" @selected(($filters['status'] ?? '') == $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#20251F]/10 pt-4">
            <div class="flex items-center gap-2">
                <button type="submit" class="btn-primary py-2 text-xs">
                    <i data-lucide="filter" class="h-3.5 w-3.5"></i> Tampilkan Laporan
                </button>
                <a href="{{ route('admin.reports.index') }}" class="btn-secondary py-2 text-xs">Reset</a>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.reports.pdf', request()->query()) }}" class="btn-danger py-2 text-xs">
                    <i data-lucide="file-text" class="h-3.5 w-3.5"></i> Ekspor PDF
                </a>
                <a href="{{ route('admin.reports.excel', request()->query()) }}" class="btn-accent py-2 text-xs">
                    <i data-lucide="file-spreadsheet" class="h-3.5 w-3.5"></i> Ekspor Excel (.xlsx)
                </a>
            </div>
        </div>
    </form>

    <!-- Editorial Report Summary Strip -->
    <div class="grid gap-4 lg:grid-cols-12">
        <div class="rounded-2xl border border-[#20251F]/15 bg-[#FFDF16] p-6 text-[#20251F] lg:col-span-3">
            <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#20251F]/70">Tingkat Utilisasi</p>
            <p class="mt-2 font-editorial text-5xl leading-none">{{ $summary['utilization_rate'] }}%</p>
            <p class="mt-2 text-xs font-semibold">{{ $summary['booked_slots_count'] }} dari {{ $summary['total_possible_slots'] }} slot kapasitas</p>
        </div>

        <div class="editorial-card grid grid-cols-3 divide-x divide-[#20251F]/10 p-6 lg:col-span-9">
            <div class="pr-4">
                <p class="eyebrow">Total Pengajuan</p>
                <p class="mt-2 font-editorial text-4xl text-[#153D32]">{{ $summary['total_bookings'] }}</p>
            </div>
            <div class="px-4">
                <p class="eyebrow">Disetujui / Selesai</p>
                <p class="mt-2 font-editorial text-4xl text-[#285B47]">{{ ($summary['by_status']['approved'] ?? 0) + ($summary['by_status']['completed'] ?? 0) }}</p>
            </div>
            <div class="pl-4">
                <p class="eyebrow">Ditolak / Batal</p>
                <p class="mt-2 font-editorial text-4xl text-rose-700">{{ ($summary['by_status']['rejected'] ?? 0) + ($summary['by_status']['cancelled'] ?? 0) }}</p>
            </div>
        </div>
    </div>

    <!-- Top Rooms & Status Breakdown -->
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="editorial-card p-6 lg:col-span-7">
            <h2 class="font-editorial text-2xl text-[#153D32]">Ruangan Paling Sering Digunakan</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F6F4EC] font-bold uppercase tracking-wider text-[#153D32]">
                        <tr>
                            <th class="px-4 py-3">Ruangan</th>
                            <th class="px-4 py-3">Gedung</th>
                            <th class="px-4 py-3 text-right">Booking</th>
                            <th class="px-4 py-3 text-right">Total Slot</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#20251F]/10">
                        @forelse($summary['top_rooms'] as $item)
                            <tr>
                                <td class="px-4 py-3 font-bold text-[#153D32]">{{ $item['room_code'] }} — {{ $item['room_name'] }}</td>
                                <td class="px-4 py-3 text-[#20251F]/70">{{ $item['building_name'] }}</td>
                                <td class="px-4 py-3 text-right font-bold text-[#153D32]">{{ $item['booking_count'] }}</td>
                                <td class="px-4 py-3 text-right text-[#20251F]/75">{{ $item['slot_count'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-[#20251F]/60">Belum ada data penggunaan ruangan pada filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="editorial-card p-6 lg:col-span-5">
            <h2 class="font-editorial text-2xl text-[#153D32]">Distribusi Status</h2>
            <div class="mt-4 space-y-2.5">
                @foreach($statuses as $key => $label)
                    <div class="flex items-center justify-between rounded-xl border border-[#20251F]/10 bg-[#F6F4EC]/70 px-4 py-2.5">
                        <x-status-badge :status="$key" />
                        <span class="font-editorial text-xl text-[#153D32]">{{ $summary['by_status'][$key] ?? 0 }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Usage History Table -->
    <div class="editorial-card overflow-hidden">
        <div class="border-b border-[#20251F]/10 px-6 py-4">
            <h2 class="font-editorial text-2xl text-[#153D32]">Riwayat Penggunaan &amp; Pengajuan</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F6F4EC] font-bold uppercase tracking-wider text-[#153D32]">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Ruangan</th>
                        <th class="px-4 py-3">Slot Waktu</th>
                        <th class="px-4 py-3">Kegiatan</th>
                        <th class="px-4 py-3">Pemohon</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#20251F]/10">
                    @forelse($summary['bookings'] as $booking)
                        <tr class="hover:bg-[#F6F4EC]/45">
                            <td class="px-4 py-3 font-mono font-bold text-[#153D32]">{{ $booking->booking_code }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $booking->booking_date?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">{{ $booking->room?->name }}</td>
                            <td class="px-4 py-3">{{ $booking->timeRangeSummary() }}</td>
                            <td class="px-4 py-3 font-semibold text-[#20251F]">{{ $booking->activity_name }}</td>
                            <td class="px-4 py-3">{{ $booking->user?->name }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$booking->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-[#20251F]/60">Tidak ada data pada filter yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
