@if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition
         class="mb-5 flex items-start justify-between gap-3 rounded-2xl border border-[#285B47]/25 bg-[#285B47]/10 px-4 py-3.5 text-sm text-[#153D32]">
        <div class="flex items-start gap-2.5">
            <i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-[#285B47]"></i>
            <p class="font-medium">{{ session('success') }}</p>
        </div>
        <button type="button" @click="show = false" class="text-[#153D32]/70 hover:text-[#153D32] cursor-pointer">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>
@endif

@if(session('error'))
    <div x-data="{ show: true }" x-show="show" x-transition
         class="mb-5 flex items-start justify-between gap-3 rounded-2xl border border-rose-300 bg-rose-50 px-4 py-3.5 text-sm text-rose-900">
        <div class="flex items-start gap-2.5">
            <i data-lucide="alert-circle" class="mt-0.5 h-4 w-4 shrink-0 text-rose-700"></i>
            <p class="font-medium">{{ session('error') }}</p>
        </div>
        <button type="button" @click="show = false" class="text-rose-700 hover:text-rose-900 cursor-pointer">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="mb-5 rounded-2xl border border-rose-300 bg-rose-50 px-4 py-3.5 text-sm text-rose-900">
        <div class="flex items-center gap-2 font-semibold">
            <i data-lucide="alert-triangle" class="h-4 w-4 text-rose-700"></i>
            <span>Terdapat kesalahan pada isian formulir:</span>
        </div>
        <ul class="mt-1.5 list-disc space-y-0.5 pl-6 text-xs text-rose-800">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
