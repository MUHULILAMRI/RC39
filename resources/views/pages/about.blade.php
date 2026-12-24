@extends('layouts.app')

@section('title', 'Tentang Kami | Rental Car 39 (RC 39)')
@section('description', $about['intro'] ?? config('rc39.brand.description'))

@php
    $brand = \App\Support\SiteContent::get('brand', config('rc39.brand'));
    $waUrl = \App\Support\VehicleCatalog::whatsappUrl('Halo RC 39, saya ingin mengetahui lebih lanjut mengenai layanan sewa mobil.');
    $heroVisual = $gallery[0]['image'] ?? ($brand['hero_image'] ?? 'images/hero/rc39-hero.jpg');
    $valueIcons = ['shield-check', 'eye', 'award', 'sliders-horizontal'];
@endphp

@section('content')
    <!-- Hero Intro Split -->
    <section class="relative overflow-hidden py-14 sm:py-20 lg:py-24 bg-[#F7F9FC] dark:bg-[#0B1220]">
        <div aria-hidden="true" class="pointer-events-none absolute -top-28 right-0 h-80 w-80 rounded-full bg-[#416BA8]/10 blur-3xl dark:bg-[#416BA8]/15"></div>

        <div class="relative mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <!-- Left Copy -->
                <div class="reveal lg:col-span-7 space-y-5">
                    <p class="inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.2em] text-[#0B2A5B] dark:text-[#A9C5EB]">
                        <span class="h-px w-8 bg-current"></span>
                        <span>Tentang Kami</span>
                    </p>

                    <h1 class="font-display text-3xl font-extrabold tracking-tight text-[#0F1D32] sm:text-5xl lg:text-[54px] lg:leading-[1.08] dark:text-white">
                        {{ $about['headline'] }}
                    </h1>

                    <p class="max-w-2xl text-base leading-relaxed text-[#526071] sm:text-lg dark:text-[#A8B5C7]">
                        {{ $about['intro'] }}
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-3.5">
                        <a
                            href="{{ route('fleet') }}"
                            class="group inline-flex items-center gap-2 rounded-full bg-[#0B2A5B] px-6 py-3 text-sm font-bold text-white shadow-lg shadow-[#0B2A5B]/20 transition-all duration-200 hover:bg-[#153D78] hover:scale-[1.02] dark:bg-[#416BA8] dark:hover:bg-[#537EC0]"
                        >
                            <span>Jelajahi Armada</span>
                            <i data-lucide="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1"></i>
                        </a>
                        <a
                            href="{{ $waUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-full border border-[#E3E9F0] bg-white px-6 py-3 text-sm font-semibold text-[#14243A] shadow-sm transition-all duration-200 hover:border-[#0B2A5B]/30 hover:bg-[#EEF2F7] dark:border-[#293B52] dark:bg-[#121E30] dark:text-[#F5F7FB] dark:hover:bg-[#1A2A40]"
                        >
                            <x-whatsapp-icon class="h-4 w-4 text-[#25D366]" />
                            <span>Hubungi Kami</span>
                        </a>
                    </div>
                </div>

                <!-- Right Visual Card -->
                <div class="reveal lg:col-span-5">
                    <div class="relative overflow-hidden rounded-[28px] border border-[#E3E9F0] bg-white p-2.5 shadow-xl shadow-[#0B2A5B]/10 dark:border-[#293B52] dark:bg-[#121E30] dark:shadow-black/40">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-[22px] bg-[#EEF2F7] dark:bg-[#1A2A40]">
                            <img
                                src="{{ asset($heroVisual) }}"
                                alt="{{ $brand['name'] ?? 'Rental Car 39' }}"
                                class="h-full w-full object-cover"
                            >
                            <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-[#080E1A]/70 via-transparent to-transparent"></div>

                            <div class="absolute bottom-4 left-4 right-4 flex items-center gap-3 rounded-2xl glass-panel px-4 py-3">
                                <img
                                    src="{{ asset('images/logo-rc39.jpeg') }}"
                                    alt="Logo {{ $brand['short_name'] ?? 'RC 39' }}"
                                    class="h-10 w-10 shrink-0 rounded-full object-cover ring-2 ring-[#0B2A5B]/20 dark:ring-white/25"
                                >
                                <div class="min-w-0">
                                    <p class="truncate font-display text-sm font-bold text-[#0F1D32] dark:text-white">
                                        {{ $brand['name'] ?? 'Rental Car 39' }}
                                    </p>
                                    <p class="truncate text-xs text-[#526071] dark:text-[#DCE8F7]">
                                        {{ $brand['tagline'] ?? '' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Story, Vision & Mission -->
    <section class="py-16 sm:py-20 bg-white dark:bg-[#121E30]/50">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <!-- Left Column: Story + Highlighted Vision -->
                <div class="reveal lg:col-span-5 flex flex-col gap-6">
                    <div class="flex-1 rounded-[24px] border border-[#E3E9F0] bg-[#F7F9FC] p-6 sm:p-8 dark:border-[#293B52] dark:bg-[#121E30]">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-[#0B2A5B]/10 text-[#0B2A5B] dark:bg-[#416BA8]/20 dark:text-[#A9C5EB]">
                            <i data-lucide="building-2" class="h-5 w-5"></i>
                        </div>
                        <h2 class="mt-4 font-display text-xl font-bold text-[#0F1D32] sm:text-2xl dark:text-white">
                            Sejarah &amp; Komitmen Kami
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-[#526071] sm:text-base dark:text-[#A8B5C7]">
                            {{ $about['story'] }}
                        </p>
                    </div>

                    <div class="relative overflow-hidden rounded-[24px] bg-[#0B2A5B] p-6 sm:p-8 text-white shadow-lg dark:bg-[#121E30] dark:border dark:border-[#293B52]">
                        <div aria-hidden="true" class="pointer-events-none absolute -top-12 -right-12 h-36 w-36 rounded-full bg-[#416BA8]/30 blur-2xl"></div>
                        <div class="relative">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#DCE8F7]">
                                <i data-lucide="compass" class="h-3.5 w-3.5"></i>
                                <span>Visi Kami</span>
                            </span>
                            <p class="mt-4 text-sm leading-relaxed text-[#DCE8F7] sm:text-base">
                                {{ $about['vision'] }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Numbered Missions -->
                <div class="reveal lg:col-span-7 rounded-[24px] border border-[#E3E9F0] bg-[#F7F9FC] p-6 sm:p-8 dark:border-[#293B52] dark:bg-[#121E30]">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#0B2A5B] dark:text-[#A9C5EB]">
                                Arah Langkah
                            </p>
                            <h2 class="mt-1 font-display text-xl font-bold text-[#0F1D32] sm:text-2xl dark:text-white">
                                Misi Rental Car 39
                            </h2>
                        </div>
                        <div class="hidden sm:inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-[#0B2A5B] shadow-sm dark:bg-[#1A2A40] dark:text-[#A9C5EB]">
                            <i data-lucide="check-circle-2" class="h-5 w-5"></i>
                        </div>
                    </div>

                    <div class="reveal-stagger mt-6 grid grid-cols-1 gap-4">
                        @foreach ($about['missions'] as $index => $mission)
                            <div class="flex items-start gap-4 rounded-[18px] border border-[#E3E9F0]/90 bg-white p-4 sm:p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-[#0B2A5B]/25 hover:shadow-md dark:border-[#293B52] dark:bg-[#0B1220]/70 dark:hover:border-[#A9C5EB]/30">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#0B2A5B] font-display text-xs font-extrabold tabular-nums text-white dark:bg-[#416BA8]">
                                    {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <p class="pt-1 text-sm leading-relaxed text-[#526071] sm:text-[15px] dark:text-[#A8B5C7]">
                                    {{ $mission }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brand Values -->
    <section class="py-16 sm:py-20 bg-[#F7F9FC] dark:bg-[#0B1220]">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <div class="reveal">
                <x-section-heading
                    eyebrow="Nilai Perusahaan"
                    title="Prinsip yang Kami Pegang"
                    subtitle="Setiap layanan RC 39 berlandaskan standar kualitas, transparansi, dan kenyamanan pelanggan."
                />
            </div>

            <div class="reveal-stagger mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($about['values'] as $index => $value)
                    @php
                        $iconName = $valueIcons[$index % count($valueIcons)];
                    @endphp
                    <div class="group rounded-[24px] border border-[#E3E9F0] bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#0B2A5B]/25 hover:shadow-lg hover:shadow-[#0B2A5B]/10 dark:border-[#293B52] dark:bg-[#121E30] dark:hover:border-[#A9C5EB]/30">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-[#EEF2F7] text-[#0B2A5B] transition-colors group-hover:bg-[#0B2A5B] group-hover:text-white dark:bg-[#1A2A40] dark:text-[#A9C5EB] dark:group-hover:bg-[#416BA8] dark:group-hover:text-white">
                                <i data-lucide="{{ $iconName }}" class="h-5 w-5"></i>
                            </span>
                            <span class="font-display text-xs font-bold tabular-nums text-[#526071]/50 dark:text-[#A8B5C7]/40">
                                {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>
                        <h3 class="mt-5 font-display text-lg font-bold text-[#0F1D32] dark:text-white">
                            {{ $value['title'] }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#526071] dark:text-[#A8B5C7]">
                            {{ $value['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Operational Gallery -->
    @if (count($gallery) > 0)
        <section class="py-16 sm:py-20 bg-white dark:bg-[#121E30]/50">
            <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
                <div class="reveal flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <x-section-heading
                        align="left"
                        eyebrow="Dokumentasi"
                        title="Armada &amp; Operasional RC 39"
                    />
                    <a
                        href="{{ route('fleet') }}"
                        class="inline-flex shrink-0 items-center gap-2 self-start sm:self-auto rounded-full border border-[#E3E9F0] bg-[#F7F9FC] px-5 py-2.5 text-xs font-semibold text-[#14243A] transition-colors hover:bg-[#EEF2F7] dark:border-[#293B52] dark:bg-[#1A2A40] dark:text-[#F5F7FB] dark:hover:bg-[#233754]"
                    >
                        <span>Lihat Semua Armada</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>

                <div class="reveal-stagger mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach ($gallery as $item)
                        <div class="group overflow-hidden rounded-[24px] border border-[#E3E9F0] bg-[#F7F9FC] p-2.5 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg dark:border-[#293B52] dark:bg-[#121E30]">
                            <div class="relative aspect-[16/10] overflow-hidden rounded-[18px] bg-[#EEF2F7] dark:bg-[#1A2A40]">
                                <img
                                    src="{{ asset($item['image']) }}"
                                    alt="{{ $item['alt'] ?? $item['title'] }}"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                    loading="lazy"
                                >
                                <div class="absolute top-3 left-3">
                                    <span class="glass-panel inline-flex items-center rounded-full px-3 py-1 text-[11px] font-semibold text-[#0B2A5B] dark:text-white">
                                        {{ $item['category'] }}
                                    </span>
                                </div>
                            </div>
                            <div class="px-2.5 pt-3.5 pb-2">
                                <p class="font-display text-base font-bold text-[#0F1D32] dark:text-white">
                                    {{ $item['title'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Bottom CTA -->
    <section class="py-16 sm:py-20 bg-[#F7F9FC] dark:bg-[#0B1220]">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <div class="reveal relative overflow-hidden rounded-[28px] bg-[#0B2A5B] px-6 py-12 text-center shadow-xl sm:px-12 lg:py-16 dark:bg-[#121E30] dark:border dark:border-[#293B52]">
                <div aria-hidden="true" class="pointer-events-none absolute -top-20 -right-20 h-64 w-64 rounded-full bg-[#416BA8]/30 blur-3xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-[#A9C5EB]/15 blur-3xl"></div>

                <div class="relative mx-auto max-w-2xl space-y-4">
                    <h2 class="font-display text-2xl font-extrabold tracking-tight text-white sm:text-4xl">
                        Siap Merencanakan Perjalanan Anda?
                    </h2>
                    <p class="text-sm leading-relaxed text-[#DCE8F7] sm:text-base">
                        Temukan pilihan kendaraan terbaik atau konsultasikan kebutuhan transportasi Anda bersama tim {{ $brand['short_name'] ?? 'RC 39' }}.
                    </p>
                    <div class="pt-3 flex flex-wrap items-center justify-center gap-3.5">
                        <a
                            href="{{ $waUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-bold text-[#0B2A5B] shadow-md transition-all duration-200 hover:bg-[#DCE8F7] hover:scale-[1.02]"
                        >
                            <x-whatsapp-icon class="h-4 w-4 text-[#25D366]" />
                            <span>Hubungi Kami</span>
                        </a>
                        <a
                            href="{{ route('fleet') }}"
                            class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-7 py-3.5 text-sm font-semibold text-white transition-all duration-200 hover:bg-white/20"
                        >
                            <span>Lihat Armada</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
