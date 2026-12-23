@php
    $brand = \App\Support\SiteContent::get('brand', config('rc39.brand'));
    $categories = \App\Support\VehicleCatalog::categories();
    $waUrl = \App\Support\VehicleCatalog::whatsappUrl('Halo RC 39, saya ingin mengetahui informasi layanan dan ketersediaan kendaraan.');
@endphp

<section class="relative min-h-[100dvh] flex items-end overflow-hidden bg-[#F6F8FC] dark:bg-[#080E1A] transition-colors duration-300">
    <!-- Full-Bleed Automotive Photography -->
    <img
        src="{{ asset($brand['hero_image']) }}"
        alt="Armada Rental Car 39"
        width="1400"
        height="934"
        class="hero-zoom absolute inset-0 h-full w-full object-cover object-center"
    >

    <!-- Theme-Aware Directional Scrims (Light Mode vs Dark Mode) -->
    <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-r from-[#F6F8FC] from-20% via-[#F6F8FC]/90 via-48% to-transparent dark:from-[#080E1A]/95 dark:from-15% dark:via-[#0B2A5B]/50 dark:via-48% dark:to-transparent transition-colors duration-300"></div>
    <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-[#F6F8FC] via-transparent to-transparent dark:from-[#080E1A] dark:via-[#080E1A]/20 dark:to-[#080E1A]/45 transition-colors duration-300"></div>

    <!-- Foreground Content -->
    <div class="relative z-10 mx-auto w-full max-w-[1280px] px-4 pt-32 pb-14 sm:px-6 sm:pb-16 lg:px-8 lg:pb-24">
        <div class="max-w-2xl space-y-6">
            <h1 class="font-display text-4xl font-extrabold tracking-tight text-[#0F1D32] sm:text-6xl lg:text-[72px] lg:leading-[1.02] dark:text-white">
                Your Journey,<br>
                <span class="bg-gradient-to-r from-[#0B2A5B] via-[#153D78] to-[#2B579A] bg-clip-text text-transparent dark:from-white dark:via-[#DCE8F7] dark:to-[#A9C5EB]">
                    Our Priority.
                </span>
            </h1>

            <p class="max-w-xl text-base font-medium leading-relaxed text-[#1E293B] sm:text-lg dark:text-[#DCE8F7]/90">
                {{ $brand['hero_description'] }}
            </p>

            <!-- Action CTAs -->
            <div class="flex flex-wrap items-center gap-3.5 pt-1">
                <a
                    href="{{ route('fleet') }}"
                    class="group inline-flex items-center gap-2.5 rounded-full bg-[#0B2A5B] px-7 py-3.5 text-sm font-bold text-white shadow-xl shadow-[#0B2A5B]/20 transition-all duration-300 hover:bg-[#153D78] hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-[#0B2A5B]/50 dark:bg-white dark:text-[#0B2A5B] dark:shadow-black/25 dark:hover:bg-[#DCE8F7]"
                >
                    <span>Jelajahi Armada</span>
                </a>
                <a
                    href="{{ $waUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2.5 rounded-full glass-panel px-7 py-3.5 text-sm font-semibold text-[#0F1D32] transition-all duration-300 hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-[#0B2A5B]/30 dark:text-white"
                >
                    <x-whatsapp-icon class="h-4 w-4 text-[#25D366]" />
                    <span>Hubungi Kami</span>
                </a>
            </div>

            <!-- Quick Category Pills -->
            <div class="flex flex-wrap items-center gap-2 pt-2">
                @foreach ($categories as $cat)
                    <a
                        href="{{ route('fleet', ['category' => $cat]) }}"
                        class="rounded-full border border-[#0B2A5B]/20 bg-white/95 px-3.5 py-1.5 text-xs font-semibold text-[#0F1D32] shadow-xs backdrop-blur-md transition-all duration-200 hover:bg-[#0B2A5B] hover:text-white dark:border-white/15 dark:bg-white/10 dark:text-white/90 dark:hover:bg-white dark:hover:text-[#0B2A5B]"
                    >
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
