@extends('layouts.app')

@section('title', 'Hubungi Kami | Rental Car 39 (RC 39)')
@section('description', 'Informasi kontak, nomor WhatsApp, telepon, alamat, jam operasional, dan lokasi Google Maps Rental Car 39 (RC 39).')

@php
    $waUrl = \App\Support\VehicleCatalog::whatsappUrl('Halo RC 39, saya ingin menanyakan informasi layanan dan ketersediaan armada.');
@endphp

@section('content')
    <section class="py-14 sm:py-20 bg-[#F7F9FC] dark:bg-[#0B1220]">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="inline-flex items-center rounded-full bg-[#DCE8F7] px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-[#0B2A5B] dark:bg-[#1A2A40] dark:text-[#A9C5EB]">
                    Hubungi Kami
                </span>
                <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-[#14243A] sm:text-4xl dark:text-[#F5F7FB]">
                    Terhubung Langsung dengan {{ $contact['company_name'] }}
                </h1>
                <p class="mt-3 text-base text-[#5D6B7C] dark:text-[#AAB7C8]">
                    Untuk informasi ketersediaan unit, tarif sewa lepas kunci atau dengan sopir, silakan hubungi kami melalui WhatsApp atau telepon.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-8 lg:grid-cols-12">
                <!-- Contact Cards -->
                <div class="lg:col-span-5 space-y-5">
                    <div class="rounded-[24px] border border-[#E3E9F0] bg-white p-6 sm:p-8 shadow-sm dark:border-[#293B52] dark:bg-[#121E30]">
                        <h2 class="text-lg font-bold text-[#14243A] dark:text-[#F5F7FB]">Informasi Kontak</h2>

                        <div class="mt-6 space-y-5 text-sm">
                            <div class="flex items-start gap-3.5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[12px] bg-[#DCE8F7] text-[#0B2A5B] dark:bg-[#1A2A40] dark:text-[#A9C5EB]">
                                    <i data-lucide="phone" class="h-5 w-5"></i>
                                </span>
                                <div>
                                    <p class="text-xs font-medium text-[#5D6B7C] dark:text-[#AAB7C8]">Telepon / WhatsApp</p>
                                    <a href="tel:{{ preg_replace('/\s+/', '', $contact['phone']) }}" class="mt-0.5 block font-semibold text-[#14243A] hover:text-[#0B2A5B] dark:text-[#F5F7FB]">
                                        {{ $contact['phone'] }}
                                    </a>
                                </div>
                            </div>

                            <div class="flex items-start gap-3.5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[12px] bg-[#DCE8F7] text-[#0B2A5B] dark:bg-[#1A2A40] dark:text-[#A9C5EB]">
                                    <i data-lucide="mail" class="h-5 w-5"></i>
                                </span>
                                <div>
                                    <p class="text-xs font-medium text-[#5D6B7C] dark:text-[#AAB7C8]">Email</p>
                                    <a href="mailto:{{ $contact['email'] }}" class="mt-0.5 block font-semibold text-[#14243A] hover:text-[#0B2A5B] dark:text-[#F5F7FB]">
                                        {{ $contact['email'] }}
                                    </a>
                                </div>
                            </div>

                            <div class="flex items-start gap-3.5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[12px] bg-[#DCE8F7] text-[#0B2A5B] dark:bg-[#1A2A40] dark:text-[#A9C5EB]">
                                    <i data-lucide="map-pin" class="h-5 w-5"></i>
                                </span>
                                <div>
                                    <p class="text-xs font-medium text-[#5D6B7C] dark:text-[#AAB7C8]">Alamat</p>
                                    <p class="mt-0.5 font-semibold text-[#14243A] dark:text-[#F5F7FB]">
                                        {{ $contact['address'] }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3.5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[12px] bg-[#DCE8F7] text-[#0B2A5B] dark:bg-[#1A2A40] dark:text-[#A9C5EB]">
                                    <i data-lucide="clock" class="h-5 w-5"></i>
                                </span>
                                <div class="w-full">
                                    <p class="text-xs font-medium text-[#5D6B7C] dark:text-[#AAB7C8]">Jam Operasional</p>
                                    <ul class="mt-1.5 space-y-1">
                                        @foreach ($contact['operating_hours'] as $oh)
                                            <li class="flex items-center justify-between gap-2 text-xs sm:text-sm">
                                                <span class="text-[#5D6B7C] dark:text-[#AAB7C8]">{{ $oh['day'] }}</span>
                                                <span class="font-semibold text-[#14243A] dark:text-[#F5F7FB]">{{ $oh['hours'] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="mt-7">
                            <a
                                href="{{ $waUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex w-full items-center justify-center gap-2.5 rounded-[12px] bg-[#16A36A] px-6 py-3.5 text-sm font-bold text-white shadow-md shadow-[#16A36A]/20 transition-all duration-200 hover:bg-[#138A59] focus:outline-none focus:ring-2 focus:ring-[#16A36A]/40"
                            >
                                <x-whatsapp-icon class="h-5 w-5" />
                                <span>Chat Langsung via WhatsApp</span>
                            </a>
                        </div>
                    </div>

                    <!-- Social Media -->
                    @if (!empty($contact['socials']))
                        <div class="rounded-[24px] border border-[#E3E9F0] bg-white p-6 shadow-sm dark:border-[#293B52] dark:bg-[#121E30]">
                            <h2 class="text-base font-bold text-[#14243A] dark:text-[#F5F7FB]">Media Sosial</h2>
                            <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
                                @foreach ($contact['socials'] as $social)
                                    <a
                                        href="{{ $social['url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="flex items-center justify-between rounded-[12px] border border-[#E3E9F0] bg-[#F7F9FC] px-3.5 py-2.5 text-xs font-semibold text-[#14243A] transition-colors hover:border-[#0B2A5B]/30 hover:bg-[#EEF2F7] dark:border-[#293B52] dark:bg-[#0B1220] dark:text-[#F5F7FB] dark:hover:bg-[#1A2A40]"
                                    >
                                        <span>{{ $social['name'] }}</span>
                                        <i data-lucide="external-link" class="h-3.5 w-3.5 text-[#5D6B7C] dark:text-[#AAB7C8]"></i>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Google Maps Embed -->
                <div class="lg:col-span-7">
                    <div class="h-full min-h-[380px] overflow-hidden rounded-[24px] border border-[#E3E9F0] bg-white p-3 shadow-sm dark:border-[#293B52] dark:bg-[#121E30] flex flex-col">
                        <div class="flex items-center justify-between px-3 py-2">
                            <h2 class="text-sm font-bold text-[#14243A] dark:text-[#F5F7FB]">Lokasi Rental Car 39</h2>
                            <a
                                href="{{ $contact['google_maps_link'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 text-xs font-semibold text-[#0B2A5B] hover:underline dark:text-[#A9C5EB]"
                            >
                                <span>Buka di Google Maps</span>
                                <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                        <div class="mt-2 flex-1 overflow-hidden rounded-[18px] bg-[#EEF2F7] dark:bg-[#0B1220]">
                            <iframe
                                title="Peta Lokasi {{ $contact['company_name'] }}"
                                src="{{ $contact['google_maps_embed'] }}"
                                class="h-full min-h-[340px] w-full border-0"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen
                            ></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
