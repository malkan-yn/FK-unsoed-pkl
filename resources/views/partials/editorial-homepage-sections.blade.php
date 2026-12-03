@php
    $heroRoom = $featuredRooms->first();
    $todayLabel = now()->translatedFormat('l, d F Y');
@endphp

<!-- Editorial Hero Section -->
<section class="relative overflow-hidden bg-[#F6F4EC] bg-scientific-grid border-b border-[#20251F]/10">
    <!-- Subtle Botanical & Geometric Motif -->
    <svg viewBox="0 0 600 400" fill="none" class="pointer-events-none absolute -top-12 -right-16 h-[420px] w-[620px] opacity-[0.07]" aria-hidden="true">
        <path d="M560 40C420 60 320 150 280 280C250 375 160 390 80 390" stroke="#153D32" stroke-width="2"/>
        <path d="M590 110C460 125 380 205 340 320" stroke="#285B47" stroke-width="1.5"/>
        <circle cx="430" cy="145" r="95" stroke="#153D32" stroke-width="1" stroke-dasharray="6 6"/>
        <path d="M430 95V195M380 145H480" stroke="#153D32" stroke-width="1.2"/>
    </svg>

    <div class="relative mx-auto max-w-7xl px-5 pt-10 pb-14 sm:px-8 sm:pt-14 sm:pb-20">
        <!-- Institutional Eyebrow Bar -->
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#20251F]/12 pb-5">
            <p class="eyebrow">Fakultas Kedokteran &bull; Universitas Jenderal Soedirman</p>
            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#20251F]/60">
                Purwokerto &bull; {{ $todayLabel }}
            </p>
        </div>

        <!-- Asymmetric Editorial Hero Composition -->
        <div class="mt-10 grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
            <!-- Left 7 Columns: Oversized Typography & Supporting Statement -->
            <div class="lg:col-span-7">
                <h1 class="font-editorial text-5xl leading-[0.96] tracking-tight text-[#153D32] sm:text-6xl lg:text-[5.25rem]">
                    Find Your Space.<br>
                    <span class="italic text-[#285B47]">Make Your Moment.</span>
                </h1>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-[#20251F]/75 sm:text-lg">
                    Discover and reserve academic spaces across the Faculty of Medicine, Universitas Jenderal Soedirman.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    @auth
                        @can('create', \App\Models\Booking::class)
                            <a href="{{ route('bookings.create') }}" class="btn-primary px-7 py-3.5 text-sm">
                                <span>Mulai Ajukan Ruangan</span>
                                <i data-lucide="arrow-up-right" class="h-4 w-4 text-[#FFDF16]"></i>
                            </a>
                        @endcan
                        <a href="{{ route('rooms.catalog') }}" class="btn-secondary px-6 py-3.5 text-sm">
                            <span>Jelajahi Katalog</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary px-7 py-3.5 text-sm">
                            <span>Masuk &amp; Ajukan Ruang</span>
                            <i data-lucide="arrow-up-right" class="h-4 w-4 text-[#FFDF16]"></i>
                        </a>
                        <a href="#spaces" class="btn-secondary px-6 py-3.5 text-sm">
                            <span>Lihat Ruangan</span>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Right 5 Columns: Architectural Arch Visual Frame -->
            <div class="lg:col-span-5 flex flex-col items-center lg:items-end">
                <div class="relative w-full max-w-sm">
                    <!-- Restrained UNSOED Yellow Architectural Tag -->
                    <div class="absolute -top-3 -left-3 z-10 rounded-full bg-[#FFDF16] px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#20251F] shadow-sm">
                        {{ $featuredRooms->count() }} Ruang Pilihan
                    </div>

                    <div class="overflow-hidden rounded-t-[180px] rounded-b-[28px] border border-[#153D32]/20 bg-[#153D32] p-2.5 shadow-xl">
                        @if($heroRoom && $heroRoom->imageUrl())
                            <div class="relative aspect-[4/5] overflow-hidden rounded-t-[170px] rounded-b-[20px]">
                                <img src="{{ $heroRoom->imageUrl() }}" alt="{{ $heroRoom->name }}" class="h-full w-full object-cover">
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#153D32]/90 via-[#153D32]/30 to-transparent p-6 text-[#F6F4EC]">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#FFDF16]">{{ $heroRoom->code }} &bull; {{ $heroRoom->building?->name }}</p>
                                    <p class="mt-1 font-editorial text-2xl leading-tight">{{ $heroRoom->name }}</p>
                                </div>
                            </div>
                        @else
                            <div class="relative flex aspect-[4/5] flex-col justify-between overflow-hidden rounded-t-[170px] rounded-b-[20px] bg-gradient-to-b from-[#153D32] via-[#1C4A3C] to-[#285B47] bg-scientific-grid-dark p-7 text-[#F6F4EC]">
                                <div class="flex items-center justify-between pt-4">
                                    <span class="rounded-full border border-white/25 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em]">Medical Campus</span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-[#FFDF16]"></span>
                                </div>

                                <!-- Architectural Arch Line Graphic -->
                                <svg viewBox="0 0 240 200" fill="none" class="mx-auto my-2 h-44 w-full opacity-80" aria-hidden="true">
                                    <path d="M40 190V95C40 50.8 75.8 15 120 15C164.2 15 200 50.8 200 95V190" stroke="#F6F4EC" stroke-width="1.4" stroke-opacity="0.65"/>
                                    <path d="M68 190V102C68 73.3 91.3 50 120 50C148.7 50 172 73.3 172 102V190" stroke="#FFDF16" stroke-width="1.4" stroke-opacity="0.8"/>
                                    <line x1="20" y1="190" x2="220" y2="190" stroke="#F6F4EC" stroke-width="1.4"/>
                                    <line x1="120" y1="15" x2="120" y2="190" stroke="#F6F4EC" stroke-width="0.7" stroke-dasharray="4 4"/>
                                    <circle cx="120" cy="102" r="14" stroke="#F6F4EC" stroke-width="1"/>
                                    <path d="M120 94V110M112 102H128" stroke="#FFDF16" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>

                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#FFDF16]">
                                        {{ $heroRoom ? $heroRoom->code . ' · Kapasitas ' . $heroRoom->capacity : 'FK UNSOED Purwokerto' }}
                                    </p>
                                    <p class="mt-1 font-editorial text-2xl leading-tight text-white">
                                        {{ $heroRoom ? $heroRoom->name : 'Ruang Kuliah & Laboratorium Terpadu' }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Integrated Room Search Panel -->
        <form method="GET"
              action="{{ auth()->check() ? route('rooms.catalog') : route('login') }}"
              class="mt-10 rounded-2xl border border-[#20251F]/15 bg-white p-4 shadow-[0_12px_36px_rgba(21,61,50,0.08)] sm:p-5">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-4">
                    <label for="hero_search" class="input-label">Cari Ruangan / Kode</label>
                    <div class="relative">
                        <input id="hero_search" name="search" type="text" placeholder="Auditorium, OSCE, Lab Anatomi..." class="input-field pl-10">
                        <i data-lucide="search" class="pointer-events-none absolute top-3 left-3.5 h-4 w-4 text-[#20251F]/40"></i>
                    </div>
                </div>

                <div class="lg:col-span-3">
                    <label for="hero_building" class="input-label">Gedung</label>
                    <select id="hero_building" name="building_id" class="input-field">
                        <option value="">Semua Gedung</option>
                        @foreach($buildings as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label for="hero_type" class="input-label">Jenis Ruangan</label>
                    <select id="hero_type" name="room_type" class="input-field">
                        <option value="">Semua Jenis</option>
                        @foreach($roomTypes as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <button type="submit" class="btn-primary w-full py-2.5 text-xs uppercase tracking-wider">
                        <span>Cari Ruang</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Featured Spaces (Asymmetric Editorial Section) -->
<section id="spaces" class="mx-auto max-w-7xl px-5 py-14 sm:px-8 sm:py-18">
    <div class="flex flex-col justify-between gap-4 border-b border-[#20251F]/12 pb-6 sm:flex-row sm:items-end">
        <div>
            <p class="eyebrow">Ruang Pilihan Fakultas</p>
            <h2 class="mt-2 font-editorial text-3xl text-[#153D32] sm:text-4xl">Featured Academic Spaces</h2>
        </div>
        <a href="{{ auth()->check() ? route('rooms.catalog') : route('login') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.14em] text-[#153D32] hover:text-[#285B47]">
            <span>Lihat Seluruh Katalog</span>
            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
        </a>
    </div>

    @if($featuredRooms->isEmpty())
        <div class="mt-8">
            <x-empty-state icon="building-2" title="Belum ada ruangan aktif" description="Admin Fakultas dapat menambahkan gedung dan ruangan melalui panel administrasi." />
        </div>
    @else
        <div class="mt-8 grid gap-6 lg:grid-cols-12">
            @foreach($featuredRooms as $index => $room)
                @php
                    $isLead = $index === 0;
                    $colSpan = $isLead ? 'lg:col-span-7' : ($index === 1 ? 'lg:col-span-5' : 'lg:col-span-6');
                    $aspect = $isLead ? 'aspect-[16/10]' : ($index === 1 ? 'aspect-[4/3]' : 'aspect-[16/9]');
                    $reservedCount = ($todayReservations->get($room->id) ?? collect())->count();
                    $availToday = max(0, $timeSlots->count() - $reservedCount);
                @endphp
                <article class="group editorial-card overflow-hidden transition duration-300 hover:-translate-y-0.5 hover:border-[#153D32]/35 {{ $colSpan }}">
                    <a href="{{ auth()->check() ? route('rooms.show', $room) : route('login') }}" class="block">
                        <div class="relative">
                            <x-room-visual :room="$room" :aspect="$aspect" />
                            <div class="absolute bottom-3 left-3 flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-[#153D32] shadow-xs">
                                    {{ $availToday }}/{{ $timeSlots->count() }} Slot Tersedia Hari Ini
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#285B47]">
                                        {{ $room->code }} &bull; {{ $room->building?->name }}
                                    </p>
                                    <h3 class="mt-1 font-editorial text-2xl text-[#153D32] group-hover:text-[#285B47] transition">
                                        {{ $room->name }}
                                    </h3>
                                </div>
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-[#F6F4EC] px-3 py-1 text-xs font-bold text-[#20251F]">
                                    <i data-lucide="users" class="h-3.5 w-3.5 text-[#285B47]"></i>
                                    {{ $room->capacity }}
                                </span>
                            </div>

                            <p class="mt-2.5 line-clamp-2 text-xs leading-relaxed text-[#20251F]/65">
                                {{ $room->description ?: 'Ruang akademik terstandarisasi untuk kegiatan perkuliahan, koordinasi, dan seminar di lingkungan FK UNSOED.' }}
                            </p>

                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-[#20251F]/10 pt-4">
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($room->facilities->take(3) as $facility)
                                        <span class="rounded-full border border-[#20251F]/12 bg-[#F6F4EC]/70 px-2.5 py-0.5 text-[11px] font-medium text-[#20251F]/80">
                                            {{ $facility->name }}
                                        </span>
                                    @endforeach
                                </div>
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-[#153D32]">
                                    Periksa Jadwal <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition group-hover:translate-x-0.5"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
    @endif
</section>

<!-- Live Today's Slot Availability Preview -->
<section id="availability" class="border-y border-[#20251F]/10 bg-white py-14 sm:py-16">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
            <div class="lg:col-span-4">
                <p class="eyebrow">Jadwal Slot Terstruktur</p>
                <h2 class="mt-2 font-editorial text-3xl text-[#153D32]">Today's Slot Overview</h2>
                <p class="mt-3 text-sm leading-relaxed text-[#20251F]/70">
                    Seluruh pemesanan ruangan menggunakan slot waktu baku yang dikelola Admin Fakultas. Anda dapat memilih beberapa slot sekaligus tanpa bentrok.
                </p>
                <div class="mt-6 flex flex-wrap gap-2 text-[11px] font-semibold">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#285B47]/12 px-3 py-1 text-[#153D32]">
                        <span class="h-2 w-2 rounded-full bg-[#285B47]"></span> Tersedia
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FFDF16]/35 px-3 py-1 text-[#20251F]">
                        <span class="h-2 w-2 rounded-full bg-[#20251F]"></span> Terpesan / Ditahan
                    </span>
                </div>
            </div>

            <div class="lg:col-span-8">
                <div class="overflow-x-auto rounded-2xl border border-[#20251F]/12">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F6F4EC] text-[11px] font-bold uppercase tracking-wider text-[#153D32]">
                            <tr>
                                <th class="px-4 py-3.5">Ruangan</th>
                                @foreach($timeSlots as $slot)
                                    <th class="px-3 py-3.5 text-center whitespace-nowrap">
                                        <span class="block">{{ $slot->name }}</span>
                                        <span class="font-mono text-[10px] font-medium text-[#20251F]/60">{{ $slot->formattedRange() }}</span>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#20251F]/10 bg-white">
                            @forelse($featuredRooms as $room)
                                @php
                                    $roomResIds = ($todayReservations->get($room->id) ?? collect())->pluck('time_slot_id')->all();
                                @endphp
                                <tr class="hover:bg-[#F6F4EC]/45">
                                    <td class="px-4 py-3.5">
                                        <a href="{{ auth()->check() ? route('rooms.show', $room) : route('login') }}" class="font-bold text-[#153D32] hover:underline">
                                            {{ $room->code }}
                                        </a>
                                        <p class="text-[11px] text-[#20251F]/65">{{ $room->name }}</p>
                                    </td>
                                    @foreach($timeSlots as $slot)
                                        @php $isReserved = in_array($slot->id, $roomResIds, true); @endphp
                                        <td class="px-3 py-3.5 text-center">
                                            @if($isReserved)
                                                <span class="inline-flex rounded-full bg-[#FFDF16]/40 px-2.5 py-0.5 text-[10px] font-bold text-[#20251F]">Terisi</span>
                                            @else
                                                <span class="inline-flex rounded-full bg-[#285B47]/12 px-2.5 py-0.5 text-[10px] font-bold text-[#153D32]">Kosong</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ max(2, $timeSlots->count() + 1) }}" class="px-4 py-8 text-center text-xs text-[#20251F]/60">
                                        Belum ada data ruangan atau slot waktu aktif.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
