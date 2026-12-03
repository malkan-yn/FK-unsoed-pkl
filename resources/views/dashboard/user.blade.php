@extends('layouts.editorial')

@section('title', 'Dashboard Peminjaman Ruangan')
@section('full_bleed', 'true')

@section('content')
    <!-- Personal Activity & Reservation Strip -->
    <section class="border-b border-[#20251F]/10 bg-white">
        <div class="mx-auto max-w-7xl px-5 py-6 sm:px-8">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                <div>
                    <p class="eyebrow">Dashboard Peminjaman Ruangan</p>
                    <h2 class="mt-1 font-editorial text-2xl text-[#153D32] sm:text-3xl">
                        Selamat datang, {{ auth()->user()->name }}
                    </h2>
                    <p class="mt-0.5 text-xs text-[#20251F]/65">
                        {{ auth()->user()->roleLabel() }} &bull; {{ auth()->user()->unit ?? 'Fakultas Kedokteran UNSOED' }}
                    </p>
                </div>

                <!-- Compact Editorial Metrics Strip -->
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('bookings.index') }}" class="rounded-2xl border border-[#20251F]/12 bg-[#F6F4EC] px-4 py-2.5 text-center transition hover:border-[#153D32]">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-[#20251F]/60">Total</span>
                        <span class="font-editorial text-xl text-[#153D32]">{{ $stats['total'] }}</span>
                    </a>
                    <a href="{{ route('bookings.index', ['status' => 'pending']) }}" class="rounded-2xl border border-[#20251F]/15 bg-[#FFDF16]/30 px-4 py-2.5 text-center transition hover:brightness-95">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-[#20251F]/70">Pending</span>
                        <span class="font-editorial text-xl text-[#20251F]">{{ $stats['pending'] }}</span>
                    </a>
                    <a href="{{ route('bookings.index', ['status' => 'approved']) }}" class="rounded-2xl border border-[#153D32] bg-[#153D32] px-4 py-2.5 text-center text-white transition hover:bg-[#285B47]">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-[#FFDF16]">Disetujui</span>
                        <span class="font-editorial text-xl text-white">{{ $stats['approved'] }}</span>
                    </a>
                </div>
            </div>

            @if($upcomingBookings->isNotEmpty() || $recentBookings->isNotEmpty())
                <div class="mt-6 grid gap-6 border-t border-[#20251F]/10 pt-6 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-[#285B47]">Jadwal Mendatang Anda</h3>
                            <a href="{{ route('calendar.index') }}" class="text-xs font-semibold text-[#153D32] hover:underline">Buka Kalender</a>
                        </div>
                        <div class="mt-3 space-y-2.5">
                            @forelse($upcomingBookings->take(3) as $booking)
                                <a href="{{ route('bookings.show', $booking) }}" class="flex items-center justify-between gap-3 rounded-xl border border-[#20251F]/12 bg-[#F6F4EC]/55 p-3.5 transition hover:border-[#153D32]">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-[#153D32]">{{ $booking->activity_name }}</p>
                                        <p class="truncate text-xs text-[#20251F]/65">{{ $booking->room?->name }} &bull; {{ $booking->booking_date?->format('d M Y') }}</p>
                                    </div>
                                    <x-status-badge :status="$booking->status" />
                                </a>
                            @empty
                                <p class="rounded-xl border border-dashed border-[#20251F]/15 p-4 text-xs text-[#20251F]/60">Belum ada jadwal mendatang.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-[#285B47]">Riwayat Pengajuan Terbaru</h3>
                            <a href="{{ route('bookings.index') }}" class="text-xs font-semibold text-[#153D32] hover:underline">Lihat Semua</a>
                        </div>
                        <div class="mt-3 overflow-x-auto rounded-xl border border-[#20251F]/12">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-[#F6F4EC] text-[10px] font-bold uppercase tracking-wider text-[#153D32]">
                                    <tr>
                                        <th class="px-4 py-2.5">Kegiatan</th>
                                        <th class="px-4 py-2.5">Ruangan</th>
                                        <th class="px-4 py-2.5">Tanggal</th>
                                        <th class="px-4 py-2.5">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#20251F]/10">
                                    @forelse($recentBookings->take(4) as $item)
                                        <tr class="hover:bg-[#F6F4EC]/40">
                                            <td class="px-4 py-2.5">
                                                <a href="{{ route('bookings.show', $item) }}" class="font-bold text-[#153D32] hover:underline">{{ $item->activity_name }}</a>
                                                <span class="block font-mono text-[10px] text-[#20251F]/55">{{ $item->booking_code }}</span>
                                            </td>
                                            <td class="px-4 py-2.5 text-[#20251F]/75">{{ $item->room?->name }}</td>
                                            <td class="px-4 py-2.5 whitespace-nowrap text-[#20251F]/75">{{ $item->booking_date?->format('d M Y') }}</td>
                                            <td class="px-4 py-2.5"><x-status-badge :status="$item->status" /></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-6 text-center text-[#20251F]/55">Belum ada riwayat booking.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    @include('partials.editorial-homepage-sections')
@endsection
