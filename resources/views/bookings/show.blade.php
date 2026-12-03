@extends('layouts.app')

@section('title', 'Detail Booking ' . $booking->booking_code)
@section('page-eyebrow', 'Rincian Reservasi · ' . $booking->booking_code)
@section('page-title', $booking->activity_name)
@section('page-subtitle', ($booking->room?->name ?? '-') . ' · ' . ($booking->booking_date?->translatedFormat('l, d F Y') ?? '-'))

@section('page-actions')
    <div class="flex items-center gap-2.5">
        <a href="{{ route('bookings.index') }}" class="btn-secondary px-4 py-2 text-xs">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Kembali
        </a>
        @can('cancel', $booking)
            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-cancel-modal'))" class="btn-danger px-4 py-2 text-xs">
                <i data-lucide="ban" class="h-3.5 w-3.5"></i> Batalkan Booking
            </button>
        @endcan
    </div>
@endsection

@section('content')
<div class="space-y-6" x-data="{ cancelModal: false }" @open-cancel-modal.window="cancelModal = true">
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
            <div class="editorial-card p-6 sm:p-8 space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#20251F]/10 pb-4">
                    <span class="font-mono text-xs font-bold uppercase tracking-wider text-[#285B47]">{{ $booking->booking_code }}</span>
                    <x-status-badge :status="$booking->status" />
                </div>

                @if($booking->isRejected() && $booking->rejection_reason)
                    <div class="rounded-2xl border border-rose-300 bg-rose-50 p-4 text-xs text-rose-900">
                        <p class="font-bold">Alasan Penolakan Admin Fakultas:</p>
                        <p class="mt-1">{{ $booking->rejection_reason }}</p>
                    </div>
                @endif

                @if($booking->isCancelled() && $booking->cancellation_reason)
                    <div class="rounded-2xl border border-[#20251F]/15 bg-[#F6F4EC] p-4 text-xs text-[#20251F]">
                        <p class="font-bold">Keterangan Pembatalan:</p>
                        <p class="mt-1">{{ $booking->cancellation_reason }}</p>
                    </div>
                @endif

                <dl class="grid gap-5 sm:grid-cols-2 text-sm">
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Ruangan &amp; Gedung</dt>
                        <dd class="mt-1 font-bold text-[#153D32]">{{ $booking->room?->code }} — {{ $booking->room?->name }}</dd>
                        <dd class="text-xs text-[#20251F]/65">{{ $booking->room?->building?->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Tanggal Pemakaian</dt>
                        <dd class="mt-1 font-bold text-[#20251F]">{{ $booking->booking_date?->translatedFormat('l, d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Jumlah Peserta</dt>
                        <dd class="mt-1 font-bold text-[#20251F]">{{ $booking->participant_count }} orang <span class="font-normal text-[#20251F]/60">(Kap. {{ $booking->room?->capacity }})</span></dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Pemohon</dt>
                        <dd class="mt-1 font-bold text-[#20251F]">{{ $booking->user?->name }}</dd>
                        <dd class="text-xs text-[#20251F]/65">{{ $booking->user?->unit }}</dd>
                    </div>
                </dl>

                <div class="border-t border-[#20251F]/10 pt-5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Slot Waktu Dipilih</p>
                    <div class="mt-2.5 flex flex-wrap gap-2">
                        @foreach($booking->timeSlots as $slot)
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#153D32]/20 bg-[#F6F4EC] px-3.5 py-1.5 text-xs font-bold text-[#153D32]">
                                <i data-lucide="clock" class="h-3.5 w-3.5 text-[#285B47]"></i>
                                {{ $slot->name }} ({{ $slot->formattedRange() }})
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="border-t border-[#20251F]/10 pt-5 space-y-3 text-sm">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Tujuan Kegiatan</p>
                        <p class="mt-1 text-[#20251F]/80">{{ $booking->purpose }}</p>
                    </div>
                    @if($booking->notes)
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Catatan Tambahan</p>
                            <p class="mt-1 text-[#20251F]/80">{{ $booking->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Audit Log Timeline -->
        <div class="editorial-card p-6 sm:p-8 lg:col-span-5 self-start">
            <p class="eyebrow">Audit Trail</p>
            <h2 class="mt-1 font-editorial text-2xl text-[#153D32]">Riwayat Status</h2>

            <div class="mt-6 space-y-5">
                @foreach($booking->logs as $log)
                    <div class="relative border-l-2 border-[#153D32]/20 pl-4 pb-1">
                        <span class="absolute -left-[5px] top-1.5 h-2.5 w-2.5 rounded-full bg-[#153D32] ring-2 ring-[#F6F4EC]"></span>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-[#153D32]">{{ \App\Models\Booking::STATUSES[$log->new_status] ?? $log->new_status }}</span>
                            <span class="text-[11px] text-[#20251F]/50">{{ $log->created_at?->format('d M Y H:i') }}</span>
                        </div>
                        <p class="mt-1 text-xs text-[#20251F]/75">{{ $log->description }}</p>
                        @if($log->user)
                            <p class="mt-0.5 text-[11px] font-semibold text-[#285B47]">Oleh: {{ $log->user->name }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Cancel Modal -->
    <div x-show="cancelModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#20251F]/55 p-4 backdrop-blur-xs">
        <div @click.away="cancelModal = false" class="editorial-card w-full max-w-md p-6">
            <h3 class="font-editorial text-2xl text-[#153D32]">Batalkan Booking</h3>
            <p class="mt-1 text-xs text-[#20251F]/65">Slot waktu yang ditahan akan langsung dilepaskan agar dapat dipesan pengguna lain.</p>

            <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="cancellation_reason" class="input-label">Alasan Pembatalan (Opsional)</label>
                    <textarea id="cancellation_reason" name="cancellation_reason" rows="3" placeholder="Tuliskan alasan pembatalan..." class="input-field"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="cancelModal = false" class="btn-secondary text-xs">Tutup</button>
                    <button type="submit" class="btn-danger text-xs">Ya, Batalkan Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
