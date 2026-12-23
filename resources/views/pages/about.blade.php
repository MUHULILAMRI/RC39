@extends('layouts.app')

@section('title', 'Tentang Kami | Rental Car 39 (RC 39)')
@section('description', $about['intro'] ?? config('rc39.brand.description'))

@section('content')
    <!-- Intro & Headline -->
    <section class="py-14 sm:py-20 bg-[#F7F9FC] dark:bg-[#0B1220]">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="inline-flex items-center rounded-full bg-[#DCE8F7] px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-[#0B2A5B] dark:bg-[#1A2A40] dark:text-[#A9C5EB]">
                    Tentang Kami
                </span>
                <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-[#14243A] sm:text-5xl dark:text-[#F5F7FB]">
                    {{ $about['headline'] }}
                </h1>
                <p class="mt-5 text-base leading-relaxed text-[#5D6B7C] sm:text-lg dark:text-[#AAB7C8]">
                    {{ $about['intro'] }}
                </p>
            </div>

            <!-- Story & Vision/Mission -->
            <div class="mt-12 grid grid-cols-1 gap-8 lg:grid-cols-12">
                <div class="lg:col-span-6 rounded-[24px] border border-[#E3E9F0] bg-white p-6 sm:p-8 shadow-sm dark:border-[#293B52] dark:bg-[#121E30]">
                    <h2 class="text-xl font-bold text-[#14243A] dark:text-[#F5F7FB]">Sejarah &amp; Komitmen Kami</h2>
                    <p class="mt-4 text-sm leading-relaxed text-[#5D6B7C] sm:text-base dark:text-[#AAB7C8]">
                        {{ $about['story'] }}
                    </p>
                    <div class="mt-6 rounded-[16px] bg-[#F7F9FC] p-5 border border-[#E3E9F0] dark:bg-[#0B1220] dark:border-[#293B52]">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-[#0B2A5B] dark:text-[#A9C5EB]">Visi</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#5D6B7C] dark:text-[#AAB7C8]">
                            {{ $about['vision'] }}
                        </p>
                    </div>
                </div>

                <div class="lg:col-span-6 rounded-[24px] border border-[#E3E9F0] bg-white p-6 sm:p-8 shadow-sm dark:border-[#293B52] dark:bg-[#121E30]">
                    <h2 class="text-xl font-bold text-[#14243A] dark:text-[#F5F7FB]">Misi Rental Car 39</h2>
                    <ul class="mt-5 space-y-3.5">
                        @foreach ($about['missions'] as $mission)
                            <li class="border-l-2 border-[#0B2A5B] pl-4 text-sm leading-relaxed text-[#5D6B7C] sm:text-base dark:border-[#A9C5EB] dark:text-[#AAB7C8]">
                                {{ $mission }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Brand Values -->
    <section class="py-16 sm:py-20 bg-white dark:bg-[#121E30]/50">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <x-section-heading
                eyebrow="Nilai Perusahaan"
                title="Prinsip yang Kami Pegang"
                subtitle="Setiap layanan RC 39 berlandaskan standar kualitas, transparansi, dan kenyamanan pelanggan."
            />

            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($about['values'] as $value)
                    <div class="rounded-[20px] border border-[#E3E9F0] bg-[#F7F9FC] p-6 dark:border-[#293B52] dark:bg-[#121E30]">
                        <h3 class="text-base font-bold text-[#14243A] dark:text-[#F5F7FB]">{{ $value['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#5D6B7C] dark:text-[#AAB7C8]">
                            {{ $value['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Operational Gallery -->
    @if (count($gallery) > 0)
        <section class="py-16 sm:py-20 bg-[#F7F9FC] dark:bg-[#0B1220]">
            <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
                <x-section-heading
                    eyebrow="Dokumentasi"
                    title="Armada &amp; Operasional RC 39"
                />
                <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach ($gallery as $item)
                        <div class="overflow-hidden rounded-[20px] border border-[#E3E9F0] bg-white shadow-sm dark:border-[#293B52] dark:bg-[#121E30]">
                            <div class="aspect-[16/10] bg-[#EEF2F7] dark:bg-[#1A2A40]">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['alt'] ?? $item['title'] }}" class="h-full w-full object-cover" loading="lazy">
                            </div>
                            <div class="p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#0B2A5B] dark:text-[#A9C5EB]">{{ $item['category'] }}</p>
                                <p class="mt-1 text-sm font-bold text-[#14243A] dark:text-[#F5F7FB]">{{ $item['title'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
