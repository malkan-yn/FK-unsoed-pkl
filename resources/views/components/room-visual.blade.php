@props(['room', 'aspect' => 'aspect-[16/10]', 'variant' => 'default'])

@php
    $bgTone = match ($room->room_type) {
        'auditorium' => 'from-[#153D32] via-[#1C4D3F] to-[#285B47]',
        'laboratorium', 'ruang_osce' => 'from-[#1E473A] via-[#285B47] to-[#153D32]',
        default => 'from-[#20251F] via-[#153D32] to-[#285B47]',
    };
@endphp

<div {{ $attributes->merge(['class' => "relative overflow-hidden bg-[#ECE8DA] {$aspect}"]) }}>
    @if($room->imageUrl())
        <img src="{{ $room->imageUrl() }}"
             alt="{{ $room->name }}"
             class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#153D32]/55 via-transparent to-transparent"></div>
    @else
        <!-- Bespoke Architectural & Medical-Scientific Visual Fallback (No Stock Photos) -->
        <div class="relative flex h-full w-full flex-col justify-between bg-gradient-to-br {{ $bgTone }} p-5 text-[#F6F4EC]">
            <div class="pointer-events-none absolute inset-0 bg-scientific-grid-dark opacity-75"></div>

            <!-- Subtle Anatomical / Botanical Architectural Linework -->
            <svg viewBox="0 0 320 200" fill="none" class="pointer-events-none absolute right-0 bottom-0 h-4/5 w-4/5 opacity-20" aria-hidden="true">
                <path d="M40 190C40 110 110 45 190 45C245 45 288 76 310 120" stroke="#F6F4EC" stroke-width="1.2"/>
                <path d="M85 190C85 130 132 82 192 82C236 82 272 108 292 146" stroke="#FFDF16" stroke-width="1"/>
                <path d="M130 190C130 150 158 120 195 120C224 120 248 138 262 164" stroke="#F6F4EC" stroke-width="1"/>
                <line x1="20" y1="28" x2="300" y2="28" stroke="#F6F4EC" stroke-width="0.6" stroke-dasharray="4 4"/>
                <circle cx="190" cy="45" r="3" fill="#FFDF16"/>
            </svg>

            <div class="relative flex items-center justify-between gap-2">
                <span class="rounded-full border border-[#F6F4EC]/25 bg-[#F6F4EC]/10 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.16em] text-[#F6F4EC] backdrop-blur-xs">
                    {{ $room->roomTypeLabel() }}
                </span>
                <span class="font-mono text-[11px] font-semibold text-[#FFDF16]">
                    {{ $room->floor ?: 'FK UNSOED' }}
                </span>
            </div>

            <div class="relative">
                <p class="font-editorial text-3xl leading-none tracking-tight text-[#F6F4EC] sm:text-4xl">
                    {{ $room->code }}
                </p>
                <p class="mt-1.5 text-xs font-medium text-[#F6F4EC]/75">
                    {{ $room->building?->name }}
                </p>
            </div>
        </div>
    @endif
</div>
