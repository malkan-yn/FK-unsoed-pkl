@props(['size' => 'md', 'light' => false])

@php
    $dim = match ($size) {
        'sm' => 'h-8 w-8',
        'lg' => 'h-12 w-12',
        default => 'h-9 w-9',
    };
    $bg = $light ? 'bg-[#F6F4EC] text-[#153D32]' : 'bg-[#153D32] text-[#F6F4EC]';
@endphp

<div {{ $attributes->merge(['class' => "relative inline-flex shrink-0 items-center justify-center rounded-xl {$dim} {$bg}"]) }}>
    <!-- Minimalist geometric architectural & botanical-medical emblem (not an official seal) -->
    <svg viewBox="0 0 36 36" fill="none" class="h-5 w-5" aria-hidden="true">
        <path d="M18 4L30 11V25L18 32L6 25V11L18 4Z" stroke="currentColor" stroke-width="1.6" stroke-opacity="0.45"/>
        <path d="M18 9V27M11 18H25" stroke="#FFDF16" stroke-width="2.2" stroke-linecap="round"/>
        <circle cx="18" cy="18" r="2.2" fill="currentColor"/>
    </svg>
</div>
