@props(['isHome' => false])

@php
    $navItems = [
        ['label' => 'Home', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Armada', 'route' => 'fleet', 'active' => request()->routeIs('fleet') || request()->routeIs('vehicle.detail')],
        ['label' => 'Tentang Kami', 'route' => 'about', 'active' => request()->routeIs('about')],
        ['label' => 'Kontak', 'route' => 'contact', 'active' => request()->routeIs('contact')],
    ];
    $waUrl = \App\Support\VehicleCatalog::whatsappUrl('Halo RC 39, saya ingin mendapatkan informasi mengenai layanan rental mobil.');
@endphp

<header
    x-data="{ open: false, scrolled: false }"
    @scroll.window="scrolled = window.scrollY > 24"
    :class="scrolled ? 'top-2 sm:top-2.5' : 'top-3 sm:top-4'"
    class="fixed inset-x-0 z-40 px-3 sm:px-6 transition-all duration-300"
>
    <div
        :class="scrolled ? 'shadow-lg shadow-[#0B2A5B]/10 dark:shadow-black/40' : ''"
        class="mx-auto max-w-[1240px] glass-panel rounded-full px-3 sm:px-4 py-2 transition-all duration-300"
    >
        <div class="flex h-11 items-center justify-between gap-4">
            <!-- Brand Mark -->
            <a href="{{ route('home') }}" class="inline-flex h-10 items-center gap-2.5 group focus:outline-none pl-1">
                <img
                    src="{{ asset('images/logo-rc39.jpeg') }}"
                    alt="Logo Rental Car 39"
                    width="36"
                    height="36"
                    class="h-9 w-9 rounded-full object-cover shadow-sm ring-1 ring-black/5 transition-transform duration-300 group-hover:scale-105 dark:ring-white/15"
                >
                <span class="font-display text-base font-bold tracking-tight text-[#0F1D32] dark:text-[#F5F7FB] transition-colors">
                    Rental Car 39
                </span>
            </a>

            <!-- Desktop Pill Navigation -->
            <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-1">
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="inline-flex h-10 items-center rounded-full px-4 text-sm font-medium transition-all duration-200 {{ $item['active']
                            ? 'bg-[#0B2A5B] text-white shadow-xs dark:bg-white dark:text-[#0B2A5B] font-semibold'
                            : 'text-[#526071] hover:text-[#0F1D32] hover:bg-[#0B2A5B]/8 dark:text-[#A8B5C7] dark:hover:text-white dark:hover:bg-white/10' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <!-- Desktop Right Actions -->
            <div class="hidden md:flex items-center gap-2">
                <x-theme-switcher />
                <a
                    href="{{ $waUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex h-10 items-center gap-2 rounded-full bg-[#0B2A5B] px-5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-[#153D78] hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-[#0B2A5B]/40 dark:bg-white dark:text-[#0B2A5B] dark:hover:bg-[#DCE8F7]"
                >
                    <x-whatsapp-icon class="h-4 w-4 text-[#25D366]" />
                    <span>Hubungi Kami</span>
                </a>
            </div>

            <!-- Mobile Right Actions -->
            <div class="flex md:hidden items-center gap-2">
                <x-theme-switcher />
                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-menu"
                    aria-label="Buka menu navigasi"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#E3E9F0] bg-white/90 text-[#0F1D32] transition-colors hover:bg-[#EEF2F7] dark:border-white/15 dark:bg-white/10 dark:text-[#F5F7FB]"
                >
                    <span x-show="!open"><i data-lucide="menu" class="h-5 w-5"></i></span>
                    <span x-show="open" x-cloak><i data-lucide="x" class="h-5 w-5"></i></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Floating Navigation Card -->
    <div
        id="mobile-menu"
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
        x-cloak
        class="md:hidden mx-auto mt-2 max-w-[1240px] rounded-[24px] glass-panel p-4"
    >
        <nav aria-label="Navigasi Mobile" class="space-y-1">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @click="open = false"
                    @if ($item['active']) aria-current="page" @endif
                    class="block rounded-full px-4 py-3 text-sm font-medium transition-colors {{ $item['active']
                        ? 'bg-[#0B2A5B] text-white dark:bg-white dark:text-[#0B2A5B]'
                        : 'text-[#526071] hover:bg-[#0B2A5B]/5 hover:text-[#0F1D32] dark:text-[#A8B5C7] dark:hover:bg-white/10 dark:hover:text-white' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
            <div class="pt-3">
                <a
                    href="{{ $waUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex w-full items-center justify-center gap-2 rounded-full bg-[#0B2A5B] px-5 py-3 text-sm font-semibold text-white dark:bg-[#416BA8]"
                >
                    <x-whatsapp-icon class="h-4 w-4 text-[#25D366]" />
                    <span>Hubungi via WhatsApp</span>
                </a>
            </div>
        </nav>
    </div>
</header>
