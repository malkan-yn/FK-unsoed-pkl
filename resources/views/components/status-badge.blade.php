@props(['status', 'type' => 'booking'])

@php
    $styles = match ($type) {
        'room' => [
            'active' => ['bg-[#285B47]/12 text-[#153D32] border-[#285B47]/25', 'Tersedia'],
            'maintenance' => ['bg-[#FFDF16]/25 text-[#20251F] border-[#FFDF16]/60', 'Maintenance'],
            'inactive' => ['bg-[#20251F]/8 text-[#20251F]/65 border-[#20251F]/15', 'Nonaktif'],
        ],
        default => [
            'pending' => ['bg-[#FFDF16]/28 text-[#20251F] border-[#20251F]/20', 'Menunggu Persetujuan'],
            'approved' => ['bg-[#153D32] text-[#F6F4EC] border-[#153D32]', 'Disetujui'],
            'rejected' => ['bg-rose-50 text-rose-800 border-rose-200', 'Ditolak'],
            'cancelled' => ['bg-[#20251F]/8 text-[#20251F]/65 border-[#20251F]/15', 'Dibatalkan'],
            'completed' => ['bg-[#285B47]/12 text-[#285B47] border-[#285B47]/25', 'Selesai'],
        ],
    };

    [$classes, $label] = $styles[$status] ?? ['bg-slate-100 text-slate-700 border-slate-200', ucfirst((string) $status)];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold tracking-wide {$classes}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-80"></span>
    {{ $label }}
</span>
