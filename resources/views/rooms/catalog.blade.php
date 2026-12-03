@extends('layouts.app')

@section('title', 'Katalog Ruangan')
@section('page-eyebrow', 'Fakultas Kedokteran UNSOED · Directory')
@section('page-title', 'Katalog Ruang Akademik')
@section('page-subtitle', 'Jelajahi ruang perkuliahan, laboratorium, OSCE center, ruang rapat, dan auditorium beserta ketersediaan slot hari ini.')

@section('content')
<div class="space-y-8">
    <!-- Integrated Search & Filter Bar -->
    <form method="GET" action="{{ route('rooms.catalog') }}" class="editorial-card p-5 sm:p-6">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-4">
                <label for="search" class="input-label">Cari Ruangan / Kode</label>
                <div class="relative">
                    <input id="search" name="search" type="text" value="{{ request('search') }}" placeholder="Contoh: Auditorium, A-101, PBL..." class="input-field pl-10">
                    <i data-lucide="search" class="pointer-events-none absolute top-3 left-3.5 h-4 w-4 text-[#20251F]/40"></i>
                </div>
            </div>

            <div class="lg:col-span-3">
                <label for="building_id" class="input-label">Gedung</label>
                <select id="building_id" name="building_id" class="input-field">
                    <option value="">Semua Gedung</option>
                    @foreach($buildings as $building)
                        <option value="{{ $building->id }}" @selected(request('building_id') == $building->id)>{{ $building->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="room_type" class="input-label">Jenis Ruang</label>
                <select id="room_type" name="room_type" class="input-field">
                    <option value="">Semua Jenis</option>
                    @foreach($roomTypes as $key => $label)
                        <option value="{{ $key }}" @selected(request('room_type') == $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-1">
                <label for="min_capacity" class="input-label">Min. Kap</label>
                <input id="min_capacity" name="min_capacity" type="number" min="1" value="{{ request('min_capacity') }}" placeholder="30" class="input-field px-3">
            </div>

            <div class="flex items-center gap-2 lg:col-span-2">
                <button type="submit" class="btn-primary flex-1 py-2.5 text-xs">Filter</button>
                <a href="{{ route('rooms.catalog') }}" class="btn-secondary px-3.5 py-2.5 text-xs" title="Reset Filter">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </div>

        <div class="mt-4 flex items-center justify-between border-t border-[#20251F]/10 pt-3 text-xs text-[#20251F]/60">
            <span>Menampilkan <strong class="text-[#153D32]">{{ $rooms->total() }}</strong> ruang di lingkungan FK UNSOED</span>
            <span class="hidden sm:inline">Ketersediaan dihitung terhadap {{ $totalActiveSlots }} slot aktif hari ini</span>
        </div>
    </form>

    <!-- Asymmetric Editorial Catalog Grid -->
    @if($rooms->isEmpty())
        <x-empty-state icon="door-closed" title="Ruangan tidak ditemukan" description="Coba ubah kata kunci pencarian atau atur ulang filter gedung dan kapasitas." />
    @else
        <div class="grid gap-6 lg:grid-cols-12">
            @foreach($rooms as $idx => $room)
                @php
                    // Editorial varied proportions: 0 => 7 cols (wide), 1 => 5 cols (tall/balanced), 2..3 => 6 cols, 4+ => 4 cols
                    $pattern = $idx % 5;
                    $colClass = match ($pattern) {
                        0 => 'lg:col-span-7',
                        1 => 'lg:col-span-5',
                        2 => 'lg:col-span-4',
                        3 => 'lg:col-span-4',
                        default => 'lg:col-span-4',
                    };
                    $aspect = match ($pattern) {
                        0 => 'aspect-[16/10]',
                        1 => 'aspect-[4/3]',
                        default => 'aspect-[5/4]',
                    };
                    $reservedToday = ($todayReservations->get($room->id) ?? collect())->count();
                    $availToday = max(0, $totalActiveSlots - $reservedToday);
                @endphp

                <article class="group editorial-card flex flex-col overflow-hidden transition duration-300 hover:-translate-y-0.5 hover:border-[#153D32]/35 {{ $colClass }}">
                    <a href="{{ route('rooms.show', $room) }}" class="relative block">
                        <x-room-visual :room="$room" :aspect="$aspect" />

                        <div class="absolute top-3.5 left-3.5 flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$room->status" type="room" class="bg-white/95 backdrop-blur-xs" />
                        </div>

                        <div class="absolute bottom-3.5 left-3.5">
                            @if($room->isActive())
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#153D32]/90 px-3 py-1 text-[11px] font-bold text-[#F6F4EC] backdrop-blur-xs">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $availToday > 0 ? 'bg-[#FFDF16]' : 'bg-rose-400' }}"></span>
                                    {{ $availToday }}/{{ $totalActiveSlots }} Slot Tersedia Hari Ini
                                </span>
                            @endif
                        </div>
                    </a>

                    <div class="flex flex-1 flex-col justify-between p-6">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#285B47]">
                                        {{ $room->code }} &bull; {{ $room->building?->name }}
                                    </p>
                                    <h2 class="mt-1 font-editorial text-2xl leading-snug text-[#153D32] transition group-hover:text-[#285B47]">
                                        <a href="{{ route('rooms.show', $room) }}">{{ $room->name }}</a>
                                    </h2>
                                </div>
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-[#F6F4EC] px-3 py-1 text-xs font-bold text-[#20251F]">
                                    <i data-lucide="users" class="h-3.5 w-3.5 text-[#285B47]"></i>
                                    {{ $room->capacity }}
                                </span>
                            </div>

                            <p class="mt-2 text-xs text-[#20251F]/65">
                                {{ $room->roomTypeLabel() }} @if($room->floor) &bull; {{ $room->floor }} @endif
                            </p>

                            @if($room->facilities->isNotEmpty())
                                <div class="mt-4 flex flex-wrap gap-1.5">
                                    @foreach($room->facilities->take(4) as $facility)
                                        <span class="rounded-full border border-[#20251F]/10 bg-[#F6F4EC]/75 px-2.5 py-0.5 text-[11px] font-medium text-[#20251F]/80">
                                            {{ $facility->name }}
                                        </span>
                                    @endforeach
                                    @if($room->facilities->count() > 4)
                                        <span class="rounded-full bg-[#F6F4EC] px-2.5 py-0.5 text-[11px] font-semibold text-[#285B47]">
                                            +{{ $room->facilities->count() - 4 }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="mt-6 flex items-center gap-2.5 border-t border-[#20251F]/10 pt-4">
                            <a href="{{ route('rooms.show', $room) }}" class="btn-secondary flex-1 py-2 text-xs">
                                Detail &amp; Jadwal
                            </a>
                            @if($room->isActive())
                                @can('create', \App\Models\Booking::class)
                                    <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}" class="btn-primary flex-1 py-2 text-xs">
                                        <span>Ajukan</span>
                                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 text-[#FFDF16]"></i>
                                    </a>
                                @endcan
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $rooms->links() }}
        </div>
    @endif
</div>
@endsection
