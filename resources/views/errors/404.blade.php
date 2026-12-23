@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan — Rental Car 39 (RC 39)')

@section('content')
    <section class="py-24 sm:py-32 bg-[#F7F9FC] dark:bg-[#0B1220]">
        <div class="mx-auto max-w-xl px-4 text-center">
            <span class="inline-flex items-center rounded-full bg-[#DCE8F7] px-4 py-1 text-xs font-bold uppercase tracking-wider text-[#0B2A5B] dark:bg-[#1A2A40] dark:text-[#A9C5EB]">
                Error 404
            </span>
            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-[#14243A] sm:text-4xl dark:text-[#F5F7FB]">
                Halaman Tidak Ditemukan
            </h1>
            <p class="mt-3 text-base text-[#5D6B7C] dark:text-[#AAB7C8]">
                Maaf, halaman atau kendaraan yang Anda cari tidak tersedia atau telah dipindahkan.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center gap-2 rounded-[12px] bg-[#0B2A5B] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#153D78] dark:bg-[#416BA8] dark:hover:bg-[#537EC0]"
                >
                    <span>Kembali ke Home</span>
                </a>
                <a
                    href="{{ route('fleet') }}"
                    class="inline-flex items-center gap-2 rounded-[12px] border border-[#E3E9F0] bg-white px-5 py-3 text-sm font-semibold text-[#14243A] transition-colors hover:bg-[#EEF2F7] dark:border-[#293B52] dark:bg-[#121E30] dark:text-[#F5F7FB] dark:hover:bg-[#1A2A40]"
                >
                    <span>Lihat Daftar Armada</span>
                </a>
            </div>
        </div>
    </section>
@endsection
