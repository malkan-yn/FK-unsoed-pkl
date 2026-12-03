@extends('layouts.app')

@section('title', 'Dashboard Admin Fakultas')
@section('page-eyebrow', 'Dekanat FK UNSOED · Operational Command')
@section('page-title', 'Dashboard Admin Fakultas')
@section('page-subtitle', 'Pusat kendali jadwal mingguan, antrean persetujuan pengajuan, dan utilisasi ruangan fakultas.')

@section('content')
<div class="space-y-6">
    <!-- Top Editorial Workspace Strip (No generic 4-card grid!) -->
    <div class="grid gap-5 lg:grid-cols-12">
        <!-- Single Restrained UNSOED Yellow Focal Card: Pending Queue Alert -->
        <div class="flex flex-col justify-between rounded-2xl border border-[#20251F]/15 bg-[#FFDF16] p-6 text-[#20251F] shadow-xs lg:col-span-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#20251F]/70">Antrean Persetujuan</p>
                    <p class="mt-2 font-editorial text-5xl leading-none">{{ $stats['pending_bookings'] }}</p>
                    <p class="mt-2 text-xs font-semibold text-[#20251F]/80">Pengajuan berstatus Pending menunggu keputusan Anda</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#20251F] text-[#FFDF16]">
                    <i data-lucide="clipboard-check" class="h-5 w-5"></i>
                </div>
            </div>
            <div class="mt-5 flex items-center justify-between border-t border-[#20251F]/15 pt-3.5 text-xs font-bold">
                <span>Total {{ $stats['total_bookings'] }} pengajuan tercatat</span>
                <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="inline-flex items-center gap-1 underline decoration-2 underline-offset-4 hover:opacity-75">
                    Periksa Antrean <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </div>

        <!-- Institutional Segmented Gauge + Space Summary -->
        <div class="editorial-card p-6 lg:col-span-8 flex flex-col justify-between">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="eyebrow">Okupansi Slot Hari Ini</p>
                    <div class="mt-1 flex items-baseline gap-3">
                        <span class="font-editorial text-4xl text-[#153D32]">{{ $todayOccupancyPercent }}%</span>
                        <span class="text-xs font-semibold text-[#20251F]/65">{{ $reservedTodayCount }} slot terpesan hari ini &bull; {{ $roomsInUse->count() }} ruang sedang berlangsung</span>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-4 text-xs">
                    <div class="rounded-xl bg-[#F6F4EC] px-3.5 py-2">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Gedung</span>
                        <span class="font-editorial text-lg text-[#153D32]">{{ $stats['total_buildings'] }}</span>
                    </div>
                    <div class="rounded-xl bg-[#F6F4EC] px-3.5 py-2">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Ruangan Aktif</span>
                        <span class="font-editorial text-lg text-[#153D32]">{{ $stats['active_rooms'] }}/{{ $stats['total_rooms'] }}</span>
                    </div>
                    <div class="rounded-xl bg-[#153D32] px-3.5 py-2 text-white">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-[#FFDF16]">Disetujui</span>
                        <span class="font-editorial text-lg">{{ $stats['approved_bookings'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Segmented Botanical Bar Gauge (inspired by editorial metrics visual) -->
            @php $segments = 20; $filledSegments = (int) round(($todayOccupancyPercent / 100) * $segments); @endphp
            <div class="mt-5">
                <div class="grid grid-cols-20 gap-1.5" aria-hidden="true">
                    @for($i = 1; $i <= $segments; $i++)
                        <div class="h-4 rounded-sm {{ $i <= $filledSegments ? ($i <= 10 ? 'bg-[#153D32]' : 'bg-[#285B47]') : 'bg-[#ECE8DA]' }}"></div>
                    @endfor
                </div>
                <div class="mt-2 flex items-center justify-between text-[11px] font-medium text-[#20251F]/55">
                    <span>0% Kapasitas Harian</span>
                    <span>Ditolak: {{ $stats['rejected_bookings'] }} &bull; Disetujui: {{ $stats['approved_bookings'] }}</span>
                    <span>100%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Split Workspace: Central Calendar (8 cols) + Approval Queue & Activity Timeline (4 cols) -->
    <div class="grid gap-6 lg:grid-cols-12">
        <!-- Left 8 Columns: Central 7-Day Calendar Workspace & Top Room Usage -->
        <div class="space-y-6 lg:col-span-8">
            <div class="editorial-card p-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#20251F]/10 pb-4">
                    <div>
                        <p class="eyebrow">Central Calendar Workspace</p>
                        <h2 class="mt-1 font-editorial text-2xl text-[#153D32]">Agenda Ruangan 7 Hari ke Depan</h2>
                    </div>
                    <a href="{{ route('calendar.index') }}" class="btn-secondary px-4 py-2 text-xs">
                        <span>Buka Kalender Penuh</span>
                        <i data-lucide="calendar-days" class="h-3.5 w-3.5 text-[#285B47]"></i>
                    </a>
                </div>

                <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-7">
                    @for($d = 0; $d < 7; $d++)
                        @php
                            $day = now()->addDays($d);
                            $key = $day->toDateString();
                            $items = $weeklyBookings->get($key, collect());
                        @endphp
                        <div class="flex flex-col rounded-xl border p-3 {{ $d === 0 ? 'border-[#153D32] bg-[#F6F4EC]' : 'border-[#20251F]/10 bg-white' }}">
                            <div class="flex items-center justify-between border-b border-[#20251F]/10 pb-2">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider {{ $d === 0 ? 'text-[#285B47]' : 'text-[#20251F]/55' }}">{{ $day->translatedFormat('D') }}</p>
                                    <p class="font-editorial text-xl leading-none text-[#153D32]">{{ $day->format('d') }}</p>
                                </div>
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $items->isNotEmpty() ? 'bg-[#153D32] text-[#FFDF16]' : 'bg-[#ECE8DA] text-[#20251F]/60' }}">
                                    {{ $items->count() }}
                                </span>
                            </div>

                            <div class="mt-2.5 flex-1 space-y-1.5">
                                @forelse($items->take(3) as $b)
                                    <a href="{{ route('admin.bookings.show', $b) }}"
                                       class="block rounded-lg border px-2 py-1.5 text-[11px] transition {{ $b->isApproved() ? 'border-[#285B47]/25 bg-[#285B47]/10 text-[#153D32] hover:bg-[#285B47]/20' : 'border-[#20251F]/15 bg-[#FFDF16]/25 text-[#20251F] hover:bg-[#FFDF16]/45' }}">
                                        <p class="truncate font-bold">{{ $b->room?->code }}</p>
                                        <p class="truncate text-[10px] opacity-80">{{ $b->activity_name }}</p>
                                    </a>
                                @empty
                                    <p class="py-4 text-center text-[10px] text-[#20251F]/40">Kosong</p>
                                @endforelse
                                @if($items->count() > 3)
                                    <a href="{{ route('calendar.index', ['view' => 'week', 'date' => $key]) }}" class="block text-center text-[10px] font-bold text-[#285B47] hover:underline">
                                        +{{ $items->count() - 3 }} lainnya
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Room Usage + Rooms Currently In Use -->
            <div class="grid gap-6 md:grid-cols-2">
                <div class="editorial-card p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="eyebrow">Live Status</p>
                            <h3 class="mt-1 font-editorial text-xl text-[#153D32]">Sedang Berlangsung</h3>
                        </div>
                        <span class="rounded-full bg-[#153D32] px-2.5 py-0.5 text-[11px] font-bold text-[#FFDF16]">
                            {{ $roomsInUse->count() }} Aktif
                        </span>
                    </div>
                    <div class="mt-4 space-y-2.5">
                        @forelse($roomsInUse as $res)
                            <div class="rounded-xl border border-[#20251F]/10 bg-[#F6F4EC]/70 p-3.5 text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-[#153D32]">{{ $res->room?->code }} — {{ $res->room?->name }}</span>
                                    <span class="font-mono text-[10px] font-semibold text-[#285B47]">{{ $res->timeSlot?->formattedRange() }}</span>
                                </div>
                                <p class="mt-1 font-medium text-[#20251F]">{{ $res->booking?->activity_name }}</p>
                                <p class="text-[11px] text-[#20251F]/60">Pemohon: {{ $res->booking?->user?->name }}</p>
                            </div>
                        @empty
                            <x-empty-state icon="door-closed" title="Tidak ada ruang aktif jam ini" description="Belum ada booking Disetujui yang berlangsung pada slot saat ini." />
                        @endforelse
                    </div>
                </div>

                <div class="editorial-card p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="eyebrow">Analitik Ruang</p>
                            <h3 class="mt-1 font-editorial text-xl text-[#153D32]">Paling Sering Digunakan</h3>
                        </div>
                        <a href="{{ route('admin.reports.index') }}" class="text-xs font-bold text-[#285B47] hover:underline">Laporan</a>
                    </div>

                    @php $maxRoomCount = max(1, $roomUsageStats->max('total_bookings') ?? 1); @endphp
                    <div class="mt-4 space-y-3.5">
                        @forelse($roomUsageStats as $row)
                            @php $pct = round(($row->total_bookings / $maxRoomCount) * 100); @endphp
                            <div>
                                <div class="flex items-center justify-between text-xs">
                                    <span class="truncate font-bold text-[#20251F]">{{ $row->room?->code }} — {{ $row->room?->name }}</span>
                                    <span class="shrink-0 font-mono font-bold text-[#153D32]">{{ $row->total_bookings }}x</span>
                                </div>
                                <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-[#ECE8DA]">
                                    <div class="h-full rounded-full bg-[#285B47]" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="py-6 text-center text-xs text-[#20251F]/55">Belum ada data penggunaan selesai/disetujui.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Right 4 Columns: Dedicated Approval Queue Panel & Activity Timeline -->
        <aside class="space-y-6 lg:col-span-4">
            <!-- Approval Queue Panel -->
            <div class="editorial-card p-6">
                <div class="flex items-center justify-between border-b border-[#20251F]/10 pb-3.5">
                    <div>
                        <p class="eyebrow">Approval Queue</p>
                        <h2 class="mt-0.5 font-editorial text-2xl text-[#153D32]">Menunggu Keputusan</h2>
                    </div>
                    <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="text-xs font-bold text-[#285B47] hover:underline">Semua</a>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse($pendingQueue as $pending)
                        <div class="rounded-2xl border border-[#20251F]/12 bg-[#F6F4EC]/75 p-4 transition hover:border-[#153D32]">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-mono text-[10px] font-bold text-[#285B47]">{{ $pending->booking_code }}</p>
                                    <a href="{{ route('admin.bookings.show', $pending) }}" class="mt-0.5 block truncate text-sm font-bold text-[#153D32] hover:underline">
                                        {{ $pending->activity_name }}
                                    </a>
                                </div>
                                <span class="shrink-0 rounded-full bg-[#FFDF16] px-2 py-0.5 text-[10px] font-extrabold text-[#20251F]">Pending</span>
                            </div>
                            <p class="mt-1.5 text-xs text-[#20251F]/75">
                                {{ $pending->room?->code }} &bull; {{ $pending->booking_date?->format('d M Y') }} ({{ $pending->timeSlots->count() }} slot)
                            </p>
                            <p class="mt-0.5 text-[11px] text-[#20251F]/60">Pemohon: {{ $pending->user?->name }}</p>

                            <div class="mt-3 flex items-center gap-2 border-t border-[#20251F]/10 pt-3">
                                <form method="POST" action="{{ route('admin.bookings.approve', $pending) }}" class="flex-1">
                                    @csrf
                                    <button type="submit" class="btn-primary w-full py-1.5 text-[11px]">Setujui</button>
                                </form>
                                <a href="{{ route('admin.bookings.show', $pending) }}" class="btn-secondary flex-1 py-1.5 text-[11px]">Periksa</a>
                            </div>
                        </div>
                    @empty
                        <x-empty-state icon="check-circle-2" title="Antrean bersih" description="Seluruh pengajuan booking telah diproses." />
                    @endforelse
                </div>
            </div>

            <!-- Activity Timeline -->
            <div class="editorial-card p-6">
                <p class="eyebrow">Aktivitas Terkini</p>
                <h3 class="mt-0.5 font-editorial text-xl text-[#153D32]">Timeline Pengajuan</h3>

                <div class="mt-4 space-y-4">
                    @forelse($recentBookings->take(5) as $item)
                        <div class="relative border-l-2 border-[#153D32]/15 pl-4">
                            <span class="absolute -left-[5px] top-1.5 h-2.5 w-2.5 rounded-full {{ $item->isApproved() ? 'bg-[#285B47]' : ($item->isPending() ? 'bg-[#FFDF16]' : 'bg-[#20251F]/40') }}"></span>
                            <div class="flex items-center justify-between gap-2">
                                <a href="{{ route('admin.bookings.show', $item) }}" class="truncate text-xs font-bold text-[#153D32] hover:underline">{{ $item->activity_name }}</a>
                                <span class="shrink-0 text-[10px] text-[#20251F]/50">{{ $item->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="mt-0.5 text-[11px] text-[#20251F]/65">{{ $item->user?->name }} &bull; {{ $item->room?->code }}</p>
                            <div class="mt-1">
                                <x-status-badge :status="$item->status" />
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-[#20251F]/55">Belum ada aktivitas pengajuan.</p>
                    @endforelse
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
