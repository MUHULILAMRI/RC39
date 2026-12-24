@extends('layouts.app')

@section('title', $vehicle['name'] . ' | Rental Car 39 (RC 39)')
@section('description', $vehicle['short_description'] ?? $vehicle['description'])
@section('og_image', asset($vehicle['image']))

@php
    $galleryImages = $vehicle['gallery'] ?? [$vehicle['image']];
    $waMessage = 'Halo RC 39, saya ingin mengetahui informasi lebih lanjut mengenai kendaraan ' . $vehicle['name'] . ' dan pilihan layanan rental yang tersedia.';
    $waUrl = \App\Support\VehicleCatalog::whatsappUrl($waMessage);

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Armada', 'item' => route('fleet')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $vehicle['name'], 'item' => route('vehicle.detail', $vehicle['slug'])],
        ],
    ];
@endphp

@push('structured-data')
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <section
        x-data="{
            images: @js(array_values($galleryImages)),
            active: 0,
            lightbox: false,
            touchStartX: 0,
            imgSrc(idx) {
                const src = this.images[idx] || '';
                return src.startsWith('http') ? src : '/' + src;
            },
            prev() { this.active = (this.active - 1 + this.images.length) % this.images.length; },
            next() { this.active = (this.active + 1) % this.images.length; },
            onTouchStart(e) { this.touchStartX = e.changedTouches[0].clientX; },
            onTouchEnd(e) {
                if (this.images.length <= 1) return;
                const diff = e.changedTouches[0].clientX - this.touchStartX;
                if (Math.abs(diff) > 40) {
                    diff < 0 ? this.next() : this.prev();
                }
            }
        }"
        x-effect="document.body.classList.toggle('overflow-hidden', lightbox)"
        @keydown.escape.window="lightbox = false"
        @keydown.arrow-left.window="if (lightbox) prev()"
        @keydown.arrow-right.window="if (lightbox) next()"
        class="py-10 sm:py-14 lg:py-16 bg-[#F7F9FC] dark:bg-[#0B1220]"
    >
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-2 text-xs font-medium text-[#5D6B7C] dark:text-[#AAB7C8]">
                <a href="{{ route('home') }}" class="hover:text-[#0B2A5B] dark:hover:text-[#F5F7FB]">Home</a>
                <span>/</span>
                <a href="{{ route('fleet') }}" class="hover:text-[#0B2A5B] dark:hover:text-[#F5F7FB]">Armada</a>
                <span>/</span>
                <span class="text-[#14243A] dark:text-[#F5F7FB] font-semibold">{{ $vehicle['name'] }}</span>
            </nav>

            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                <!-- Left: Gallery -->
                <div class="lg:col-span-7 space-y-4">
                    <div
                        @touchstart.passive="onTouchStart($event)"
                        @touchend.passive="onTouchEnd($event)"
                        class="group relative overflow-hidden rounded-[24px] border border-[#E3E9F0] bg-white shadow-sm dark:border-[#293B52] dark:bg-[#121E30]"
                    >
                        <button
                            type="button"
                            @click="lightbox = true"
                            aria-label="Perbesar foto kendaraan"
                            class="block w-full aspect-[16/10] overflow-hidden focus:outline-none cursor-zoom-in"
                        >
                            <img
                                :src="imgSrc(active)"
                                alt="{{ $vehicle['name'] }}"
                                width="800"
                                height="500"
                                class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.02]"
                            >
                        </button>

                        @if (count($galleryImages) > 1)
                            <div class="glass-dark absolute bottom-3 left-3 inline-flex items-center rounded-full px-3 py-1 text-xs font-medium tabular-nums text-white">
                                <span x-text="(active + 1) + ' / ' + images.length"></span>
                            </div>
                        @endif

                        @if (count($galleryImages) > 1)
                            <button
                                type="button"
                                @click="prev()"
                                aria-label="Foto sebelumnya"
                                class="glass-panel absolute left-3 top-1/2 -translate-y-1/2 flex h-10 w-10 items-center justify-center rounded-full text-[#14243A] transition-transform hover:scale-105 dark:text-[#F5F7FB]"
                            >
                                <i data-lucide="chevron-left" class="h-5 w-5"></i>
                            </button>
                            <button
                                type="button"
                                @click="next()"
                                aria-label="Foto berikutnya"
                                class="glass-panel absolute right-3 top-1/2 -translate-y-1/2 flex h-10 w-10 items-center justify-center rounded-full text-[#14243A] transition-transform hover:scale-105 dark:text-[#F5F7FB]"
                            >
                                <i data-lucide="chevron-right" class="h-5 w-5"></i>
                            </button>
                        @endif

                        <button
                            type="button"
                            @click="lightbox = true"
                            class="glass-panel absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold text-[#14243A] dark:text-[#F5F7FB]"
                        >
                            <i data-lucide="zoom-in" class="h-3.5 w-3.5"></i>
                            <span>Perbesar</span>
                        </button>
                    </div>

                    <!-- Thumbnails -->
                    @if (count($galleryImages) > 1)
                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                            @foreach ($galleryImages as $idx => $img)
                                <button
                                    type="button"
                                    @click="active = {{ $idx }}"
                                    :class="active === {{ $idx }}
                                        ? 'ring-2 ring-[#0B2A5B] dark:ring-[#A9C5EB]'
                                        : 'opacity-75 hover:opacity-100'"
                                    class="overflow-hidden rounded-[12px] border border-[#E3E9F0] bg-white aspect-[16/10] transition-all dark:border-[#293B52] dark:bg-[#121E30]"
                                >
                                    <img src="{{ asset($img) }}" alt="{{ $vehicle['name'] }} foto {{ $idx + 1 }}" class="h-full w-full object-cover" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Right: Information & Rental Options -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="rounded-[24px] border border-[#E3E9F0] bg-white p-6 sm:p-8 shadow-sm dark:border-[#293B52] dark:bg-[#121E30]">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-[#DCE8F7] px-3 py-1 text-xs font-semibold text-[#0B2A5B] dark:bg-[#1A2A40] dark:text-[#A9C5EB]">
                                {{ $vehicle['category'] }}
                            </span>
                            <span class="inline-flex items-center rounded-full border border-[#E3E9F0] px-3 py-1 text-xs font-medium text-[#5D6B7C] dark:border-[#293B52] dark:text-[#AAB7C8]">
                                {{ $vehicle['brand'] }} {{ $vehicle['year'] }}
                            </span>
                        </div>

                        <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-[#14243A] sm:text-3xl dark:text-[#F5F7FB]">
                            {{ $vehicle['name'] }}
                        </h1>
                        @if (!empty($vehicle['type']))
                            <p class="mt-1 text-sm font-medium text-[#5D6B7C] dark:text-[#AAB7C8]">
                                Varian {{ $vehicle['type'] }}
                            </p>
                        @endif

                        <p class="mt-4 text-sm leading-relaxed text-[#5D6B7C] dark:text-[#AAB7C8]">
                            {{ $vehicle['description'] }}
                        </p>

                        <!-- Rental Options -->
                        <div class="mt-6 space-y-3 border-t border-[#E3E9F0] pt-6 dark:border-[#293B52]">
                            <h2 class="text-xs font-semibold uppercase tracking-wider text-[#5D6B7C] dark:text-[#AAB7C8]">
                                Pilihan Layanan Tersedia
                            </h2>

                            @if (in_array('lepas-kunci', $vehicle['services'] ?? [], true))
                                <div class="flex items-center justify-between rounded-[14px] border border-[#E3E9F0] bg-[#F7F9FC] px-4 py-3.5 dark:border-[#293B52] dark:bg-[#0B1220]">
                                    <div>
                                        <p class="text-sm font-semibold text-[#14243A] dark:text-[#F5F7FB]">Lepas Kunci</p>
                                        <p class="text-xs text-[#5D6B7C] dark:text-[#AAB7C8]">Sewa unit tanpa sopir</p>
                                    </div>
                                    <span class="inline-flex items-center rounded-full bg-[#16A36A]/10 px-3 py-1 text-xs font-semibold text-[#16A36A]">
                                        Tersedia
                                    </span>
                                </div>
                            @endif

                            @if (in_array('dengan-sopir', $vehicle['services'] ?? [], true))
                                <div class="flex items-center justify-between rounded-[14px] border border-[#E3E9F0] bg-[#F7F9FC] px-4 py-3.5 dark:border-[#293B52] dark:bg-[#0B1220]">
                                    <div>
                                        <p class="text-sm font-semibold text-[#14243A] dark:text-[#F5F7FB]">Dengan Sopir</p>
                                        <p class="text-xs text-[#5D6B7C] dark:text-[#AAB7C8]">Termasuk jasa pengemudi</p>
                                    </div>
                                    <span class="inline-flex items-center rounded-full bg-[#16A36A]/10 px-3 py-1 text-xs font-semibold text-[#16A36A]">
                                        Tersedia
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- WhatsApp CTA -->
                        <div class="mt-6">
                            <a
                                href="{{ $waUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex w-full items-center justify-center gap-2.5 rounded-[12px] bg-[#16A36A] px-6 py-3.5 text-sm font-bold text-white shadow-md shadow-[#16A36A]/20 transition-all duration-200 hover:bg-[#138A59] hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-[#16A36A]/40"
                            >
                                <x-whatsapp-icon class="h-5 w-5" />
                                <span>Informasi Kendaraan via WhatsApp</span>
                            </a>
                        </div>
                    </div>

                    <!-- Specifications -->
                    <div class="rounded-[24px] border border-[#E3E9F0] bg-white p-6 sm:p-8 shadow-sm dark:border-[#293B52] dark:bg-[#121E30]">
                        <h2 class="text-base font-bold text-[#14243A] dark:text-[#F5F7FB]">
                            Spesifikasi Kendaraan
                        </h2>
                        <dl class="mt-4 grid grid-cols-2 gap-4 text-sm">
                            <div class="rounded-[12px] bg-[#F7F9FC] p-3.5 dark:bg-[#0B1220]">
                                <dt class="text-xs text-[#5D6B7C] dark:text-[#AAB7C8]">Tahun</dt>
                                <dd class="mt-1 font-semibold text-[#14243A] dark:text-[#F5F7FB]">{{ $vehicle['year'] }}</dd>
                            </div>
                            <div class="rounded-[12px] bg-[#F7F9FC] p-3.5 dark:bg-[#0B1220]">
                                <dt class="text-xs text-[#5D6B7C] dark:text-[#AAB7C8]">Kapasitas</dt>
                                <dd class="mt-1 font-semibold text-[#14243A] dark:text-[#F5F7FB]">{{ $vehicle['capacity'] }} Penumpang</dd>
                            </div>
                            <div class="rounded-[12px] bg-[#F7F9FC] p-3.5 dark:bg-[#0B1220]">
                                <dt class="text-xs text-[#5D6B7C] dark:text-[#AAB7C8]">Transmisi</dt>
                                <dd class="mt-1 font-semibold text-[#14243A] dark:text-[#F5F7FB]">{{ $vehicle['transmission'] }}</dd>
                            </div>
                            <div class="rounded-[12px] bg-[#F7F9FC] p-3.5 dark:bg-[#0B1220]">
                                <dt class="text-xs text-[#5D6B7C] dark:text-[#AAB7C8]">Bahan Bakar</dt>
                                <dd class="mt-1 font-semibold text-[#14243A] dark:text-[#F5F7FB]">{{ $vehicle['fuel'] }}</dd>
                            </div>
                            @if (!empty($vehicle['luggage']))
                                <div class="col-span-2 rounded-[12px] bg-[#F7F9FC] p-3.5 dark:bg-[#0B1220]">
                                    <dt class="text-xs text-[#5D6B7C] dark:text-[#AAB7C8]">Kapasitas Bagasi</dt>
                                    <dd class="mt-1 font-semibold text-[#14243A] dark:text-[#F5F7FB]">{{ $vehicle['luggage'] }}</dd>
                                </div>
                            @endif
                        </dl>

                        @if (!empty($vehicle['features']))
                            <div class="mt-5 border-t border-[#E3E9F0] pt-5 dark:border-[#293B52]">
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-[#5D6B7C] dark:text-[#AAB7C8]">
                                    Kelengkapan &amp; Fitur
                                </h3>
                                <ul class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                                    @foreach ($vehicle['features'] as $feat)
                                        <li class="text-[#5D6B7C] dark:text-[#AAB7C8]">{{ $feat }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Related Vehicles -->
            @if ($relatedVehicles->isNotEmpty())
                <div class="mt-16 border-t border-[#E3E9F0] pt-14 dark:border-[#293B52]">
                    <div class="flex items-center justify-between gap-4">
                        <h2 class="text-2xl font-bold text-[#14243A] dark:text-[#F5F7FB]">
                            Armada Lainnya
                        </h2>
                        <a href="{{ route('fleet') }}" class="text-sm font-semibold text-[#0B2A5B] hover:underline dark:text-[#A9C5EB]">
                            Lihat Semua &rarr;
                        </a>
                    </div>
                    <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($relatedVehicles as $related)
                            <x-vehicle-card :vehicle="$related" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Fullscreen Lightbox Modal -->
        <div
            x-show="lightbox"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-label="Galeri Foto {{ $vehicle['name'] }}"
            class="fixed inset-0 z-50 flex flex-col justify-between bg-[#060B14]/92 p-3 sm:p-6 backdrop-blur-xl"
            @click.self="lightbox = false"
            @touchstart.passive="onTouchStart($event)"
            @touchend.passive="onTouchEnd($event)"
        >
            <!-- Top Bar -->
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <h3 class="font-display text-sm sm:text-base font-bold text-white">{{ $vehicle['name'] }}</h3>
                    @if (count($galleryImages) > 1)
                        <span class="rounded-full bg-white/10 px-2.5 py-0.5 text-xs font-medium tabular-nums text-white/80" x-text="(active + 1) + ' / ' + images.length"></span>
                    @endif
                </div>
                <button
                    type="button"
                    @click="lightbox = false"
                    aria-label="Tutup galeri"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white transition-all hover:bg-white/20 active:scale-95"
                >
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <!-- Main Image Area -->
            <div class="relative mx-auto flex w-full max-w-6xl flex-1 items-center justify-center py-4" @click.self="lightbox = false">
                @if (count($galleryImages) > 1)
                    <button
                        type="button"
                        @click="prev()"
                        aria-label="Foto sebelumnya"
                        class="hidden sm:inline-flex absolute left-2 z-10 h-12 w-12 items-center justify-center rounded-full bg-white/10 text-white backdrop-blur-md transition-all hover:bg-white/20 hover:scale-105 active:scale-95"
                    >
                        <i data-lucide="chevron-left" class="h-6 w-6"></i>
                    </button>
                @endif

                <img
                    :src="imgSrc(active)"
                    alt="{{ $vehicle['name'] }}"
                    class="max-h-[74vh] max-w-full rounded-[20px] object-contain shadow-2xl select-none"
                >

                @if (count($galleryImages) > 1)
                    <button
                        type="button"
                        @click="next()"
                        aria-label="Foto berikutnya"
                        class="hidden sm:inline-flex absolute right-2 z-10 h-12 w-12 items-center justify-center rounded-full bg-white/10 text-white backdrop-blur-md transition-all hover:bg-white/20 hover:scale-105 active:scale-95"
                    >
                        <i data-lucide="chevron-right" class="h-6 w-6"></i>
                    </button>
                @endif
            </div>

            <!-- Bottom Thumbnail Strip -->
            @if (count($galleryImages) > 1)
                <div class="mx-auto flex max-w-full items-center gap-2 overflow-x-auto pb-1">
                    @foreach ($galleryImages as $idx => $img)
                        <button
                            type="button"
                            @click="active = {{ $idx }}"
                            :class="active === {{ $idx }} ? 'ring-2 ring-white opacity-100 scale-105' : 'opacity-50 hover:opacity-85'"
                            class="h-12 w-20 shrink-0 overflow-hidden rounded-xl border border-white/15 bg-black/40 transition-all duration-200"
                        >
                            <img src="{{ asset($img) }}" alt="{{ $vehicle['name'] }} thumbnail {{ $idx + 1 }}" class="h-full w-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
