@extends('admin.layouts.app')

@section('title', 'Dashboard CMS — Rental Car 39')
@section('heading', 'Dashboard')

@section('content')
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden rounded-[26px] bg-gradient-to-r from-[#0B2A5B] via-[#143D7A] to-[#0B1220] p-6 sm:p-8 text-white shadow-xl">
        <div aria-hidden="true" class="pointer-events-none absolute -top-20 -right-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#A9C5EB]">Selamat Datang di RC 39 CMS</p>
                <h2 class="mt-1 font-display text-2xl sm:text-3xl font-bold text-white">
                    {{ $brand['name'] ?? 'Rental Car 39' }}
                </h2>
                <p class="mt-1.5 text-sm text-[#DCE8F7]/85">
                    Kelola seluruh halaman, armada kendaraan, warna tema, dan tipografi website dari satu panel.
                </p>
            </div>
            <div class="flex flex-wrap gap-2.5 shrink-0">
                <a href="{{ route('admin.vehicles.create') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-xs font-bold text-[#0B2A5B] shadow-md transition-transform hover:scale-105">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    <span>Tambah Armada</span>
                </a>
                <a href="{{ route('admin.appearance.edit') }}" class="inline-flex items-center gap-2 rounded-full bg-white/15 px-5 py-2.5 text-xs font-semibold text-white backdrop-blur-md transition-colors hover:bg-white/25">
                    <i data-lucide="palette" class="h-4 w-4"></i>
                    <span>Tema &amp; Font</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-[22px] border border-[#E3E9F0] bg-white p-5 transition-all hover:-translate-y-0.5 hover:shadow-lg dark:border-[#293B52] dark:bg-[#121E30]">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-[#526071] dark:text-[#A8B5C7]">Total Armada</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#0B2A5B]/10 text-[#0B2A5B] dark:bg-[#416BA8]/20 dark:text-[#A9C5EB]">
                    <i data-lucide="car" class="h-4 w-4"></i>
                </span>
            </div>
            <p class="mt-3 font-display text-3xl font-bold text-[#0F1D32] dark:text-white">{{ $vehiclesCount }}</p>
            <p class="mt-1 text-xs text-[#16A36A] font-medium">{{ $featuredCount }} unit unggulan</p>
        </div>

        <div class="rounded-[22px] border border-[#E3E9F0] bg-white p-5 transition-all hover:-translate-y-0.5 hover:shadow-lg dark:border-[#293B52] dark:bg-[#121E30]">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-[#526071] dark:text-[#A8B5C7]">Item Galeri</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#0B2A5B]/10 text-[#0B2A5B] dark:bg-[#416BA8]/20 dark:text-[#A9C5EB]">
                    <i data-lucide="image" class="h-4 w-4"></i>
                </span>
            </div>
            <p class="mt-3 font-display text-3xl font-bold text-[#0F1D32] dark:text-white">{{ $galleryCount }}</p>
            <a href="{{ route('admin.pages.edit', 'gallery') }}" class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-[#0B2A5B] hover:underline dark:text-[#A9C5EB]">
                <span>Kelola galeri</span>
                <i data-lucide="arrow-right" class="h-3 w-3"></i>
            </a>
        </div>

        <div class="rounded-[22px] border border-[#E3E9F0] bg-white p-5 transition-all hover:-translate-y-0.5 hover:shadow-lg dark:border-[#293B52] dark:bg-[#121E30]">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-[#526071] dark:text-[#A8B5C7]">Pertanyaan FAQ</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#0B2A5B]/10 text-[#0B2A5B] dark:bg-[#416BA8]/20 dark:text-[#A9C5EB]">
                    <i data-lucide="help-circle" class="h-4 w-4"></i>
                </span>
            </div>
            <p class="mt-3 font-display text-3xl font-bold text-[#0F1D32] dark:text-white">{{ $faqCount }}</p>
            <a href="{{ route('admin.pages.edit', 'faq') }}" class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-[#0B2A5B] hover:underline dark:text-[#A9C5EB]">
                <span>Edit FAQ</span>
                <i data-lucide="arrow-right" class="h-3 w-3"></i>
            </a>
        </div>

        <div class="rounded-[22px] border border-[#E3E9F0] bg-white p-5 transition-all hover:-translate-y-0.5 hover:shadow-lg dark:border-[#293B52] dark:bg-[#121E30]">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-[#526071] dark:text-[#A8B5C7]">Tema &amp; Font</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#0B2A5B]/10 text-[#0B2A5B] dark:bg-[#416BA8]/20 dark:text-[#A9C5EB]">
                    <i data-lucide="palette" class="h-4 w-4"></i>
                </span>
            </div>
            <div class="mt-3 flex items-center gap-2.5">
                <span class="h-6 w-6 rounded-full border border-black/10 shadow-xs" style="background-color: {{ $appearance['primary_color'] }}"></span>
                <span class="font-display text-base font-bold text-[#0F1D32] dark:text-white">{{ $appearance['display_font'] }}</span>
            </div>
            <a href="{{ route('admin.appearance.edit') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-[#0B2A5B] hover:underline dark:text-[#A9C5EB]">
                <span>Ubah tampilan</span>
                <i data-lucide="arrow-right" class="h-3 w-3"></i>
            </a>
        </div>
    </div>

    <!-- Page Management Grid -->
    <div class="rounded-[24px] border border-[#E3E9F0] bg-white p-6 dark:border-[#293B52] dark:bg-[#121E30]">
        <h3 class="font-display text-base font-bold text-[#0F1D32] dark:text-white">Kelola Konten Halaman</h3>
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach ([
                ['home', 'Brand & Hero', 'home'],
                ['services', 'Layanan', 'layers'],
                ['why-us', 'Keunggulan', 'award'],
                ['gallery', 'Galeri Foto', 'image'],
                ['testimonials', 'Testimoni', 'message-square-quote'],
                ['faq', 'FAQ', 'help-circle'],
                ['about', 'Tentang Kami', 'building-2'],
                ['contact', 'Kontak & Maps', 'map-pin'],
            ] as [$slug, $label, $icon])
                <a
                    href="{{ route('admin.pages.edit', $slug) }}"
                    class="group flex items-center gap-3 rounded-2xl border border-[#E3E9F0] bg-[#F6F8FC] p-3.5 text-sm font-semibold text-[#0F1D32] transition-all hover:border-[#0B2A5B]/30 hover:bg-white hover:shadow-md dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white dark:hover:bg-[#1A2A40]"
                >
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-[#0B2A5B] shadow-xs transition-transform group-hover:scale-105 dark:bg-[#121E30] dark:text-[#A9C5EB]">
                        <i data-lucide="{{ $icon }}" class="h-4 w-4"></i>
                    </span>
                    <span class="truncate">{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </div>
@endsection
