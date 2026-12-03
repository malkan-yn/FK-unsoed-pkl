@props(['title', 'value', 'icon' => 'layers', 'tone' => 'navy', 'subtitle' => null, 'href' => null])

@php
    $tones = [
        'navy' => 'bg-[#0F2942]/10 text-[#0F2942]',
        'teal' => 'bg-teal-50 text-teal-700',
        'sky' => 'bg-sky-50 text-sky-700',
        'amber' => 'bg-amber-50 text-amber-700',
        'rose' => 'bg-rose-50 text-rose-700',
    ];
    $iconClasses = $tones[$tone] ?? $tones['navy'];
@endphp

<div class="card-surface p-5 flex items-start justify-between gap-4 transition hover:border-slate-300">
    <div class="min-w-0">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $title }}</p>
        <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900">{{ $value }}</p>
        @if($subtitle)
            <p class="mt-1 text-xs text-slate-500 truncate">{{ $subtitle }}</p>
        @endif
        @if($href)
            <a href="{{ $href }}" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-[#0D9488] hover:text-[#0F766E]">
                Lihat detail <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </a>
        @endif
    </div>
    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $iconClasses }}">
        <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
    </div>
</div>
