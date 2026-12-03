@props(['icon' => 'inbox', 'title', 'description' => null])

<div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-[#20251F]/18 bg-[#F6F4EC]/60 px-6 py-12 text-center">
    <div class="flex h-12 w-12 items-center justify-center rounded-full border border-[#153D32]/15 bg-white text-[#153D32]">
        <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
    </div>
    <h3 class="mt-3.5 font-editorial text-lg text-[#20251F]">{{ $title }}</h3>
    @if($description)
        <p class="mt-1 max-w-md text-xs leading-relaxed text-[#20251F]/65">{{ $description }}</p>
    @endif
    @if(isset($action))
        <div class="mt-4">{{ $action }}</div>
    @endif
</div>
