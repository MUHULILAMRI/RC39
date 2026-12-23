@extends('layouts.app')

@section('title', 'Rental Car 39 (RC 39) | ' . config('rc39.brand.tagline'))
@section('description', config('rc39.brand.description'))
@section('preload_hero', '1')

@section('content')
    @include('sections.hero')

    @include('sections.featured-vehicles', ['vehicles' => $featuredVehicles])

    @include('sections.services', ['services' => $services])

    @include('sections.why-choose-us', ['items' => $whyChooseUs])

    @include('sections.gallery', ['gallery' => $gallery])

    @include('sections.testimonials', ['testimonials' => $testimonials])

    @include('sections.faq', ['faqs' => $faqs])

    <!-- Final CTA Section -->
    @php
        $finalWaUrl = \App\Support\VehicleCatalog::whatsappUrl('Halo RC 39, saya siap merencanakan perjalanan dan ingin berkonsultasi mengenai pilihan kendaraan.');
    @endphp
    <section class="py-16 sm:py-20 lg:py-24 bg-[#F7F9FC] dark:bg-[#0B1220]">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <div class="reveal relative overflow-hidden rounded-[28px] bg-[#0B2A5B] px-6 py-14 text-center shadow-xl sm:px-12 lg:py-20 dark:bg-[#121E30] dark:border dark:border-[#293B52]">
                <div aria-hidden="true" class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-[#416BA8]/30 blur-3xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-[#A9C5EB]/15 blur-3xl"></div>

                <div class="relative mx-auto max-w-2xl space-y-5">
                    <h2 class="font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">
                        Ready for Your Next Journey?
                    </h2>
                    <p class="text-base leading-relaxed text-[#DCE8F7] sm:text-lg">
                        Temukan kendaraan yang sesuai dengan kebutuhan perjalanan Anda bersama RC 39.
                    </p>
                    <div class="pt-3 flex flex-wrap items-center justify-center gap-3.5">
                        <a
                            href="{{ $finalWaUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-bold text-[#0B2A5B] shadow-md transition-all duration-200 hover:bg-[#DCE8F7] hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-white/50"
                        >
                            <x-whatsapp-icon class="h-4 w-4 text-[#25D366]" />
                            <span>Hubungi Kami</span>
                        </a>
                        <a
                            href="{{ route('fleet') }}"
                            class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-7 py-3.5 text-sm font-semibold text-white transition-all duration-200 hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/40"
                        >
                            <span>Lihat Armada</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
