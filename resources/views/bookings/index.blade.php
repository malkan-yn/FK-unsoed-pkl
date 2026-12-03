@extends('layouts.app')

@section('title', 'Riwayat Booking Saya')
@section('page-eyebrow', 'Arsip Pengajuan Pribadi')
@section('page-title', 'Riwayat Booking Saya')
@section('page-subtitle', 'Pantau seluruh pengajuan peminjaman ruangan serta status persetujuan Admin Fakultas.')

@section('page-actions')
    @can('create', \App\Models\Booking::class)
        <a href="{{ route('bookings.create') }}" class="btn-primary px-5 py-2.5 text-xs">
            <i data-lucide="calendar-plus" class="h-4 w-4 text-[#FFDF16]"></i>
            <span>Ajukan Booking Baru</span>
        </a>
    @endcan
@endsection

@section('content')
<div class="space-y-6">
    <form method="GET" action="{{ route('bookings.index') }}" class="editorial-card flex flex-wrap items-center gap-3 p-4 sm:p-5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode booking, kegiatan, ruangan..." class="input-field py-2 text-xs sm:w-72">
        <select name="status" class="input-field py-2 text-xs sm:w-52">
            <option value="">Semua Status</option>
            @foreach($statuses as $k => $v)
                <option value="{{ $k }}" @selected(request('status') == $k)>{{ $v }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary py-2 text-xs">Filter</button>
        <a href="{{ route('bookings.index') }}" class="btn-secondary py-2 text-xs">Reset</a>
    </form>

    <div class="editorial-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F6F4EC] text-[11px] font-bold uppercase tracking-wider text-[#153D32]">
                    <tr>
                        <th class="px-5 py-3.5">Kode &amp; Kegiatan</th>
                        <th class="px-5 py-3.5">Ruangan</th>
                        <th class="px-5 py-3.5">Tanggal &amp; Slot</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#20251F]/10">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-[#F6F4EC]/45">
                            <td class="px-5 py-4">
                                <a href="{{ route('bookings.show', $booking) }}" class="font-bold text-[#153D32] hover:underline">
                                    {{ $booking->activity_name }}
                                </a>
                                <p class="mt-0.5 font-mono text-xs text-[#20251F]/55">{{ $booking->booking_code }} &bull; {{ $booking->participant_count }} peserta</p>
                            </td>
                            <td class="px-5 py-4 text-xs">
                                <p class="font-bold text-[#20251F]">{{ $booking->room?->name }}</p>
                                <p class="text-[#20251F]/60">{{ $booking->room?->building?->name }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-[#20251F]/75">
                                <p class="font-bold text-[#153D32]">{{ $booking->booking_date?->format('d M Y') }}</p>
                                <p class="text-[#20251F]/60">{{ $booking->timeRangeSummary() }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <x-status-badge :status="$booking->status" />
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('bookings.show', $booking) }}" class="btn-secondary px-4 py-1.5 text-xs">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-xs text-[#20251F]/60">Belum ada pengajuan booking.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bookings->hasPages())
            <div class="border-t border-[#20251F]/10 px-5 py-3">{{ $bookings->links() }}</div>
        @endif
    </div>
</div>
@endsection
