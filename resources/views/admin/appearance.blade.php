@extends('admin.layouts.app')

@section('title', 'Warna Tema & Font — CMS RC 39')
@section('heading', 'Pengaturan Warna Tema & Font')

@section('content')
    <form
        method="POST"
        action="{{ route('admin.appearance.update') }}"
        x-data="{
            primary: @js(old('primary_color', $appearance['primary_color'])),
            hover: @js(old('primary_hover_color', $appearance['primary_hover_color'])),
            accent: @js(old('accent_color', $appearance['accent_color'])),
            displayFont: @js(old('display_font', $appearance['display_font'])),
            bodyFont: @js(old('body_font', $appearance['body_font'])),
            defaultTheme: @js(old('default_theme', $appearance['default_theme'])),
            applyPreset(p, h, a) {
                this.primary = p;
                this.hover = h;
                this.accent = a;
            }
        }"
        class="grid grid-cols-1 gap-6 lg:grid-cols-12"
    >
        @csrf
        @method('PUT')

        <div class="lg:col-span-7 space-y-6 rounded-[24px] border border-[#E3E9F0] bg-white p-6 sm:p-8 dark:border-[#293B52] dark:bg-[#121E30]">
            <!-- Quick Presets -->
            <div>
                <div class="flex items-center gap-2">
                    <i data-lucide="palette" class="h-4 w-4 text-[#0B2A5B] dark:text-[#A9C5EB]"></i>
                    <h2 class="font-display text-lg font-bold text-[#0F1D32] dark:text-white">Preset Warna Cepat</h2>
                </div>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ([
                        ['RC 39 Navy', '#0B2A5B', '#153D78', '#A9C5EB'],
                        ['Cobalt Sport', '#1D4ED8', '#1E40AF', '#93C5FD'],
                        ['Midnight Slate', '#0F172A', '#1E293B', '#94A3B8'],
                        ['Emerald Drive', '#065F46', '#047857', '#6EE7B7'],
                        ['Royal Burgundy', '#881337', '#9F1239', '#FDA4AF'],
                    ] as [$presetName, $p, $h, $a])
                        <button
                            type="button"
                            @click="applyPreset('{{ $p }}', '{{ $h }}', '{{ $a }}')"
                            class="inline-flex items-center gap-2 rounded-full border border-[#E3E9F0] bg-[#F6F8FC] px-3.5 py-1.5 text-xs font-semibold text-[#0F1D32] transition-all hover:bg-white hover:shadow-xs dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white"
                        >
                            <span class="h-3.5 w-3.5 rounded-full" style="background-color: {{ $p }}"></span>
                            <span>{{ $presetName }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Custom Color Pickers -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 border-t border-[#E3E9F0] pt-6 dark:border-[#293B52]">
                <div>
                    <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Warna Utama</label>
                    <div class="mt-2 flex items-center gap-2">
                        <input type="color" x-model="primary" class="h-10 w-12 cursor-pointer rounded-xl border border-[#E3E9F0]">
                        <input type="text" name="primary_color" x-model="primary" class="w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-xs font-mono uppercase dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Warna Hover</label>
                    <div class="mt-2 flex items-center gap-2">
                        <input type="color" x-model="hover" class="h-10 w-12 cursor-pointer rounded-xl border border-[#E3E9F0]">
                        <input type="text" name="primary_hover_color" x-model="hover" class="w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-xs font-mono uppercase dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Warna Aksen</label>
                    <div class="mt-2 flex items-center gap-2">
                        <input type="color" x-model="accent" class="h-10 w-12 cursor-pointer rounded-xl border border-[#E3E9F0]">
                        <input type="text" name="accent_color" x-model="accent" class="w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-xs font-mono uppercase dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                    </div>
                </div>
            </div>

            <!-- Typography -->
            <div class="border-t border-[#E3E9F0] pt-6 dark:border-[#293B52]">
                <div class="flex items-center gap-2">
                    <i data-lucide="type" class="h-4 w-4 text-[#0B2A5B] dark:text-[#A9C5EB]"></i>
                    <h2 class="font-display text-lg font-bold text-[#0F1D32] dark:text-white">Tipografi (Google Fonts)</h2>
                </div>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="display_font" class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Font Heading / Display</label>
                        <select id="display_font" name="display_font" x-model="displayFont" class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3.5 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                            @foreach ($fonts as $fontKey => $fontLabel)
                                <option value="{{ $fontKey }}">{{ $fontLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="body_font" class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Font Body / Paragraf</label>
                        <select id="body_font" name="body_font" x-model="bodyFont" class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3.5 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                            @foreach ($fonts as $fontKey => $fontLabel)
                                <option value="{{ $fontKey }}">{{ $fontLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Default Theme -->
            <div class="border-t border-[#E3E9F0] pt-6 dark:border-[#293B52]">
                <label for="default_theme" class="flex items-center gap-2 text-xs font-semibold text-[#0F1D32] dark:text-white">
                    <i data-lucide="sun" class="h-4 w-4 text-[#0B2A5B] dark:text-[#A9C5EB]"></i>
                    <span>Mode Tema Default Pengunjung Baru</span>
                </label>
                <select id="default_theme" name="default_theme" x-model="defaultTheme" class="mt-2 w-full sm:w-64 rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3.5 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                    <option value="system">Ikuti Sistem (OS)</option>
                    <option value="light">Light Mode</option>
                    <option value="dark">Dark Mode</option>
                </select>
            </div>

            <div class="pt-2">
                <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-[#0B2A5B] px-7 py-3 text-sm font-semibold text-white shadow-md transition-all hover:bg-[#153D78]">
                    <i data-lucide="save" class="h-4 w-4"></i>
                    <span>Simpan Pengaturan Tema &amp; Font</span>
                </button>
            </div>
        </div>

        <!-- Live Preview -->
        <div class="lg:col-span-5">
            <div class="sticky top-24 rounded-[24px] border border-[#E3E9F0] bg-white p-6 dark:border-[#293B52] dark:bg-[#121E30] space-y-4">
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-[#526071] dark:text-[#A8B5C7]">
                    <i data-lucide="eye" class="h-4 w-4"></i>
                    <span>Pratinjau Langsung</span>
                </div>
                <div class="rounded-2xl p-6 text-white transition-colors shadow-lg" :style="'background-color:' + primary">
                    <p class="text-xs font-semibold opacity-90" :style="'color:' + accent">Rental Car 39</p>
                    <h3 class="mt-2 text-2xl font-bold text-white" :style="'font-family:' + displayFont + ', sans-serif'">
                        Your Journey, Our Priority.
                    </h3>
                    <p class="mt-2 text-sm text-white/85" :style="'font-family:' + bodyFont + ', sans-serif'">
                        Contoh tampilan teks paragraf dengan kombinasi warna dan font pilihan Anda.
                    </p>
                    <div class="mt-5 flex gap-2">
                        <span class="rounded-full bg-white px-4 py-2 text-xs font-bold shadow-xs" :style="'color:' + primary">
                            Jelajahi Armada
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
