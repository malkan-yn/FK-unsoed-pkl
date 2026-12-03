@props(['href', 'active' => false, 'icon' => 'circle', 'badge' => null, 'title' => ''])

<a href="{{ $href }}"
   title="{{ $title ?: trim(strip_tags($slot)) }}"
   class="group flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-xs font-semibold transition {{ $active ? 'bg-[#FFDF16] text-[#20251F] shadow-xs' : 'text-[#F6F4EC]/75 hover:bg-white/10 hover:text-white' }}">
    <span class="flex items-center gap-3 min-w-0">
        <i data-lucide="{{ $icon }}" class="h-4 w-4 shrink-0 {{ $active ? 'text-[#20251F]' : 'text-[#F6F4EC]/70 group-hover:text-[#FFDF16]' }}"></i>
        <span class="truncate">{{ $slot }}</span>
    </span>
    @if($badge)
        <span class="inline-flex min-w-5 items-center justify-center rounded-full px-1.5 py-0.5 text-[10px] font-bold {{ $active ? 'bg-[#153D32] text-[#FFDF16]' : 'bg-[#FFDF16] text-[#20251F]' }}">
            {{ $badge }}
        </span>
    @endif
</a>
