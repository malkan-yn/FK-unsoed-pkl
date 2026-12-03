@extends('layouts.app')

@section('title', 'Ajukan Booking Ruangan')
@section('page-eyebrow', 'Reservasi Ruang Akademik FK UNSOED')
@section('page-title', 'Pengajuan Peminjaman Ruangan')
@section('page-subtitle', 'Ikuti 5 langkah terstruktur untuk memeriksa ketersediaan slot dan mengirimkan pengajuan persetujuan ke Admin Fakultas.')

@section('content')
@php
    $roomsPayload = $rooms->map(fn ($r) => [
        'id' => $r->id,
        'building_id' => $r->building_id,
        'building_name' => $r->building?->name,
        'code' => $r->code,
        'name' => $r->name,
        'floor' => $r->floor,
        'capacity' => $r->capacity,
        'room_type' => $r->roomTypeLabel(),
    ])->values();
    $initialSlots = array_map('intval', (array) old('time_slot_ids', $preselectedSlots ?? []));
    $quickDates = collect(range(0, 4))->map(fn ($i) => [
        'date' => now()->addDays($i)->toDateString(),
        'label' => $i === 0 ? 'Hari Ini' : ($i === 1 ? 'Besok' : now()->addDays($i)->translatedFormat('D, d M')),
    ]);
@endphp

<div class="space-y-6"
     x-data="{
         step: 1,
         steps: [
             { num: 1, label: 'Tanggal' },
             { num: 2, label: 'Ruangan' },
             { num: 3, label: 'Slot Waktu' },
             { num: 4, label: 'Kegiatan' },
             { num: 5, label: 'Tinjau & Kirim' },
         ],
         rooms: @js($roomsPayload),
         selectedBuilding: '',
         roomId: '{{ old('room_id', $selectedRoomId) }}',
         bookingDate: '{{ old('booking_date', $selectedDate) }}',
         selectedSlots: @js($initialSlots),
         activityName: @js(old('activity_name', '')),
         participantCount: '{{ old('participant_count', 10) }}',
         purpose: @js(old('purpose', '')),
         notes: @js(old('notes', '')),
         maxSlots: {{ $policy['max_slots'] }},
         loading: false,
         roomAvailable: @js($availability['room_available'] ?? true),
         blockReason: @js($availability['room_block_reason'] ?? null),
         slots: @js($availability['slots'] ?? []),
         get filteredRooms() {
             if (!this.selectedBuilding) return this.rooms;
             return this.rooms.filter(r => String(r.building_id) === String(this.selectedBuilding));
         },
         get currentRoom() {
             return this.rooms.find(r => String(r.id) === String(this.roomId)) || null;
         },
         get selectedSlotObjects() {
             return this.slots.filter(s => this.selectedSlots.includes(Number(s.id)));
         },
         get capacityWarning() {
             if (!this.currentRoom || !this.participantCount) return false;
             return Number(this.participantCount) > Number(this.currentRoom.capacity);
         },
         selectRoom(id) {
             this.roomId = String(id);
             this.fetchAvailability(false);
         },
         setDate(d) {
             this.bookingDate = d;
             this.fetchAvailability(true);
         },
         toggleSlot(slot) {
             if (!slot.is_available) return;
             const id = Number(slot.id);
             const idx = this.selectedSlots.indexOf(id);
             if (idx > -1) {
                 this.selectedSlots.splice(idx, 1);
             } else {
                 if (this.selectedSlots.length >= this.maxSlots) {
                     alert(`Maksimal pemilihan adalah ${this.maxSlots} slot per pengajuan.`);
                     return;
                 }
                 this.selectedSlots.push(id);
             }
         },
         async fetchAvailability(clearSelection = true) {
             if (!this.roomId || !this.bookingDate) return;
             this.loading = true;
             if (clearSelection) this.selectedSlots = [];
             try {
                 const res = await fetch(`{{ url('/rooms') }}/${this.roomId}/availability?date=${encodeURIComponent(this.bookingDate)}`);
                 const data = await res.json();
                 this.roomAvailable = data.room_available;
                 this.blockReason = data.room_block_reason;
                 this.slots = data.slots || [];
                 if (!clearSelection) {
                     const validIds = this.slots.filter(s => s.is_available).map(s => Number(s.id));
                     this.selectedSlots = this.selectedSlots.filter(id => validIds.includes(id));
                 }
             } finally {
                 this.loading = false;
                 this.$nextTick(() => window.refreshLucideIcons && window.refreshLucideIcons());
             }
         }
     }">

    <!-- 5-Step Editorial Progress Stepper -->
    <div class="editorial-card p-4 sm:p-5">
        <div class="grid grid-cols-5 gap-2">
            <template x-for="s in steps" :key="s.num">
                <button type="button"
                        @click="step = s.num"
                        class="flex flex-col items-start gap-1 rounded-xl border p-2.5 text-left transition cursor-pointer sm:flex-row sm:items-center sm:gap-2.5 sm:px-3.5"
                        :class="step === s.num
                            ? 'border-[#153D32] bg-[#153D32] text-white'
                            : (step > s.num ? 'border-[#285B47]/30 bg-[#285B47]/10 text-[#153D32]' : 'border-[#20251F]/12 bg-[#F6F4EC]/60 text-[#20251F]/60')">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-extrabold"
                          :class="step === s.num ? 'bg-[#FFDF16] text-[#20251F]' : (step > s.num ? 'bg-[#285B47] text-white' : 'bg-white text-[#20251F]/60')"
                          x-text="s.num"></span>
                    <span class="truncate text-[11px] font-bold tracking-wide" x-text="s.label"></span>
                </button>
            </template>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <!-- Form Wrapper -->
        <form method="POST" action="{{ route('bookings.store') }}" class="space-y-6 lg:col-span-8">
            @csrf
            <input type="hidden" name="room_id" :value="roomId">
            <input type="hidden" name="booking_date" :value="bookingDate">
            <template x-for="slotId in selectedSlots" :key="`hidden-slot-${slotId}`">
                <input type="hidden" name="time_slot_ids[]" :value="slotId">
            </template>

            <!-- STEP 1: Select Date -->
            <div x-show="step === 1" class="editorial-card p-6 sm:p-8 space-y-6">
                <div class="border-b border-[#20251F]/10 pb-4">
                    <p class="eyebrow">Langkah 01</p>
                    <h2 class="mt-1 font-editorial text-2xl text-[#153D32]">Pilih Tanggal Pemakaian</h2>
                    <p class="mt-1 text-xs text-[#20251F]/65">Rentang pemesanan yang diizinkan kebijakan fakultas: {{ $policy['min_date'] }} s.d. {{ $policy['max_date'] }}.</p>
                </div>

                <div class="space-y-4">
                    <div class="flex flex-wrap gap-2">
                        @foreach($quickDates as $qd)
                            <button type="button"
                                    @click="setDate('{{ $qd['date'] }}')"
                                    class="rounded-full border px-4 py-2 text-xs font-bold transition cursor-pointer"
                                    :class="bookingDate === '{{ $qd['date'] }}' ? 'border-[#153D32] bg-[#153D32] text-white' : 'border-[#20251F]/15 bg-[#F6F4EC] text-[#20251F] hover:border-[#153D32]'">
                                {{ $qd['label'] }}
                            </button>
                        @endforeach
                    </div>

                    <div class="max-w-xs">
                        <label for="step1_date" class="input-label">Atau Pilih Tanggal Kalender</label>
                        <input id="step1_date"
                               type="date"
                               :value="bookingDate"
                               @change="setDate($event.target.value)"
                               min="{{ $policy['min_date'] }}"
                               max="{{ $policy['max_date'] }}"
                               class="input-field">
                    </div>
                </div>

                <div class="flex justify-end border-t border-[#20251F]/10 pt-5">
                    <button type="button" @click="step = 2" class="btn-primary text-xs">
                        <span>Lanjut: Pilih Ruangan</span>
                        <i data-lucide="arrow-right" class="h-4 w-4 text-[#FFDF16]"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 2: Select Room -->
            <div x-show="step === 2" x-cloak class="editorial-card p-6 sm:p-8 space-y-6">
                <div class="flex flex-col justify-between gap-3 border-b border-[#20251F]/10 pb-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="eyebrow">Langkah 02</p>
                        <h2 class="mt-1 font-editorial text-2xl text-[#153D32]">Pilih Ruangan</h2>
                    </div>
                    <select x-model="selectedBuilding" class="input-field w-full py-2 text-xs sm:w-56">
                        <option value="">Semua Gedung</option>
                        @foreach($buildings as $building)
                            <option value="{{ $building->id }}">{{ $building->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <template x-for="r in filteredRooms" :key="r.id">
                        <button type="button"
                                @click="selectRoom(r.id)"
                                class="flex items-start justify-between gap-3 rounded-2xl border p-4 text-left transition cursor-pointer"
                                :class="String(roomId) === String(r.id) ? 'border-[#153D32] bg-[#153D32] text-white shadow-sm' : 'border-[#20251F]/14 bg-[#F6F4EC]/50 text-[#20251F] hover:border-[#285B47]'">
                            <div>
                                <p class="font-mono text-[11px] font-bold"
                                   :class="String(roomId) === String(r.id) ? 'text-[#FFDF16]' : 'text-[#285B47]'"
                                   x-text="`${r.code} · ${r.room_type}`"></p>
                                <p class="mt-1 text-sm font-bold" x-text="r.name"></p>
                                <p class="mt-0.5 text-xs opacity-75" x-text="r.building_name"></p>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-bold"
                                  :class="String(roomId) === String(r.id) ? 'bg-white/15 text-white' : 'bg-white text-[#153D32]'"
                                  x-text="`${r.capacity} org`"></span>
                        </button>
                    </template>
                </div>

                <div class="flex justify-between border-t border-[#20251F]/10 pt-5">
                    <button type="button" @click="step = 1" class="btn-secondary text-xs">Kembali</button>
                    <button type="button" @click="step = 3; fetchAvailability(false)" class="btn-primary text-xs">
                        <span>Lanjut: Pilih Slot Waktu</span>
                        <i data-lucide="arrow-right" class="h-4 w-4 text-[#FFDF16]"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 3: Select Available Time Slots -->
            <div x-show="step === 3" x-cloak class="editorial-card p-6 sm:p-8 space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#20251F]/10 pb-4">
                    <div>
                        <p class="eyebrow">Langkah 03</p>
                        <h2 class="mt-1 font-editorial text-2xl text-[#153D32]">Pilih Slot Waktu</h2>
                        <p class="mt-0.5 text-xs text-[#20251F]/65">Pilih 1 hingga {{ $policy['max_slots'] }} slot waktu yang tersedia pada tanggal <strong x-text="bookingDate"></strong>.</p>
                    </div>
                    <span class="rounded-full bg-[#FFDF16]/40 px-3.5 py-1.5 text-xs font-extrabold text-[#20251F]"
                          x-text="`${selectedSlots.length} / ${maxSlots} slot dipilih`"></span>
                </div>

                <!-- Legend -->
                <div class="flex flex-wrap gap-3 text-[11px] font-semibold">
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full border border-[#285B47] bg-white"></span> Tersedia</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-[#153D32]"></span> Dipilih</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-[#FFDF16]"></span> Pending</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-[#20251F]/25"></span> Tidak Tersedia</span>
                </div>

                <!-- Skeleton Loading -->
                <div x-show="loading" x-cloak class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="h-24 animate-pulse rounded-2xl bg-[#ECE8DA]"></div>
                    <div class="h-24 animate-pulse rounded-2xl bg-[#ECE8DA]"></div>
                    <div class="h-24 animate-pulse rounded-2xl bg-[#ECE8DA]"></div>
                </div>

                <div x-show="!loading" class="space-y-4">
                    <template x-if="!roomAvailable && blockReason">
                        <div class="rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-800" x-text="blockReason"></div>
                    </template>

                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        <template x-for="slot in slots" :key="slot.id">
                            <button type="button"
                                    @click="toggleSlot(slot)"
                                    :disabled="!slot.is_available"
                                    class="flex flex-col justify-between rounded-2xl border p-4 text-left transition"
                                    :class="{
                                        'border-[#153D32] bg-[#153D32] text-white shadow-md cursor-pointer': slot.is_available && selectedSlots.includes(Number(slot.id)),
                                        'border-[#20251F]/15 bg-white hover:border-[#285B47] hover:bg-[#F6F4EC]/70 cursor-pointer': slot.is_available && !selectedSlots.includes(Number(slot.id)),
                                        'border-[#20251F]/15 bg-[#FFDF16]/25 text-[#20251F] cursor-not-allowed': !slot.is_available && slot.booking_status === 'pending',
                                        'border-[#20251F]/10 bg-[#ECE8DA]/70 text-[#20251F]/55 cursor-not-allowed': !slot.is_available && slot.booking_status !== 'pending'
                                    }">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <p class="text-sm font-bold" x-text="slot.name"></p>
                                        <p class="mt-0.5 font-mono text-xs opacity-80" x-text="slot.formatted_range"></p>
                                    </div>
                                    <span class="flex h-5 w-5 items-center justify-center rounded-full border"
                                          :class="selectedSlots.includes(Number(slot.id)) ? 'border-[#FFDF16] bg-[#FFDF16] text-[#20251F]' : 'border-current opacity-40'">
                                        <template x-if="selectedSlots.includes(Number(slot.id))">
                                            <i data-lucide="check" class="h-3 w-3"></i>
                                        </template>
                                    </span>
                                </div>
                                <div class="mt-3">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider"
                                          :class="selectedSlots.includes(Number(slot.id))
                                              ? 'bg-white/15 text-[#FFDF16]'
                                              : (slot.is_available ? 'bg-[#285B47]/12 text-[#153D32]' : (slot.booking_status === 'pending' ? 'bg-[#FFDF16]/70 text-[#20251F]' : 'bg-[#20251F]/10 text-[#20251F]/65'))"
                                          x-text="selectedSlots.includes(Number(slot.id)) ? 'Dipilih' : (slot.is_available ? 'Tersedia' : (slot.booking_status === 'pending' ? 'Pending' : (slot.status === 'maintenance' ? 'Blokir' : 'Terisi')))">
                                    </span>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                <div class="flex justify-between border-t border-[#20251F]/10 pt-5">
                    <button type="button" @click="step = 2" class="btn-secondary text-xs">Kembali</button>
                    <button type="button" @click="step = 4" :disabled="selectedSlots.length === 0 || !roomAvailable" class="btn-primary text-xs">
                        <span>Lanjut: Informasi Kegiatan</span>
                        <i data-lucide="arrow-right" class="h-4 w-4 text-[#FFDF16]"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 4: Enter Activity Information -->
            <div x-show="step === 4" x-cloak class="editorial-card p-6 sm:p-8 space-y-5">
                <div class="border-b border-[#20251F]/10 pb-4">
                    <p class="eyebrow">Langkah 04</p>
                    <h2 class="mt-1 font-editorial text-2xl text-[#153D32]">Informasi Kegiatan</h2>
                    <p class="mt-0.5 text-xs text-[#20251F]/65">Lengkapi detail kegiatan untuk proses verifikasi Admin Fakultas.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label for="activity_name" class="input-label">Nama Kegiatan / Acara</label>
                        <input id="activity_name" name="activity_name" type="text" x-model="activityName" required placeholder="Contoh: Kuliah Pakar Blok Neurologi" class="input-field">
                    </div>
                    <div>
                        <label for="participant_count" class="input-label">Jumlah Peserta</label>
                        <input id="participant_count" name="participant_count" type="number" min="1" x-model="participantCount" required class="input-field">
                        <p x-show="capacityWarning" x-cloak class="mt-1 text-xs font-bold text-rose-700">
                            Melebihi kapasitas (<span x-text="currentRoom?.capacity"></span> orang).
                        </p>
                    </div>
                </div>

                <div>
                    <label for="purpose" class="input-label">Tujuan &amp; Deskripsi Kegiatan</label>
                    <textarea id="purpose" name="purpose" rows="3" x-model="purpose" required placeholder="Jelaskan tujuan penggunaan ruangan dan unit penyelenggara..." class="input-field"></textarea>
                </div>

                <div>
                    <label for="notes" class="input-label">Catatan Tambahan (Opsional)</label>
                    <textarea id="notes" name="notes" rows="2" x-model="notes" placeholder="Kebutuhan khusus seperti mikrofon nirkabel atau proyektor..." class="input-field"></textarea>
                </div>

                <div class="flex justify-between border-t border-[#20251F]/10 pt-5">
                    <button type="button" @click="step = 3" class="btn-secondary text-xs">Kembali</button>
                    <button type="button" @click="step = 5" :disabled="!activityName || !purpose || capacityWarning" class="btn-primary text-xs">
                        <span>Lanjut: Tinjau Pengajuan</span>
                        <i data-lucide="arrow-right" class="h-4 w-4 text-[#FFDF16]"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 5: Review and Submit -->
            <div x-show="step === 5" x-cloak class="editorial-card p-6 sm:p-8 space-y-6">
                <div class="border-b border-[#20251F]/10 pb-4">
                    <p class="eyebrow">Langkah 05</p>
                    <h2 class="mt-1 font-editorial text-2xl text-[#153D32]">Tinjau &amp; Kirim Pengajuan</h2>
                    <p class="mt-0.5 text-xs text-[#20251F]/65">Pastikan seluruh rincian sudah sesuai sebelum slot waktu dikunci.</p>
                </div>

                <div class="rounded-2xl border border-[#20251F]/12 bg-[#F6F4EC]/75 p-5 space-y-4 text-sm">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Ruangan</p>
                            <p class="mt-0.5 font-bold text-[#153D32]" x-text="currentRoom ? `${currentRoom.code} — ${currentRoom.name}` : '-'"></p>
                            <p class="text-xs text-[#20251F]/65" x-text="currentRoom?.building_name"></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Tanggal &amp; Peserta</p>
                            <p class="mt-0.5 font-bold text-[#153D32]" x-text="bookingDate"></p>
                            <p class="text-xs text-[#20251F]/65"><span x-text="participantCount"></span> peserta</p>
                        </div>
                    </div>

                    <div class="border-t border-[#20251F]/10 pt-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Slot Waktu Terpilih</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <template x-for="slot in selectedSlotObjects" :key="`rev-${slot.id}`">
                                <span class="rounded-full bg-[#153D32] px-3 py-1 text-xs font-semibold text-white" x-text="`${slot.name} (${slot.formatted_range})`"></span>
                            </template>
                        </div>
                    </div>

                    <div class="border-t border-[#20251F]/10 pt-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Kegiatan &amp; Tujuan</p>
                        <p class="mt-0.5 font-bold text-[#20251F]" x-text="activityName"></p>
                        <p class="mt-1 text-xs text-[#20251F]/75" x-text="purpose"></p>
                    </div>
                </div>

                <div class="flex justify-between border-t border-[#20251F]/10 pt-5">
                    <button type="button" @click="step = 4" class="btn-secondary text-xs">Kembali</button>
                    <button type="submit" :disabled="selectedSlots.length === 0 || capacityWarning || !roomAvailable" class="btn-primary px-7 py-3 text-xs uppercase tracking-wider">
                        <i data-lucide="send" class="h-4 w-4 text-[#FFDF16]"></i>
                        <span>Kirim Pengajuan Booking</span>
                    </button>
                </div>
            </div>
        </form>

        <!-- Sticky Summary Sidebar -->
        <aside class="lg:col-span-4">
            <div class="editorial-card sticky top-24 p-6 space-y-5">
                <div>
                    <p class="eyebrow">Ringkasan Reservasi</p>
                    <h3 class="mt-1 font-editorial text-xl text-[#153D32]">Status Pengajuan</h3>
                </div>

                <template x-if="currentRoom">
                    <div class="rounded-2xl border border-[#20251F]/12 bg-[#F6F4EC] p-4">
                        <p class="font-mono text-xs font-bold text-[#285B47]" x-text="currentRoom.code"></p>
                        <p class="mt-0.5 font-editorial text-xl text-[#153D32]" x-text="currentRoom.name"></p>
                        <p class="text-xs text-[#20251F]/65" x-text="currentRoom.building_name"></p>
                        <p class="mt-2 inline-flex rounded-full bg-white px-2.5 py-0.5 text-[11px] font-bold text-[#153D32]">
                            Kapasitas <span class="ml-1" x-text="currentRoom.capacity"></span> orang
                        </p>
                    </div>
                </template>

                <dl class="space-y-2.5 text-xs">
                    <div class="flex justify-between border-b border-[#20251F]/10 pb-2">
                        <dt class="text-[#20251F]/60">Tanggal</dt>
                        <dd class="font-bold text-[#153D32]" x-text="bookingDate"></dd>
                    </div>
                    <div class="flex justify-between border-b border-[#20251F]/10 pb-2">
                        <dt class="text-[#20251F]/60">Slot Dipilih</dt>
                        <dd class="font-bold text-[#153D32]" x-text="`${selectedSlots.length} slot`"></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-[#20251F]/60">Status Awal</dt>
                        <dd class="rounded-full bg-[#FFDF16]/40 px-2.5 py-0.5 text-[10px] font-bold text-[#20251F]">Pending Approval</dd>
                    </div>
                </dl>

                <div class="rounded-2xl bg-[#153D32] p-4 text-xs text-[#F6F4EC]">
                    <p class="flex items-center gap-1.5 font-bold text-[#FFDF16]">
                        <i data-lucide="shield-check" class="h-4 w-4"></i>
                        <span>Proteksi Anti Double-Booking</span>
                    </p>
                    <p class="mt-1.5 leading-relaxed text-[#F6F4EC]/80">
                        Saat pengajuan dikirim, slot waktu langsung terkunci secara atomik di database hingga Admin Fakultas memberikan keputusan.
                    </p>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
