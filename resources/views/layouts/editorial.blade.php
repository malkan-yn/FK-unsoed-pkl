@inject('settingService', 'App\Services\SettingService')
@php
    $user = auth()->user();
    $unreadCount = $user ? $user->unreadNotifications()->count() : 0;
    $facultyShort = $settingService->facultyShortName();
    $facultyName = $settingService->facultyName();
    $fullBleed = trim($__env->yieldContent('full_bleed')) === 'true';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMRU') — {{ $facultyShort }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-serif-display:400,400i|manrope:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F6F4EC] text-[#20251F] antialiased pb-20 lg:pb-0" x-data="{ menuOpen: false }">
    <!-- Minimal Editorial Top Navigation -->
    <header class="sticky top-0 z-40 border-b border-[#20251F]/10 bg-[#F6F4EC]/92 backdrop-blur-md">
        <div class="mx-auto flex h-18 max-w-7xl items-center justify-between gap-4 px-5 sm:px-8">
            <!-- Left: Menu + Faculty Brand -->
            <div class="flex items-center gap-3.5">
                <button type="button"
                        @click="menuOpen = true"
                        aria-label="Buka menu navigasi"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#20251F]/15 bg-white/70 text-[#153D32] transition hover:border-[#153D32] hover:bg-white cursor-pointer lg:hidden">
                    <i data-lucide="menu" class="h-4.5 w-4.5"></i>
                </button>

                <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="flex items-center gap-3">
                    <x-brand-mark size="sm" />
                    <div class="leading-tight">
                        <span class="block text-xs font-extrabold uppercase tracking-[0.18em] text-[#153D32]">{{ $facultyShort }}</span>
                        <span class="hidden text-[11px] font-medium text-[#20251F]/60 sm:block">Space &amp; Room Reservation</span>
                    </div>
                </a>
            </div>

            <!-- Center: Institutional / Primary Links -->
            <nav class="hidden items-center gap-7 text-xs font-bold uppercase tracking-[0.14em] text-[#20251F]/70 lg:flex">
                @auth
                    <a href="{{ route('dashboard') }}" class="transition hover:text-[#153D32] {{ request()->routeIs('dashboard') ? 'text-[#153D32] underline decoration-[#FFDF16] decoration-2 underline-offset-8' : '' }}">Beranda</a>
                    <a href="{{ route('rooms.catalog') }}" class="transition hover:text-[#153D32] {{ request()->routeIs('rooms.*') ? 'text-[#153D32] underline decoration-[#FFDF16] decoration-2 underline-offset-8' : '' }}">Katalog Ruang</a>
                    <a href="{{ route('calendar.index') }}" class="transition hover:text-[#153D32] {{ request()->routeIs('calendar.*') ? 'text-[#153D32] underline decoration-[#FFDF16] decoration-2 underline-offset-8' : '' }}">Kalender</a>
                    <a href="{{ route('bookings.index') }}" class="transition hover:text-[#153D32] {{ request()->routeIs('bookings.index') || request()->routeIs('bookings.show') ? 'text-[#153D32] underline decoration-[#FFDF16] decoration-2 underline-offset-8' : '' }}">Riwayat</a>
                @else
                    <a href="#spaces" class="transition hover:text-[#153D32]">Ruangan</a>
                    <a href="#availability" class="transition hover:text-[#153D32]">Slot Waktu</a>
                    <a href="#institution" class="transition hover:text-[#153D32]">Institusi</a>
                @endauth
            </nav>

            <!-- Right: Notification + User / Reserve CTA -->
            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('notifications.index') }}"
                       class="relative inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#20251F]/15 bg-white/80 text-[#20251F] transition hover:border-[#153D32]"
                       title="Notifikasi">
                        <i data-lucide="bell" class="h-4 w-4"></i>
                        @if($unreadCount > 0)
                            <span class="absolute -top-0.5 -right-0.5 flex h-4.5 min-w-4.5 items-center justify-center rounded-full bg-[#FFDF16] px-1 text-[10px] font-extrabold text-[#20251F] ring-2 ring-[#F6F4EC]">
                                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                            </span>
                        @endif
                    </a>

                    @can('create', \App\Models\Booking::class)
                        <a href="{{ route('bookings.create') }}" class="hidden sm:inline-flex btn-primary px-5 py-2.5 text-xs uppercase tracking-wider">
                            <span>Ajukan Ruang</span>
                            <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 text-[#FFDF16]"></i>
                        </a>
                    @endcan

                    <!-- User Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button type="button"
                                @click="open = !open"
                                class="inline-flex h-10 items-center gap-2 rounded-full border border-[#20251F]/15 bg-white/90 px-3 text-xs font-semibold text-[#20251F] transition hover:border-[#153D32] cursor-pointer">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#153D32] text-[10px] font-bold text-[#F6F4EC]">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </span>
                            <span class="hidden max-w-28 truncate md:inline">{{ $user->name }}</span>
                            <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-[#20251F]/60"></i>
                        </button>

                        <div x-show="open"
                             x-cloak
                             @click.away="open = false"
                             x-transition
                             class="absolute right-0 mt-2 w-60 rounded-2xl border border-[#20251F]/12 bg-white p-2 shadow-xl">
                            <div class="border-b border-[#20251F]/10 px-3 py-2.5">
                                <p class="truncate text-xs font-bold text-[#20251F]">{{ $user->name }}</p>
                                <p class="truncate text-[11px] text-[#285B47] font-semibold">{{ $user->roleLabel() }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="mt-1 flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-medium text-[#20251F] hover:bg-[#F6F4EC]">
                                <i data-lucide="user-cog" class="h-4 w-4 text-[#285B47]"></i> Pengaturan Profil
                            </a>
                            <a href="{{ route('bookings.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-medium text-[#20251F] hover:bg-[#F6F4EC]">
                                <i data-lucide="history" class="h-4 w-4 text-[#285B47]"></i> Riwayat Booking
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-[#20251F]/10 pt-1">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50 cursor-pointer">
                                    <i data-lucide="log-out" class="h-4 w-4"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-primary px-6 py-2.5 text-xs uppercase tracking-[0.14em]">
                        <span>Masuk Portal</span>
                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 text-[#FFDF16]"></i>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Mobile Slide-over Drawer -->
    <div x-show="menuOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
        <div @click="menuOpen = false" class="fixed inset-0 bg-[#20251F]/55 backdrop-blur-xs"></div>
        <div class="fixed inset-y-0 left-0 flex w-80 max-w-[85vw] flex-col bg-[#153D32] p-6 text-[#F6F4EC] shadow-2xl">
            <div class="flex items-center justify-between border-b border-white/15 pb-4">
                <div class="flex items-center gap-3">
                    <x-brand-mark size="sm" :light="true" />
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest">{{ $facultyShort }}</p>
                        <p class="text-[11px] text-[#F6F4EC]/70">Portal Ruang Akademik</p>
                    </div>
                </div>
                <button type="button" @click="menuOpen = false" class="rounded-full p-1.5 text-[#F6F4EC]/80 hover:bg-white/10">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <nav class="mt-6 flex-1 space-y-2 text-sm font-semibold">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 hover:bg-white/10">
                        <i data-lucide="compass" class="h-4 w-4 text-[#FFDF16]"></i> Beranda
                    </a>
                    <a href="{{ route('rooms.catalog') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 hover:bg-white/10">
                        <i data-lucide="door-open" class="h-4 w-4 text-[#FFDF16]"></i> Katalog Ruangan
                    </a>
                    @can('create', \App\Models\Booking::class)
                        <a href="{{ route('bookings.create') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 hover:bg-white/10">
                            <i data-lucide="calendar-plus" class="h-4 w-4 text-[#FFDF16]"></i> Ajukan Booking
                        </a>
                    @endcan
                    <a href="{{ route('calendar.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 hover:bg-white/10">
                        <i data-lucide="calendar-days" class="h-4 w-4 text-[#FFDF16]"></i> Kalender Ketersediaan
                    </a>
                    <a href="{{ route('bookings.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 hover:bg-white/10">
                        <i data-lucide="history" class="h-4 w-4 text-[#FFDF16]"></i> Riwayat Booking
                    </a>
                    <a href="{{ route('notifications.index') }}" class="flex items-center justify-between rounded-xl px-3.5 py-2.5 hover:bg-white/10">
                        <span class="flex items-center gap-3"><i data-lucide="bell" class="h-4 w-4 text-[#FFDF16]"></i> Notifikasi</span>
                        @if($unreadCount > 0)
                            <span class="rounded-full bg-[#FFDF16] px-2 py-0.5 text-[10px] font-bold text-[#20251F]">{{ $unreadCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 hover:bg-white/10">
                        <i data-lucide="user" class="h-4 w-4 text-[#FFDF16]"></i> Pengaturan Profil
                    </a>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-3 rounded-xl bg-[#FFDF16] px-4 py-3 text-[#20251F]">
                        <i data-lucide="log-in" class="h-4 w-4"></i> Masuk ke Akun
                    </a>
                @endauth
            </nav>

            @auth
                <form method="POST" action="{{ route('logout') }}" class="border-t border-white/15 pt-4">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-full bg-white/10 py-2.5 text-xs font-bold text-white hover:bg-white/20 cursor-pointer">
                        <i data-lucide="log-out" class="h-4 w-4"></i> Keluar Sistem
                    </button>
                </form>
            @endauth
        </div>
    </div>

    <!-- Main Content -->
    @if($fullBleed)
        <main class="page-enter">
            <div class="mx-auto max-w-7xl px-5 pt-4 sm:px-8">
                <x-alert-banner />
            </div>
            @yield('content')
        </main>
    @else
        <main class="page-enter mx-auto max-w-7xl px-5 py-8 sm:px-8 sm:py-10">
            @hasSection('page-title')
                <div class="mb-8 flex flex-col justify-between gap-4 border-b border-[#20251F]/12 pb-6 sm:flex-row sm:items-end">
                    <div>
                        <p class="eyebrow">@yield('page-eyebrow', $facultyShort . ' · Academic Space System')</p>
                        <h1 class="mt-2 font-editorial text-3xl leading-tight text-[#153D32] sm:text-4xl">@yield('page-title')</h1>
                        @hasSection('page-subtitle')
                            <p class="mt-2 max-w-2xl text-sm text-[#20251F]/65">@yield('page-subtitle')</p>
                        @endif
                    </div>
                    @yield('page-actions')
                </div>
            @endif
            <x-alert-banner />
            @yield('content')
        </main>
    @endif

    <!-- Institutional Footer -->
    <footer id="institution" class="mt-16 bg-[#153D32] text-[#F6F4EC]">
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8">
            <div class="grid gap-10 md:grid-cols-12">
                <div class="md:col-span-6">
                    <div class="flex items-center gap-3">
                        <x-brand-mark size="md" :light="true" />
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#FFDF16]">{{ $facultyShort }}</p>
                            <p class="font-editorial text-xl text-white">{{ $facultyName }}</p>
                        </div>
                    </div>
                    <p class="mt-4 max-w-md text-xs leading-relaxed text-[#F6F4EC]/75">
                        Sistem terpadu reservasi ruang perkuliahan, ruang rapat senat, laboratorium biomedik, OSCE center, dan auditorium di lingkungan Fakultas Kedokteran Universitas Jenderal Soedirman.
                    </p>
                </div>

                <div class="md:col-span-3">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#FFDF16]">Navigasi</p>
                    <ul class="mt-3 space-y-2 text-xs text-[#F6F4EC]/80">
                        @auth
                            <li><a href="{{ route('rooms.catalog') }}" class="hover:text-white">Katalog Ruangan</a></li>
                            <li><a href="{{ route('calendar.index') }}" class="hover:text-white">Kalender Ketersediaan</a></li>
                            <li><a href="{{ route('bookings.index') }}" class="hover:text-white">Riwayat Booking</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-white">Masuk Sistem</a></li>
                        @endauth
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#FFDF16]">Lokasi Kampus</p>
                    <p class="mt-3 text-xs leading-relaxed text-[#F6F4EC]/80">
                        Jl. Dr. Gumbreg No. 1, Mersi<br>
                        Purwokerto Timur, Banyumas<br>
                        Jawa Tengah 53112
                    </p>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-start justify-between gap-3 border-t border-white/15 pt-6 text-[11px] text-[#F6F4EC]/60 sm:flex-row sm:items-center">
                <p>&copy; {{ date('Y') }} {{ $facultyName }}. Hak cipta dilindungi.</p>
                <p>Platform Reservasi Ruangan Berbasis Slot &amp; Persetujuan Dekanat</p>
            </div>
        </div>
    </footer>

    <!-- Deliberate Mobile Bottom Navigation Dock -->
    @auth
        <nav aria-label="Navigasi cepat seluler"
             class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-5 border-t border-[#20251F]/12 bg-white/95 px-1 py-1.5 backdrop-blur-md lg:hidden">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold {{ request()->routeIs('dashboard') ? 'text-[#153D32]' : 'text-[#20251F]/55' }}">
                <i data-lucide="compass" class="h-4.5 w-4.5"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ route('rooms.catalog') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold {{ request()->routeIs('rooms.*') ? 'text-[#153D32]' : 'text-[#20251F]/55' }}">
                <i data-lucide="door-open" class="h-4.5 w-4.5"></i>
                <span>Ruangan</span>
            </a>
            @can('create', \App\Models\Booking::class)
                <a href="{{ route('bookings.create') }}" class="-mt-5 flex flex-col items-center justify-center gap-0.5 text-[10px] font-bold text-[#153D32]">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#153D32] text-[#FFDF16] shadow-lg ring-4 ring-[#F6F4EC]">
                        <i data-lucide="plus" class="h-5 w-5"></i>
                    </span>
                    <span>Booking</span>
                </a>
            @else
                <a href="{{ route('bookings.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold text-[#20251F]/55">
                    <i data-lucide="history" class="h-4.5 w-4.5"></i>
                    <span>Riwayat</span>
                </a>
            @endcan
            <a href="{{ route('calendar.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold {{ request()->routeIs('calendar.*') ? 'text-[#153D32]' : 'text-[#20251F]/55' }}">
                <i data-lucide="calendar-days" class="h-4.5 w-4.5"></i>
                <span>Kalender</span>
            </a>
            <a href="{{ route('bookings.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold {{ request()->routeIs('bookings.index') || request()->routeIs('bookings.show') ? 'text-[#153D32]' : 'text-[#20251F]/55' }}">
                <i data-lucide="history" class="h-4.5 w-4.5"></i>
                <span>Riwayat</span>
            </a>
        </nav>
    @endauth

    @stack('scripts')
</body>
</html>
