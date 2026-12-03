@extends('layouts.app')

@section('title', $room->name)
@section('page-eyebrow', ($room->building?->name ?? 'FK UNSOED') . ' · Kode ' . $room->code)
@section('page-title', $room->name)
@section('page-subtitle', $room->roomTypeLabel() . ($room->floor ? ' · ' . $room->floor : '') . ' · Kapasitas maksimal ' . $room->capacity . ' orang')

@section('page-actions')
    <a href="{{ route('rooms.catalog') }}" class="btn-secondary px-4 py-2 text-xs">
        <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
        <span>Kembali ke Katalog</span>
    </a>
@endsection

@section('content')
@php
    $quickDays = collect(range(0, 6))->map(fn ($i) => [
        'date' => now()->addDays($i)->toDateString(),
        'day' => now()->addDays($i)->translatedFormat('D'),
        'num' => now()->addDays($i)->format('d'),
        'month' => now()->addDays($i)->translatedFormat('M'),
    ]);
@endphp

<div class="grid gap-8 lg:grid-cols-12"
     x-data="{
         date: '{{ $selectedDate }}',
         loading: false,
         selectedSlots: [],
         roomAvailable: @js($availability['room_available']),
         blockReason: @js($availability['room_block_reason']),
         slots: @js($availability['slots']),
         async selectDate(newDate) {
             this.date = newDate;
             this.selectedSlots = [];
             this.loading = true;
             try {
                 const res = await fetch(`{{ route('rooms.availability', $room) }}?date=${encodeURIComponent(this.date)}`);
                 const data = await res.json();
                 this.roomAvailable = data.room_available;
                 this.blockReason = data.room_block_reason;
                 this.slots = data.slots || [];
             } finally {
                 this.loading = false;
                 this.$nextTick(() => window.refreshLucideIcons && window.refreshLucideIcons());
             }
         },
         toggleSlot(slot) {
             if (!slot.is_available) return;
             const id = Number(slot.id);
             const idx = this.selectedSlots.indexOf(id);
             if (idx > -1) this.selectedSlots.splice(idx, 1);
             else this.selectedSlots.push(id);
         },
         bookingUrl() {
             const params = new URLSearchParams({ room_id: '{{ $room->id }}', date: this.date });
             this.selectedSlots.forEach(id => params.append('slots[]', id));
             return `{{ route('bookings.create') }}?${params.toString()}`;
         }
     }">

    <!-- Left 7 Columns: Large Photography, Specs, Facilities, Maintenance -->
    <div class="space-y-6 lg:col-span-7">
        <div class="editorial-card overflow-hidden">
            <div class="relative">
                <x-room-visual :room="$room" aspect="aspect-[16/10]" />
                <div class="absolute top-4 right-4">
                    <x-status-badge :status="$room->status" type="room" class="bg-white/95 backdrop-blur-xs" />
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <p class="eyebrow">Informasi &amp; Spesifikasi Ruang</p>
                <p class="mt-3 text-sm leading-relaxed text-[#20251F]/80">
                    {{ $room->description ?: 'Ruangan ini dikelola oleh Fakultas Kedokteran Universitas Jenderal Soedirman untuk mendukung kegiatan akademik, penelitian, maupun agenda organisasi resmi.' }}
                </p>

                <dl class="mt-6 grid grid-cols-2 gap-5 border-t border-[#20251F]/10 pt-6 sm:grid-cols-4">
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#20251F]/55">Kode Ruang</dt>
                        <dd class="mt-1 font-mono text-sm font-bold text-[#153D32]">{{ $room->code }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#20251F]/55">Gedung</dt>
                        <dd class="mt-1 text-sm font-bold text-[#20251F]">{{ $room->building?->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#20251F]/55">Lokasi / Lantai</dt>
                        <dd class="mt-1 text-sm font-bold text-[#20251F]">{{ $room->floor ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#20251F]/55">Kapasitas</dt>
                        <dd class="mt-1 text-sm font-bold text-[#153D32]">{{ $room->capacity }} orang</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Facilities Matrix -->
        <div class="editorial-card p-6 sm:p-8">
            <p class="eyebrow">Fasilitas Terpasang</p>
            <h2 class="mt-1 font-editorial text-2xl text-[#153D32]">Kelengkapan Ruang</h2>

            @if($room->facilities->isEmpty())
                <p class="mt-4 text-xs text-[#20251F]/60">Belum ada data fasilitas yang tercatat pada ruangan ini.</p>
            @else
                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    @foreach($room->facilities as $facility)
                        <div class="flex items-start gap-3 rounded-xl border border-[#20251F]/10 bg-[#F6F4EC]/55 p-3.5">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#153D32] text-[#FFDF16]">
                                <i data-lucide="{{ $facility->icon ?: 'check-circle' }}" class="h-4 w-4"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-[#153D32]">{{ $facility->name }}</p>
                                @if($facility->description)
                                    <p class="mt-0.5 text-[11px] text-[#20251F]/65">{{ $facility->description }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        @if($room->unavailabilities->isNotEmpty())
            <div class="editorial-card border-[#FFDF16]/60 bg-[#FFDF16]/12 p-6">
                <p class="eyebrow text-[#20251F]">Catatan Pemeliharaan</p>
                <h3 class="mt-1 font-editorial text-xl text-[#20251F]">Jadwal Maintenance &amp; Pemblokiran</h3>
                <div class="mt-4 space-y-2.5">
                    @foreach($room->unavailabilities as $block)
                        <div class="rounded-xl border border-[#20251F]/12 bg-white p-3.5 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-[#153D32]">{{ $block->typeLabel() }}</span>
                                <span class="font-mono text-[11px] text-[#20251F]/65">
                                    {{ $block->start_date->format('d M Y') }} – {{ $block->end_date->format('d M Y') }}
                                    ({{ $block->isFullDay() ? 'Seharian' : substr((string) $block->start_time, 0, 5) . '–' . substr((string) $block->end_time, 0, 5) }})
                                </span>
                            </div>
                            <p class="mt-1 text-[#20251F]/75">{{ $block->reason }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Right 5 Columns: Sticky Interactive Calendar + Slot Selection + Booking Summary -->
    <div class="lg:col-span-5">
        <div class="editorial-card sticky top-24 p-6 sm:p-7 space-y-6">
            <div>
                <p class="eyebrow">Kalender &amp; Slot Tersedia</p>
                <h2 class="mt-1 font-editorial text-2xl text-[#153D32]">Periksa &amp; Pilih Slot</h2>
            </div>

            <!-- 7-Day Availability Strip + Date Picker -->
            <div class="space-y-3">
                <div class="grid grid-cols-7 gap-1.5">
                    @foreach($quickDays as $qd)
                        <button type="button"
                                @click="selectDate('{{ $qd['date'] }}')"
                                class="flex flex-col items-center rounded-xl border py-2 text-center transition cursor-pointer"
                                :class="date === '{{ $qd['date'] }}' ? 'border-[#153D32] bg-[#153D32] text-white' : 'border-[#20251F]/12 bg-[#F6F4EC]/70 text-[#20251F] hover:border-[#285B47]'">
                            <span class="text-[9px] font-bold uppercase opacity-75">{{ $qd['day'] }}</span>
                            <span class="mt-0.5 text-sm font-extrabold">{{ $qd['num'] }}</span>
                            <span class="text-[9px] opacity-70">{{ $qd['month'] }}</span>
                        </button>
                    @endforeach
                </div>

                <div class="flex items-center justify-between gap-3">
                    <label for="detail_date" class="text-xs font-semibold text-[#20251F]/70">Atau pilih tanggal lain:</label>
                    <input id="detail_date"
                           type="date"
                           x-model="date"
                           @change="selectDate($event.target.value)"
                           min="{{ now()->toDateString() }}"
                           class="input-field w-44 py-1.5 text-xs">
                </div>
            </div>

            <!-- Skeleton Loading -->
            <div x-show="loading" x-cloak class="space-y-2.5">
                <div class="h-16 animate-pulse rounded-xl bg-[#ECE8DA]"></div>
                <div class="h-16 animate-pulse rounded-xl bg-[#ECE8DA]"></div>
                <div class="h-16 animate-pulse rounded-xl bg-[#ECE8DA]"></div>
            </div>

            <!-- Live Slot Blocks -->
            <div x-show="!loading" class="space-y-3">
                <template x-if="!roomAvailable && blockReason">
                    <div class="rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-800" x-text="blockReason"></div>
                </template>

                <div class="space-y-2.5">
                    <template x-for="slot in slots" :key="slot.id">
                        <button type="button"
                                @click="toggleSlot(slot)"
                                :disabled="!slot.is_available"
                                class="flex w-full items-center justify-between gap-3 rounded-xl border p-3.5 text-left transition"
                                :class="{
                                    'border-[#153D32] bg-[#153D32] text-white shadow-sm cursor-pointer': slot.is_available && selectedSlots.includes(Number(slot.id)),
                                    'border-[#20251F]/14 bg-white hover:border-[#285B47] hover:bg-[#F6F4EC]/60 cursor-pointer': slot.is_available && !selectedSlots.includes(Number(slot.id)),
                                    'border-[#20251F]/12 bg-[#FFDF16]/20 opacity-85 cursor-not-allowed': !slot.is_available && slot.status === 'booked' && slot.booking_status === 'pending',
                                    'border-[#20251F]/10 bg-[#ECE8DA]/60 opacity-65 cursor-not-allowed': !slot.is_available && !(slot.status === 'booked' && slot.booking_status === 'pending')
                                }">
                            <div>
                                <p class="text-sm font-bold" x-text="slot.name"></p>
                                <p class="mt-0.5 font-mono text-xs opacity-80" x-text="slot.formatted_range"></p>
                                <template x-if="slot.reason">
                                    <p class="mt-1 text-[11px] opacity-75" x-text="slot.reason"></p>
                                </template>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider"
                                  :class="selectedSlots.includes(Number(slot.id))
                                      ? 'bg-[#FFDF16] text-[#20251F]'
                                      : (slot.is_available ? 'bg-[#285B47]/12 text-[#153D32]' : (slot.booking_status === 'pending' ? 'bg-[#FFDF16]/60 text-[#20251F]' : 'bg-[#20251F]/10 text-[#20251F]/70'))"
                                  x-text="selectedSlots.includes(Number(slot.id)) ? 'Dipilih' : (slot.is_available ? 'Tersedia' : (slot.booking_status === 'pending' ? 'Pending' : (slot.status === 'maintenance' ? 'Blokir' : 'Terisi')))">
                            </span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Booking Summary CTA -->
            @if($room->isActive())
                @can('create', \App\Models\Booking::class)
                    <div class="rounded-2xl border border-[#20251F]/12 bg-[#F6F4EC] p-4 space-y-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[#20251F]/65">Tanggal dipilih</span>
                            <span class="font-bold text-[#153D32]" x-text="date"></span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[#20251F]/65">Slot dipilih</span>
                            <span class="font-bold text-[#153D32]" x-text="selectedSlots.length > 0 ? `${selectedSlots.length} slot` : 'Belum dipilih'"></span>
                        </div>
                        <a :href="bookingUrl()" class="btn-primary w-full py-3 text-xs uppercase tracking-wider">
                            <span>Lanjutkan ke Pengajuan</span>
                            <i data-lucide="arrow-right" class="h-4 w-4 text-[#FFDF16]"></i>
                        </a>
                    </div>
                @endcan
            @endif
        </div>
    </div>
</div>
@endsection
