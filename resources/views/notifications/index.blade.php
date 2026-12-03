@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page-eyebrow', 'Pusat Pemberitahuan')
@section('page-title', 'Notifikasi Sistem')
@section('page-subtitle', 'Pemberitahuan pengajuan, persetujuan, penolakan, pembatalan, dan pengingat jadwal.')

@section('page-actions')
    @if($unreadCount > 0)
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="btn-secondary px-4 py-2 text-xs">
                <i data-lucide="check-check" class="h-3.5 w-3.5 text-[#285B47]"></i>
                <span>Tandai Semua Dibaca ({{ $unreadCount }})</span>
            </button>
        </form>
    @endif
@endsection

@section('content')
<div class="mx-auto max-w-4xl space-y-4">
    <div class="editorial-card divide-y divide-[#20251F]/10 overflow-hidden">
        @forelse($notifications as $notification)
            @php
                $data = $notification->data;
                $isUnread = is_null($notification->read_at);
                $cat = $data['category'] ?? 'info';
                $icon = match ($cat) {
                    'approved' => 'check-circle-2',
                    'rejected' => 'x-circle',
                    'cancelled' => 'ban',
                    'pending_approval' => 'clock-alert',
                    'reminder' => 'alarm-clock',
                    default => 'bell',
                };
                $tone = match ($cat) {
                    'approved' => 'bg-[#153D32] text-[#FFDF16]',
                    'rejected' => 'bg-rose-100 text-rose-800',
                    'cancelled' => 'bg-[#20251F]/10 text-[#20251F]/70',
                    'pending_approval' => 'bg-[#FFDF16] text-[#20251F]',
                    'reminder' => 'bg-[#285B47]/15 text-[#153D32]',
                    default => 'bg-[#F6F4EC] text-[#153D32]',
                };
            @endphp
            <div class="flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center {{ $isUnread ? 'bg-[#F6F4EC]/75' : 'bg-white' }}">
                <div class="flex items-start gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $tone }}">
                        <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-sm font-bold text-[#153D32]">{{ $data['title'] ?? 'Notifikasi Sistem' }}</p>
                            @if($isUnread)
                                <span class="h-2 w-2 rounded-full bg-[#FFDF16] ring-1 ring-[#153D32]"></span>
                            @endif
                        </div>
                        <p class="mt-1 text-xs leading-relaxed text-[#20251F]/75">{{ $data['message'] ?? '' }}</p>
                        <p class="mt-1.5 text-[11px] text-[#20251F]/45">{{ $notification->created_at?->diffForHumans() }} ({{ $notification->created_at?->format('d M Y H:i') }})</p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    @if(!empty($data['url']))
                        <form method="POST" action="{{ route('notifications.read', ['id' => $notification->id, 'redirect' => 1]) }}">
                            @csrf
                            <button type="submit" class="btn-primary px-4 py-1.5 text-xs">Buka</button>
                        </form>
                    @endif
                    @if($isUnread)
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            <button type="submit" class="btn-secondary px-3 py-1.5 text-xs">Tandai Dibaca</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-8">
                <x-empty-state icon="bell-off" title="Belum ada notifikasi" description="Semua pemberitahuan aktivitas booking Anda akan muncul di sini." />
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div>{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
