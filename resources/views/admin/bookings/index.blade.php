@extends('layouts.app')

@section('title', 'Manajemen Pengajuan Booking')
@section('page-eyebrow', 'Verifikasi & Persetujuan Dekanat')
@section('page-title', 'Manajemen Pengajuan Booking')
@section('page-subtitle', 'Verifikasi, setujui, atau tolak pengajuan peminjaman ruangan Fakultas Kedokteran UNSOED.')

@section('content')
<div class="space-y-6">
    <!-- Status Pill Tabs -->
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.bookings.index') }}" class="rounded-full px-4 py-2 text-xs font-bold transition {{ !request('status') ? 'bg-[#153D32] text-white' : 'border border-[#20251F]/15 bg-white text-[#20251F] hover:bg-[#F6F4EC]' }}">
            Semua ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="rounded-full px-4 py-2 text-xs font-bold transition {{ request('status') === 'pending' ? 'bg-[#FFDF16] text-[#20251F]' : 'border border-[#20251F]/15 bg-white text-[#20251F] hover:bg-[#FFDF16]/25' }}">
            Pending ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('admin.bookings.index', ['status' => 'approved']) }}" class="rounded-full px-4 py-2 text-xs font-bold transition {{ request('status') === 'approved' ? 'bg-[#285B47] text-white' : 'border border-[#20251F]/15 bg-white text-[#153D32] hover:bg-[#285B47]/10' }}">
            Disetujui ({{ $counts['approved'] }})
        </a>
        <a href="{{ route('admin.bookings.index', ['status' => 'rejected']) }}" class="rounded-full px-4 py-2 text-xs font-bold transition {{ request('status') === 'rejected' ? 'bg-rose-700 text-white' : 'border border-rose-200 bg-white text-rose-800 hover:bg-rose-50' }}">
            Ditolak ({{ $counts['rejected'] }})
        </a>
        <a href="{{ route('admin.bookings.index', ['status' => 'cancelled']) }}" class="rounded-full px-4 py-2 text-xs font-bold transition {{ request('status') === 'cancelled' ? 'bg-[#20251F] text-white' : 'border border-[#20251F]/15 bg-white text-[#20251F]/70 hover:bg-[#F6F4EC]' }}">
            Dibatalkan ({{ $counts['cancelled'] }})
        </a>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('admin.bookings.index') }}" class="editorial-card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode, kegiatan, pemohon..." class="input-field py-2 text-xs">
        <select name="building_id" class="input-field py-2 text-xs">
            <option value="">Semua Gedung</option>
            @foreach($buildings as $b)
                <option value="{{ $b->id }}" @selected(request('building_id') == $b->id)>{{ $b->name }}</option>
            @endforeach
        </select>
        <select name="room_id" class="input-field py-2 text-xs">
            <option value="">Semua Ruangan</option>
            @foreach($rooms as $r)
                <option value="{{ $r->id }}" @selected(request('room_id') == $r->id)>{{ $r->code }} — {{ $r->name }}</option>
            @endforeach
        </select>
        <select name="status" class="input-field py-2 text-xs">
            <option value="">Semua Status</option>
            @foreach($statuses as $k => $v)
                <option value="{{ $k }}" @selected(request('status') == $k)>{{ $v }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <a href="{{ route('admin.bookings.index') }}" class="btn-secondary flex-1 py-2 text-xs">Reset</a>
            <button type="submit" class="btn-primary flex-1 py-2 text-xs">Filter</button>
        </div>
    </form>

    <!-- Table -->
    <div class="editorial-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F6F4EC] text-[11px] font-bold uppercase tracking-wider text-[#153D32]">
                    <tr>
                        <th class="px-5 py-3.5">Pengajuan &amp; Pemohon</th>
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
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="font-bold text-[#153D32] hover:underline">
                                    {{ $booking->activity_name }}
                                </a>
                                <p class="text-xs text-[#20251F]/70">{{ $booking->user?->name }} ({{ $booking->user?->roleLabel() }})</p>
                                <p class="font-mono text-[11px] text-[#20251F]/45">{{ $booking->booking_code }}</p>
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
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn-primary px-4 py-1.5 text-xs">Periksa</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-xs text-[#20251F]/60">Tidak ada data pengajuan yang sesuai filter.</td>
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
