@extends('layouts.app')

@section('title', 'Verifikasi Booking ' . $booking->booking_code)
@section('page-eyebrow', 'Verifikasi Pengajuan · ' . $booking->booking_code)
@section('page-title', $booking->activity_name)
@section('page-subtitle', ($booking->user?->name ?? '-') . ' · ' . ($booking->room?->name ?? '-') . ' · ' . ($booking->booking_date?->translatedFormat('l, d F Y') ?? '-'))

@section('content')
<div class="space-y-6" x-data="{ rejectModal: false, cancelModal: false }">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.bookings.index') }}" class="btn-secondary px-4 py-2 text-xs">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Kembali ke Antrean
        </a>

        <div class="flex flex-wrap items-center gap-2.5">
            @can('approve', $booking)
                <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}" onsubmit="return confirm('Setujui pengajuan booking ini?')">
                    @csrf
                    <button type="submit" class="btn-primary text-xs">
                        <i data-lucide="check-circle-2" class="h-4 w-4 text-[#FFDF16]"></i>
                        <span>Setujui Pengajuan</span>
                    </button>
                </form>
            @endcan

            @can('reject', $booking)
                <button type="button" @click="rejectModal = true" class="btn-danger text-xs">
                    <i data-lucide="x-circle" class="h-4 w-4"></i>
                    <span>Tolak Pengajuan</span>
                </button>
            @endcan

            @can('cancel', $booking)
                <button type="button" @click="cancelModal = true" class="btn-secondary text-xs">
                    <i data-lucide="ban" class="h-4 w-4"></i>
                    <span>Batalkan</span>
                </button>
            @endcan
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
            <div class="editorial-card p-6 sm:p-8 space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#20251F]/10 pb-4">
                    <span class="font-mono text-xs font-bold text-[#285B47]">{{ $booking->booking_code }}</span>
                    <x-status-badge :status="$booking->status" />
                </div>

                <!-- Reservation Lock Status -->
                <div class="rounded-2xl border p-4 text-xs {{ $booking->reservations->count() === $booking->timeSlots->count() && $booking->timeSlots->isNotEmpty() ? 'border-[#285B47]/25 bg-[#285B47]/10 text-[#153D32]' : 'border-[#20251F]/15 bg-[#F6F4EC] text-[#20251F]' }}">
                    <p class="flex items-center gap-1.5 font-bold">
                        <i data-lucide="lock" class="h-4 w-4"></i>
                        <span>Status Kunci Reservasi Slot</span>
                    </p>
                    <p class="mt-1">
                        @if(in_array($booking->status, \App\Models\Booking::ACTIVE_RESERVATION_STATUSES, true))
                            {{ $booking->reservations->count() }} dari {{ $booking->timeSlots->count() }} slot terkunci aktif di <code class="font-mono">room_slot_reservations</code>.
                        @else
                            Reservasi slot telah dilepaskan (Status: {{ $booking->statusLabel() }}).
                        @endif
                    </p>
                </div>

                @if($booking->isRejected() && $booking->rejection_reason)
                    <div class="rounded-2xl border border-rose-300 bg-rose-50 p-4 text-xs text-rose-900">
                        <p class="font-bold">Alasan Penolakan:</p>
                        <p class="mt-1">{{ $booking->rejection_reason }}</p>
                    </div>
                @endif

                <dl class="grid gap-5 sm:grid-cols-2 text-sm">
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Pemohon</dt>
                        <dd class="mt-1 font-bold text-[#153D32]">{{ $booking->user?->name }}</dd>
                        <dd class="text-xs text-[#20251F]/65">{{ $booking->user?->roleLabel() }} &bull; {{ $booking->user?->identity_number ?: '-' }}</dd>
                        <dd class="text-xs text-[#20251F]/65">{{ $booking->user?->unit ?: '-' }} &bull; {{ $booking->user?->phone ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Ruangan &amp; Gedung</dt>
                        <dd class="mt-1 font-bold text-[#20251F]">{{ $booking->room?->code }} — {{ $booking->room?->name }}</dd>
                        <dd class="text-xs text-[#20251F]/65">{{ $booking->room?->building?->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Tanggal Penggunaan</dt>
                        <dd class="mt-1 font-bold text-[#20251F]">{{ $booking->booking_date?->translatedFormat('l, d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Jumlah Peserta</dt>
                        <dd class="mt-1 font-bold text-[#20251F]">{{ $booking->participant_count }} / {{ $booking->room?->capacity }} orang</dd>
                    </div>
                </dl>

                <div class="border-t border-[#20251F]/10 pt-5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#20251F]/55">Slot Waktu</p>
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

                @if($booking->approver)
                    <div class="border-t border-[#20251F]/10 pt-4 text-xs text-[#20251F]/65">
                        Diproses oleh <strong class="text-[#153D32]">{{ $booking->approver->name }}</strong> pada {{ $booking->approved_at?->format('d M Y H:i') }}.
                    </div>
                @endif
            </div>
        </div>

        <!-- Audit Log -->
        <div class="editorial-card p-6 sm:p-8 lg:col-span-5 self-start">
            <p class="eyebrow">Audit Trail</p>
            <h2 class="mt-1 font-editorial text-2xl text-[#153D32]">Log Perubahan Status</h2>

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

    <!-- Reject Modal -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#20251F]/55 p-4 backdrop-blur-xs">
        <div @click.away="rejectModal = false" class="editorial-card w-full max-w-md p-6">
            <h3 class="font-editorial text-2xl text-[#153D32]">Tolak Pengajuan Booking</h3>
            <p class="mt-1 text-xs text-[#20251F]/65">Alasan penolakan wajib diisi. Reservasi slot akan otomatis dilepaskan.</p>

            <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="rejection_reason" class="input-label">Alasan Penolakan</label>
                    <textarea id="rejection_reason" name="rejection_reason" rows="3" required minlength="5" placeholder="Jelaskan alasan penolakan pengajuan..." class="input-field"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="rejectModal = false" class="btn-secondary text-xs">Batal</button>
                    <button type="submit" class="btn-danger text-xs">Tolak &amp; Lepaskan Slot</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Cancel Modal -->
    <div x-show="cancelModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#20251F]/55 p-4 backdrop-blur-xs">
        <div @click.away="cancelModal = false" class="editorial-card w-full max-w-md p-6">
            <h3 class="font-editorial text-2xl text-[#153D32]">Batalkan Booking</h3>
            <p class="mt-1 text-xs text-[#20251F]/65">Slot akan dilepaskan kembali ke katalog ketersediaan.</p>

            <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="cancellation_reason" class="input-label">Alasan Pembatalan</label>
                    <textarea id="cancellation_reason" name="cancellation_reason" rows="3" placeholder="Tuliskan alasan pembatalan..." class="input-field"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="cancelModal = false" class="btn-secondary text-xs">Tutup</button>
                    <button type="submit" class="btn-danger text-xs">Konfirmasi Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
