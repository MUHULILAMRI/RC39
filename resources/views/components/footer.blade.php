@php
    $brand = \App\Support\SiteContent::get('brand', config('rc39.brand'));
    $contact = \App\Support\SiteContent::get('contact', config('rc39.contact'));
    $waUrl = \App\Support\VehicleCatalog::whatsappUrl('Halo RC 39, saya ingin mengetahui informasi layanan rental mobil.');
@endphp

<footer class="border-t border-[#E3E9F0] bg-white dark:border-[#293B52] dark:bg-[#121E30]">
    <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
            <!-- Brand -->
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <img
                        src="{{ asset('images/logo-rc39.jpeg') }}"
                        alt="Logo {{ $brand['name'] }}"
                        width="40"
                        height="40"
                        class="h-10 w-10 rounded-[10px] object-cover shadow-sm ring-1 ring-black/5 dark:ring-white/15"
                    >
                    <span class="text-lg font-bold text-[#14243A] dark:text-[#F5F7FB]">{{ $brand['name'] }}</span>
                </a>
                <p class="text-sm leading-relaxed text-[#5D6B7C] dark:text-[#AAB7C8]">
                    {{ $brand['description'] }}
                </p>
                <p class="text-xs font-semibold tracking-wide text-[#0B2A5B] dark:text-[#A9C5EB]">
                    {{ $brand['tagline'] }}
                </p>
            </div>

            <!-- Navigasi -->
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-[#14243A] dark:text-[#F5F7FB]">
                    Navigasi
                </h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="text-[#5D6B7C] hover:text-[#0B2A5B] dark:text-[#AAB7C8] dark:hover:text-[#F5F7FB] transition-colors">Home</a></li>
                    <li><a href="{{ route('fleet') }}" class="text-[#5D6B7C] hover:text-[#0B2A5B] dark:text-[#AAB7C8] dark:hover:text-[#F5F7FB] transition-colors">Daftar Armada</a></li>
                    <li><a href="{{ route('about') }}" class="text-[#5D6B7C] hover:text-[#0B2A5B] dark:text-[#AAB7C8] dark:hover:text-[#F5F7FB] transition-colors">Tentang Kami</a></li>
                    <li><a href="{{ route('contact') }}" class="text-[#5D6B7C] hover:text-[#0B2A5B] dark:text-[#AAB7C8] dark:hover:text-[#F5F7FB] transition-colors">Hubungi Kami</a></li>
                </ul>
            </div>

            <!-- Layanan -->
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-[#14243A] dark:text-[#F5F7FB]">
                    Layanan Kami
                </h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('fleet', ['service' => 'lepas-kunci']) }}" class="text-[#5D6B7C] hover:text-[#0B2A5B] dark:text-[#AAB7C8] dark:hover:text-[#F5F7FB] transition-colors">Rental Lepas Kunci</a></li>
                    <li><a href="{{ route('fleet', ['service' => 'dengan-sopir']) }}" class="text-[#5D6B7C] hover:text-[#0B2A5B] dark:text-[#AAB7C8] dark:hover:text-[#F5F7FB] transition-colors">Rental dengan Sopir</a></li>
                    <li><a href="{{ route('fleet', ['category' => 'Family Car']) }}" class="text-[#5D6B7C] hover:text-[#0B2A5B] dark:text-[#AAB7C8] dark:hover:text-[#F5F7FB] transition-colors">Perjalanan Keluarga & Wisata</a></li>
                    <li><a href="{{ route('fleet', ['category' => 'Premium']) }}" class="text-[#5D6B7C] hover:text-[#0B2A5B] dark:text-[#AAB7C8] dark:hover:text-[#F5F7FB] transition-colors">Armada Bisnis & VIP</a></li>
                </ul>
            </div>

            <!-- Kontak -->
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-[#14243A] dark:text-[#F5F7FB]">
                    Kontak
                </h3>
                <ul class="mt-4 space-y-3 text-sm text-[#5D6B7C] dark:text-[#AAB7C8]">
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="map-pin" class="h-4 w-4 mt-0.5 shrink-0 text-[#0B2A5B] dark:text-[#A9C5EB]"></i>
                        <span>{{ $contact['address'] }}</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i data-lucide="phone" class="h-4 w-4 shrink-0 text-[#0B2A5B] dark:text-[#A9C5EB]"></i>
                        <a href="tel:{{ preg_replace('/\s+/', '', $contact['phone']) }}" class="hover:text-[#0B2A5B] dark:hover:text-[#F5F7FB]">{{ $contact['phone'] }}</a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i data-lucide="mail" class="h-4 w-4 shrink-0 text-[#0B2A5B] dark:text-[#A9C5EB]"></i>
                        <a href="mailto:{{ $contact['email'] }}" class="hover:text-[#0B2A5B] dark:hover:text-[#F5F7FB]">{{ $contact['email'] }}</a>
                    </li>
                    <li class="pt-1">
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm font-semibold text-[#16A36A] hover:underline">
                            <x-whatsapp-icon class="h-4 w-4" />
                            <span>Chat via WhatsApp</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-12 border-t border-[#E3E9F0] pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#5D6B7C] dark:border-[#293B52] dark:text-[#AAB7C8]">
            <p>&copy; {{ date('Y') }} {{ $contact['company_name'] }}. All rights reserved.</p>
            <p>Company Profile &amp; Vehicle Catalog</p>
        </div>
    </div>
</footer>
