@extends('layouts.app')

@section('title', 'Kalender Ketersediaan Ruangan')
@section('page-eyebrow', 'Jadwal Terpadu Fakultas Kedokteran UNSOED')
@section('page-title', 'Kalender Penggunaan & Ketersediaan')
@section('page-subtitle', 'Pantau jadwal pemakaian seluruh ruangan secara bulanan maupun mingguan dengan privasi data sesuai hak akses.')

@section('content')
<div class="space-y-6" x-data="{ detailEvent: null }">
    <!-- Filter & View Switcher -->
    <div class="editorial-card p-5 sm:p-6">
        <form method="GET" action="{{ route('calendar.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <input type="hidden" name="date" value="{{ $referenceDate->toDateString() }}">
            <input type="hidden" name="view" value="{{ $viewMode }}">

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
                <option value="">Status Aktif (Pending/Approved/Selesai)</option>
                @foreach($statuses as $k => $v)
                    <option value="{{ $k }}" @selected(request('status') == $k)>{{ $v }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="btn-primary flex-1 py-2 text-xs">Terapkan</button>
                <a href="{{ route('calendar.index', ['view' => $viewMode]) }}" class="btn-secondary py-2 text-xs">Reset</a>
            </div>

            <div class="flex items-center justify-end gap-2 lg:col-span-2">
                <a href="{{ route('calendar.index', array_merge(request()->query(), ['view' => 'month'])) }}"
                   class="rounded-full px-4 py-2 text-xs font-bold transition {{ $viewMode === 'month' ? 'bg-[#153D32] text-white' : 'border border-[#20251F]/18 bg-white text-[#20251F]' }}">
                    Bulanan
                </a>
                <a href="{{ route('calendar.index', array_merge(request()->query(), ['view' => 'week'])) }}"
                   class="rounded-full px-4 py-2 text-xs font-bold transition {{ $viewMode === 'week' ? 'bg-[#153D32] text-white' : 'border border-[#20251F]/18 bg-white text-[#20251F]' }}">
                    Mingguan
                </a>
            </div>
        </form>

        <!-- Navigation + Legend -->
        <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-t border-[#20251F]/10 pt-4">
            <div class="flex items-center gap-2">
                <a href="{{ route('calendar.index', array_merge(request()->query(), ['date' => $prevDate])) }}" class="btn-secondary px-3 py-1.5 text-xs">
                    <i data-lucide="chevron-left" class="h-4 w-4"></i>
                </a>
                <span class="min-w-44 text-center font-editorial text-xl text-[#153D32]">
                    @if($viewMode === 'week')
                        {{ $periodStart->format('d M') }} – {{ $periodEnd->format('d M Y') }}
                    @else
                        {{ $referenceDate->translatedFormat('F Y') }}
                    @endif
                </span>
                <a href="{{ route('calendar.index', array_merge(request()->query(), ['date' => $nextDate])) }}" class="btn-secondary px-3 py-1.5 text-xs">
                    <i data-lucide="chevron-right" class="h-4 w-4"></i>
                </a>
                <a href="{{ route('calendar.index', array_merge(request()->query(), ['date' => now()->toDateString()])) }}" class="btn-secondary px-4 py-1.5 text-xs">Hari Ini</a>
            </div>

            <div class="flex flex-wrap items-center gap-3 text-[11px] font-bold">
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-[#FFDF16] ring-1 ring-[#20251F]/20"></span> Pending</span>
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-[#153D32]"></span> Disetujui</span>
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-[#285B47]"></span> Selesai</span>
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-rose-700"></span> Maintenance/Blokir</span>
            </div>
        </div>
    </div>

    <!-- Calendar Grid -->
    <div class="editorial-card overflow-hidden">
        <div class="hidden md:grid grid-cols-7 border-b border-[#20251F]/12 bg-[#F6F4EC] text-center text-[11px] font-bold uppercase tracking-[0.14em] text-[#153D32]">
            @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayName)
                <div class="py-3.5">{{ $dayName }}</div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 divide-y divide-[#20251F]/10 md:grid-cols-7 md:divide-x md:divide-y">
            @php $cursor = $periodStart->copy(); @endphp
            @while($cursor->lessThanOrEqualTo($periodEnd))
                @php
                    $dateKey = $cursor->toDateString();
                    $dayData = $eventsByDate[$dateKey] ?? ['bookings' => [], 'blocks' => []];
                    $isCurrentMonth = $cursor->month === $referenceDate->month;
                    $isToday = $cursor->isToday();
                    $eventCount = count($dayData['bookings']) + count($dayData['blocks']);
                @endphp
                <div class="min-h-36 p-3 {{ $viewMode === 'month' && !$isCurrentMonth ? 'bg-[#F6F4EC]/60 text-[#20251F]/40' : 'bg-white' }}">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full text-xs font-extrabold {{ $isToday ? 'bg-[#153D32] text-[#FFDF16]' : 'text-[#20251F]' }}">
                            {{ $cursor->day }}
                        </span>
                        <span class="text-[10px] font-semibold text-[#20251F]/50">
                            <span class="md:hidden">{{ $cursor->translatedFormat('D') }} · </span>{{ $eventCount > 0 ? $eventCount . ' agenda' : 'Tersedia' }}
                        </span>
                    </div>

                    <div class="mt-2.5 space-y-1.5">
                        @foreach($dayData['blocks'] as $block)
                            <div class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-[11px] text-rose-900">
                                <p class="truncate font-bold">{{ $block['room_name'] }}</p>
                                <p class="truncate text-[10px]">{{ $block['type_label'] }} ({{ $block['time'] }})</p>
                            </div>
                        @endforeach

                        @foreach($dayData['bookings'] as $ev)
                            @php
                                $evClass = match ($ev['status']) {
                                    'approved' => 'border-[#153D32] bg-[#153D32] text-white hover:bg-[#285B47]',
                                    'pending' => 'border-[#20251F]/20 bg-[#FFDF16]/40 text-[#20251F] hover:bg-[#FFDF16]/65',
                                    'completed' => 'border-[#285B47]/30 bg-[#285B47]/12 text-[#153D32] hover:bg-[#285B47]/20',
                                    'rejected' => 'border-rose-200 bg-rose-50 text-rose-900',
                                    default => 'border-[#20251F]/15 bg-[#F6F4EC] text-[#20251F]/70',
                                };
                            @endphp
                            <button type="button"
                                    @click="detailEvent = {{ Js::from($ev) }}"
                                    class="w-full rounded-lg border px-2.5 py-1.5 text-left text-[11px] transition cursor-pointer {{ $evClass }}">
                                <p class="truncate font-bold">{{ $ev['room_code'] }} · {{ $ev['activity_name'] }}</p>
                                <p class="truncate text-[10px] opacity-80">{{ count($ev['slots']) }} slot · {{ $ev['status_label'] }}</p>
                            </button>
                        @endforeach
                    </div>
                </div>
                @php $cursor->addDay(); @endphp
            @endwhile
        </div>
    </div>

    <!-- Detail Modal -->
    <div x-show="detailEvent" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#20251F]/55 p-4 backdrop-blur-xs">
        <div @click.away="detailEvent = null" class="editorial-card w-full max-w-md p-6">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="font-mono text-xs font-bold text-[#285B47]" x-text="detailEvent?.can_open ? detailEvent?.booking_code : 'Jadwal Terpakai'"></p>
                    <h3 class="mt-0.5 font-editorial text-2xl text-[#153D32]" x-text="detailEvent?.activity_name"></h3>
                </div>
                <button type="button" @click="detailEvent = null" class="text-[#20251F]/45 hover:text-[#20251F] cursor-pointer">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <div class="mt-4 space-y-2.5 text-xs">
                <p><span class="font-bold text-[#20251F]/55">Ruangan:</span> <span class="font-semibold text-[#20251F]" x-text="`${detailEvent?.room_code} — ${detailEvent?.room_name} (${detailEvent?.building_name})`"></span></p>
                <p><span class="font-bold text-[#20251F]/55">Status:</span> <span class="font-bold text-[#153D32]" x-text="detailEvent?.status_label"></span></p>
                <p><span class="font-bold text-[#20251F]/55">Pemohon:</span> <span class="text-[#20251F]" x-text="detailEvent?.requester"></span></p>
                <div>
                    <p class="font-bold text-[#20251F]/55">Slot Waktu:</p>
                    <ul class="mt-1.5 space-y-1">
                        <template x-for="slotText in (detailEvent?.slots || [])" :key="slotText">
                            <li class="rounded-lg bg-[#F6F4EC] px-3 py-1.5 font-semibold text-[#153D32]" x-text="slotText"></li>
                        </template>
                    </ul>
                </div>
            </div>

            <div class="mt-5 flex justify-end gap-2 border-t border-[#20251F]/10 pt-4">
                <button type="button" @click="detailEvent = null" class="btn-secondary text-xs">Tutup</button>
                <template x-if="detailEvent?.can_open && detailEvent?.url">
                    <a :href="detailEvent.url" class="btn-primary text-xs">Lihat Detail Pengajuan</a>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection
