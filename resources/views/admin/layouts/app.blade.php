@php
    $app = \App\Support\SiteContent::appearance();
    $pageSections = [
        'home' => ['label' => 'Brand & Hero', 'icon' => 'home'],
        'services' => ['label' => 'Layanan', 'icon' => 'layers'],
        'why-us' => ['label' => 'Keunggulan', 'icon' => 'award'],
        'gallery' => ['label' => 'Galeri Foto', 'icon' => 'image'],
        'testimonials' => ['label' => 'Testimoni', 'icon' => 'message-square-quote'],
        'faq' => ['label' => 'FAQ', 'icon' => 'help-circle'],
        'about' => ['label' => 'Tentang Kami', 'icon' => 'building-2'],
        'contact' => ['label' => 'Kontak & Maps', 'icon' => 'map-pin'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CMS Admin — Rental Car 39')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ \App\Support\SiteContent::googleFontsUrl() }}" rel="stylesheet">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('rc39-theme');
                if (saved === 'dark') document.documentElement.classList.add('dark');
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F3F6FB] text-[#526071] dark:bg-[#070C17] dark:text-[#A8B5C7] antialiased">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
        <!-- Mobile Backdrop -->
        <div
            x-show="sidebarOpen"
            x-transition.opacity
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-black/50 backdrop-blur-xs lg:hidden"
        ></div>

        <!-- Dark-Navy Modern Sidebar -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-40 w-72 shrink-0 bg-gradient-to-b from-[#0B1220] via-[#0B1A33] to-[#080E1A] text-white px-4 py-6 transition-transform duration-200 lg:static flex flex-col border-r border-white/10"
        >
            <!-- Brand Header -->
            <div class="flex items-center justify-between px-2 pb-6 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                    <img
                        src="{{ asset('images/logo-rc39.jpeg') }}"
                        alt="Logo RC 39"
                        width="40"
                        height="40"
                        class="h-10 w-10 rounded-2xl object-cover shadow-lg ring-1 ring-white/20 transition-transform group-hover:scale-105"
                    >
                    <div>
                        <p class="font-display text-base font-bold text-white tracking-tight">RC 39 CMS</p>
                        <p class="text-[11px] text-[#A9C5EB]/80">Control Center</p>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-xl bg-white/10 text-white hover:bg-white/20">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="mt-6 flex-1 space-y-6 overflow-y-auto pr-1 text-sm">
                <div class="space-y-1">
                    <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#A9C5EB]/60">
                        Utama
                    </p>
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 font-medium transition-all {{ request()->routeIs('admin.dashboard')
                            ? 'bg-white text-[#0B2A5B] shadow-md font-semibold'
                            : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                    >
                        <i data-lucide="layout-dashboard" class="h-4 w-4 shrink-0"></i>
                        <span>Dashboard</span>
                    </a>
                    <a
                        href="{{ route('admin.appearance.edit') }}"
                        class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 font-medium transition-all {{ request()->routeIs('admin.appearance.*')
                            ? 'bg-white text-[#0B2A5B] shadow-md font-semibold'
                            : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                    >
                        <i data-lucide="palette" class="h-4 w-4 shrink-0"></i>
                        <span>Warna Tema &amp; Font</span>
                    </a>
                    <a
                        href="{{ route('admin.vehicles.index') }}"
                        class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 font-medium transition-all {{ request()->routeIs('admin.vehicles.*')
                            ? 'bg-white text-[#0B2A5B] shadow-md font-semibold'
                            : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                    >
                        <i data-lucide="car" class="h-4 w-4 shrink-0"></i>
                        <span>Kelola Armada</span>
                    </a>
                </div>

                <div>
                    <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#A9C5EB]/60">
                        Konten Halaman
                    </p>
                    <div class="mt-1 space-y-1">
                        @foreach ($pageSections as $slug => $meta)
                            @php $isActive = request()->routeIs('admin.pages.edit') && request()->route('section') === $slug; @endphp
                            <a
                                href="{{ route('admin.pages.edit', $slug) }}"
                                class="flex items-center gap-3 rounded-2xl px-3.5 py-2 text-sm font-medium transition-all {{ $isActive
                                    ? 'bg-white text-[#0B2A5B] shadow-md font-semibold'
                                    : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                            >
                                <i data-lucide="{{ $meta['icon'] }}" class="h-4 w-4 shrink-0"></i>
                                <span>{{ $meta['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </nav>

            <!-- Bottom Actions -->
            <div class="pt-4 border-t border-white/10 space-y-2">
                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    class="flex items-center justify-between rounded-2xl bg-white/10 px-3.5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-white/20"
                >
                    <span class="inline-flex items-center gap-2">
                        <i data-lucide="eye" class="h-4 w-4 text-[#A9C5EB]"></i>
                        Lihat Website
                    </span>
                    <i data-lucide="external-link" class="h-3.5 w-3.5 text-white/60"></i>
                </a>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="flex w-full items-center gap-2.5 rounded-2xl px-3.5 py-2.5 text-left text-xs font-semibold text-red-300 transition-colors hover:bg-red-500/15 hover:text-red-200"
                    >
                        <i data-lucide="log-out" class="h-4 w-4 shrink-0"></i>
                        <span class="truncate">Keluar ({{ auth()->user()->email }})</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-[#E3E9F0]/80 bg-white/80 px-4 sm:px-8 backdrop-blur-xl dark:border-[#293B52]/80 dark:bg-[#0E1726]/85">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl border border-[#E3E9F0] bg-white dark:border-[#293B52] dark:bg-[#121E30]">
                        <i data-lucide="menu" class="h-5 w-5"></i>
                    </button>
                    <h1 class="font-display text-lg font-bold text-[#0F1D32] dark:text-white">
                        @yield('heading', 'Dashboard')
                    </h1>
                </div>

                <div class="flex items-center gap-2.5">
                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        class="hidden sm:inline-flex items-center gap-1.5 rounded-full border border-[#E3E9F0] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#0F1D32] hover:bg-[#EEF2F7] dark:border-[#293B52] dark:bg-[#121E30] dark:text-white dark:hover:bg-[#1A2A40]"
                    >
                        <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        <span>Preview Site</span>
                    </a>
                    <x-theme-switcher />
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-8 max-w-6xl w-full mx-auto space-y-6">
                @if (session('success'))
                    <div class="flex items-center gap-2.5 rounded-2xl border border-[#16A36A]/30 bg-[#16A36A]/10 px-4 py-3 text-sm font-medium text-[#16A36A]">
                        <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-2xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-800 dark:bg-red-950/40 dark:text-red-300">
                        <p class="font-semibold">Mohon periksa kembali input Anda:</p>
                        <ul class="mt-1 list-disc pl-5 text-xs space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
