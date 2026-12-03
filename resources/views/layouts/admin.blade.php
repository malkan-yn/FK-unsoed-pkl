@inject('settingService', 'App\Services\SettingService')
@php
    $user = auth()->user();
    $unreadCount = $user ? $user->unreadNotifications()->count() : 0;
    $pendingCount = \App\Models\Booking::where('status', \App\Models\Booking::STATUS_PENDING)->count();
    $facultyShort = $settingService->facultyShortName();
    $facultyName = $settingService->facultyName();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Workspace') — SIMRU {{ $facultyShort }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-serif-display:400,400i|manrope:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#153D32] text-[#20251F] antialiased pb-20 lg:pb-0" x-data="{ drawerOpen: false }">
    <div class="flex min-h-screen flex-col lg:flex-row lg:p-3 lg:gap-3">
        <!-- Mobile Slide-over Drawer -->
        <div x-show="drawerOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
            <div @click="drawerOpen = false" class="fixed inset-0 bg-[#0E2B23]/70 backdrop-blur-xs"></div>
            <aside class="fixed inset-y-0 left-0 flex w-72 flex-col bg-[#153D32] p-5 text-[#F6F4EC] shadow-2xl">
                <div class="flex items-center justify-between border-b border-white/15 pb-4">
                    <div class="flex items-center gap-3">
                        <x-brand-mark size="sm" :light="true" />
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.16em]">{{ $facultyShort }}</p>
                            <p class="text-[11px] text-[#F6F4EC]/70">Admin Workspace</p>
                        </div>
                    </div>
                    <button type="button" @click="drawerOpen = false" class="rounded-full p-1.5 text-white/80 hover:bg-white/10">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>

                <nav class="mt-5 flex-1 space-y-1.5 overflow-y-auto">
                    <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="layout-grid">Dashboard Workspace</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.bookings.index')" :active="request()->routeIs('admin.bookings.*')" icon="clipboard-check" :badge="$pendingCount > 0 ? $pendingCount : null">Manajemen Pengajuan</x-sidebar-link>
                    <x-sidebar-link :href="route('calendar.index')" :active="request()->routeIs('calendar.*')" icon="calendar-days">Kalender Terpadu</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.buildings.index')" :active="request()->routeIs('admin.buildings.*')" icon="building-2">Gedung</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.rooms.index')" :active="request()->routeIs('admin.rooms.*')" icon="door-open">Ruangan</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.facilities.index')" :active="request()->routeIs('admin.facilities.*')" icon="wrench">Master Fasilitas</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.time-slots.index')" :active="request()->routeIs('admin.time-slots.*')" icon="clock">Slot Waktu</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.unavailabilities.index')" :active="request()->routeIs('admin.unavailabilities.*')" icon="shield-alert">Maintenance &amp; Blokir</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" icon="users">Pengguna</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')" icon="file-bar-chart">Laporan PDF/Excel</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')" icon="sliders-horizontal">Konfigurasi</x-sidebar-link>
                    <div class="pt-3 mt-3 border-t border-white/15">
                        <x-sidebar-link :href="route('rooms.catalog')" :active="request()->routeIs('rooms.*')" icon="compass">Katalog Publik</x-sidebar-link>
                        <x-sidebar-link :href="route('bookings.create')" :active="request()->routeIs('bookings.create')" icon="calendar-plus">Ajukan Booking</x-sidebar-link>
                    </div>
                </nav>
            </aside>
        </div>

        <!-- Desktop Compact Forest Navigation Rail -->
        <aside class="hidden lg:flex lg:w-64 lg:shrink-0 lg:flex-col lg:justify-between lg:px-2 lg:py-3 text-[#F6F4EC]">
            <div class="space-y-6">
                <!-- Brand -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-2.5">
                    <x-brand-mark size="sm" :light="true" />
                    <div class="min-w-0">
                        <p class="truncate text-xs font-extrabold uppercase tracking-[0.18em] text-white">{{ $facultyShort }}</p>
                        <p class="truncate text-[11px] text-[#F6F4EC]/65">Dekanat Ruang</p>
                    </div>
                </a>

                <!-- Primary Admin Navigation -->
                <div class="space-y-5">
                    <div>
                        <p class="px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-[#F6F4EC]/45">Operasional</p>
                        <div class="mt-2 space-y-1">
                            <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="layout-grid">Workspace</x-sidebar-link>
                            <x-sidebar-link :href="route('admin.bookings.index')" :active="request()->routeIs('admin.bookings.*')" icon="clipboard-check" :badge="$pendingCount > 0 ? $pendingCount : null">Pengajuan</x-sidebar-link>
                            <x-sidebar-link :href="route('calendar.index')" :active="request()->routeIs('calendar.*')" icon="calendar-days">Kalender</x-sidebar-link>
                            <x-sidebar-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')" icon="file-bar-chart">Laporan</x-sidebar-link>
                        </div>
                    </div>

                    <div>
                        <p class="px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-[#F6F4EC]/45">Master &amp; Jadwal</p>
                        <div class="mt-2 space-y-1">
                            <x-sidebar-link :href="route('admin.buildings.index')" :active="request()->routeIs('admin.buildings.*')" icon="building-2">Gedung</x-sidebar-link>
                            <x-sidebar-link :href="route('admin.rooms.index')" :active="request()->routeIs('admin.rooms.*')" icon="door-open">Ruangan</x-sidebar-link>
                            <x-sidebar-link :href="route('admin.facilities.index')" :active="request()->routeIs('admin.facilities.*')" icon="wrench">Fasilitas</x-sidebar-link>
                            <x-sidebar-link :href="route('admin.time-slots.index')" :active="request()->routeIs('admin.time-slots.*')" icon="clock">Slot Waktu</x-sidebar-link>
                            <x-sidebar-link :href="route('admin.unavailabilities.index')" :active="request()->routeIs('admin.unavailabilities.*')" icon="shield-alert">Maintenance</x-sidebar-link>
                        </div>
                    </div>

                    <div>
                        <p class="px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-[#F6F4EC]/45">Sistem</p>
                        <div class="mt-2 space-y-1">
                            <x-sidebar-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" icon="users">Pengguna</x-sidebar-link>
                            <x-sidebar-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')" icon="sliders-horizontal">Konfigurasi</x-sidebar-link>
                            <x-sidebar-link :href="route('rooms.catalog')" :active="request()->routeIs('rooms.*')" icon="compass">Katalog Ruang</x-sidebar-link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin Profile Strip -->
            <div class="mt-6 rounded-2xl border border-white/12 bg-white/8 p-3.5">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#FFDF16] text-xs font-extrabold text-[#20251F]">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-bold text-white">{{ $user->name }}</p>
                        <p class="truncate text-[10px] text-[#F6F4EC]/70">{{ $user->roleLabel() }}</p>
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-2">
                    <a href="{{ route('profile.edit') }}" class="flex-1 rounded-full bg-white/10 py-1.5 text-center text-[11px] font-semibold text-white hover:bg-white/20">Profil</a>
                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full rounded-full bg-white/10 py-1.5 text-[11px] font-semibold text-[#FFDF16] hover:bg-white/20 cursor-pointer">Keluar</button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Floating White Workspace Canvas -->
        <div class="flex min-w-0 flex-1 flex-col bg-[#F6F4EC] lg:rounded-3xl lg:bg-white lg:shadow-2xl overflow-hidden">
            <!-- Workspace Topbar -->
            <header class="sticky top-0 z-30 flex h-18 items-center justify-between gap-4 border-b border-[#20251F]/10 bg-white/95 px-5 backdrop-blur-xs sm:px-8">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="drawerOpen = true" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#20251F]/15 text-[#153D32] lg:hidden cursor-pointer">
                        <i data-lucide="menu" class="h-4.5 w-4.5"></i>
                    </button>
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#285B47]">@yield('page-eyebrow', $facultyShort . ' · Admin Workspace')</p>
                        <h1 class="truncate font-editorial text-xl text-[#153D32] sm:text-2xl">@yield('page-title', 'Workspace')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <a href="{{ route('bookings.create') }}" class="hidden sm:inline-flex btn-secondary px-4 py-2 text-xs">
                        <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                        <span>Booking Baru</span>
                    </a>

                    <a href="{{ route('notifications.index') }}"
                       class="relative inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#20251F]/15 bg-[#F6F4EC]/70 text-[#20251F] transition hover:border-[#153D32]"
                       title="Notifikasi">
                        <i data-lucide="bell" class="h-4 w-4"></i>
                        @if($unreadCount > 0)
                            <span class="absolute -top-0.5 -right-0.5 flex h-4.5 min-w-4.5 items-center justify-center rounded-full bg-[#FFDF16] px-1 text-[10px] font-extrabold text-[#20251F] ring-2 ring-white">
                                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                            </span>
                        @endif
                    </a>
                </div>
            </header>

            <!-- Main Workspace Content -->
            <main class="page-enter flex-1 bg-[#F6F4EC]/45 px-5 py-6 sm:px-8 sm:py-8">
                <div class="mx-auto max-w-7xl">
                    @hasSection('page-subtitle')
                        <p class="mb-6 text-sm text-[#20251F]/65">@yield('page-subtitle')</p>
                    @endif
                    <x-alert-banner />
                    @yield('content')
                </div>
            </main>

            <footer class="border-t border-[#20251F]/10 bg-white px-6 py-3.5 text-center text-[11px] text-[#20251F]/55">
                &copy; {{ date('Y') }} {{ $facultyName }} &bull; Ruang Akademik &amp; Layanan Administrasi
            </footer>
        </div>
    </div>

    <!-- Mobile Admin Quick Bottom Bar -->
    <nav aria-label="Navigasi admin seluler"
         class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-5 border-t border-[#20251F]/12 bg-white/95 px-1 py-1.5 backdrop-blur-md lg:hidden">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold {{ request()->routeIs('dashboard') ? 'text-[#153D32]' : 'text-[#20251F]/55' }}">
            <i data-lucide="layout-grid" class="h-4.5 w-4.5"></i>
            <span>Workspace</span>
        </a>
        <a href="{{ route('admin.bookings.index') }}" class="relative flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold {{ request()->routeIs('admin.bookings.*') ? 'text-[#153D32]' : 'text-[#20251F]/55' }}">
            <i data-lucide="clipboard-check" class="h-4.5 w-4.5"></i>
            <span>Pengajuan</span>
            @if($pendingCount > 0)
                <span class="absolute top-0.5 right-3 h-2 w-2 rounded-full bg-[#FFDF16] ring-1 ring-[#153D32]"></span>
            @endif
        </a>
        <a href="{{ route('calendar.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold {{ request()->routeIs('calendar.*') ? 'text-[#153D32]' : 'text-[#20251F]/55' }}">
            <i data-lucide="calendar-days" class="h-4.5 w-4.5"></i>
            <span>Kalender</span>
        </a>
        <a href="{{ route('admin.rooms.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold {{ request()->routeIs('admin.rooms.*') ? 'text-[#153D32]' : 'text-[#20251F]/55' }}">
            <i data-lucide="door-open" class="h-4.5 w-4.5"></i>
            <span>Ruangan</span>
        </a>
        <a href="{{ route('admin.reports.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold {{ request()->routeIs('admin.reports.*') ? 'text-[#153D32]' : 'text-[#20251F]/55' }}">
            <i data-lucide="file-bar-chart" class="h-4.5 w-4.5"></i>
            <span>Laporan</span>
        </a>
    </nav>

    @stack('scripts')
</body>
</html>
