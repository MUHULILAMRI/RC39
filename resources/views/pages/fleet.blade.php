@extends('layouts.app')

@section('title', 'Daftar Armada | Rental Car 39 (RC 39)')
@section('description', 'Jelajahi katalog lengkap armada Rental Car 39 mulai dari City Car, MPV, SUV, Family Car, hingga Premium untuk lepas kunci atau dengan sopir.')

@php
    $fleetBreadcrumb = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Armada', 'item' => route('fleet')],
        ],
    ];
@endphp

@push('structured-data')
    <script type="application/ld+json">{!! json_encode($fleetBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <section class="py-12 sm:py-16 lg:py-20 bg-[#F7F9FC] dark:bg-[#0B1220]">
        <div
            x-data="{
                q: @js($filters['q']),
                category: @js($filters['category']),
                service: @js($filters['service']),
                sort: @js($filters['sort']),
                vehicles: @js($allVehicles->values()),
                get filtered() {
                    const needle = this.q.trim().toLowerCase();
                    let list = this.vehicles.filter(v => {
                        if (needle && !(
                            v.name.toLowerCase().includes(needle) ||
                            v.brand.toLowerCase().includes(needle) ||
                            v.category.toLowerCase().includes(needle)
                        )) return false;

                        if (this.category !== 'all' && v.category !== this.category) return false;
                        if (this.service !== 'all' && !(v.services || []).includes(this.service)) return false;

                        return true;
                    });

                    if (this.sort === 'year-desc') {
                        list.sort((a, b) => Number(b.year) - Number(a.year));
                    } else if (this.sort === 'capacity-desc') {
                        list.sort((a, b) => Number(b.capacity) - Number(a.capacity));
                    } else {
                        list.sort((a, b) => a.name.localeCompare(b.name, 'id'));
                    }
                    return list;
                },
                resetFilters() {
                    this.q = '';
                    this.category = 'all';
                    this.service = 'all';
                    this.sort = 'name-asc';
                    this.syncUrl();
                },
                syncUrl() {
                    const params = new URLSearchParams();
                    if (this.q.trim()) params.set('q', this.q.trim());
                    if (this.category !== 'all') params.set('category', this.category);
                    if (this.service !== 'all') params.set('service', this.service);
                    if (this.sort !== 'name-asc') params.set('sort', this.sort);
                    const qs = params.toString();
                    const url = window.location.pathname + (qs ? '?' + qs : '');
                    window.history.replaceState({}, '', url);
                },
                formatServices(services) {
                    const map = { 'lepas-kunci': 'Lepas Kunci', 'dengan-sopir': 'Dengan Sopir' };
                    return (services || []).map(s => map[s] || s).join(' & ') || 'Tersedia';
                }
            }"
            x-effect="syncUrl(); $nextTick(() => window.renderLucideIcons && window.renderLucideIcons())"
            class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8"
        >
            <!-- Page Header -->
            <div class="max-w-2xl">
                <span class="inline-flex items-center rounded-full bg-[#DCE8F7] px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-[#0B2A5B] dark:bg-[#1A2A40] dark:text-[#A9C5EB]">
                    Katalog Armada
                </span>
                <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-[#14243A] sm:text-4xl dark:text-[#F5F7FB]">
                    Pilihan Kendaraan Rental Car 39
                </h1>
                <p class="mt-3 text-base text-[#5D6B7C] dark:text-[#AAB7C8]">
                    Cari dan filter armada berdasarkan kategori atau jenis layanan yang sesuai dengan kebutuhan perjalanan Anda.
                </p>
            </div>

            <!-- Category Pills -->
            <div class="mt-8 flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    @click="category = 'all'"
                    :class="category === 'all'
                        ? 'bg-[#0B2A5B] text-white border-[#0B2A5B] dark:bg-[#416BA8] dark:border-[#416BA8]'
                        : 'bg-white text-[#5D6B7C] border-[#E3E9F0] hover:bg-[#EEF2F7] dark:bg-[#121E30] dark:text-[#AAB7C8] dark:border-[#293B52] dark:hover:bg-[#1A2A40]'"
                    class="rounded-full border px-4 py-2 text-xs font-semibold transition-colors"
                >
                    Semua Kategori
                </button>
                @foreach ($categories as $cat)
                    <button
                        type="button"
                        @click="category = @js($cat)"
                        :class="category === @js($cat)
                            ? 'bg-[#0B2A5B] text-white border-[#0B2A5B] dark:bg-[#416BA8] dark:border-[#416BA8]'
                            : 'bg-white text-[#5D6B7C] border-[#E3E9F0] hover:bg-[#EEF2F7] dark:bg-[#121E30] dark:text-[#AAB7C8] dark:border-[#293B52] dark:hover:bg-[#1A2A40]'"
                        class="rounded-full border px-4 py-2 text-xs font-semibold transition-colors"
                    >
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            <!-- Search, Filter & Sort Controls -->
            <form method="GET" action="{{ route('fleet') }}" @submit.prevent class="mt-6 rounded-[20px] border border-[#E3E9F0] bg-white p-4 sm:p-5 shadow-sm dark:border-[#293B52] dark:bg-[#121E30]">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-12">
                    <!-- Search -->
                    <div class="lg:col-span-5">
                        <label for="fleet-search" class="sr-only">Cari kendaraan</label>
                        <div class="relative">
                            <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-[#5D6B7C] dark:text-[#AAB7C8]"></i>
                            <input
                                id="fleet-search"
                                name="q"
                                type="search"
                                x-model="q"
                                placeholder="Cari nama, merek, atau kategori..."
                                class="w-full rounded-[12px] border border-[#E3E9F0] bg-[#F7F9FC] py-2.5 pl-10 pr-4 text-sm text-[#14243A] placeholder:text-[#5D6B7C] focus:border-[#0B2A5B] focus:outline-none focus:ring-2 focus:ring-[#0B2A5B]/20 dark:border-[#293B52] dark:bg-[#0B1220] dark:text-[#F5F7FB] dark:placeholder:text-[#AAB7C8]"
                            >
                        </div>
                    </div>

                    <!-- Service Filter -->
                    <div class="lg:col-span-4">
                        <label for="fleet-service" class="sr-only">Jenis layanan</label>
                        <select
                            id="fleet-service"
                            name="service"
                            x-model="service"
                            class="w-full rounded-[12px] border border-[#E3E9F0] bg-[#F7F9FC] px-3.5 py-2.5 text-sm text-[#14243A] focus:border-[#0B2A5B] focus:outline-none focus:ring-2 focus:ring-[#0B2A5B]/20 dark:border-[#293B52] dark:bg-[#0B1220] dark:text-[#F5F7FB]"
                        >
                            <option value="all">Semua Layanan</option>
                            @foreach ($services as $svc)
                                <option value="{{ $svc['slug'] }}">{{ $svc['title'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sort -->
                    <div class="lg:col-span-3">
                        <label for="fleet-sort" class="sr-only">Urutkan</label>
                        <select
                            id="fleet-sort"
                            name="sort"
                            x-model="sort"
                            class="w-full rounded-[12px] border border-[#E3E9F0] bg-[#F7F9FC] px-3.5 py-2.5 text-sm text-[#14243A] focus:border-[#0B2A5B] focus:outline-none focus:ring-2 focus:ring-[#0B2A5B]/20 dark:border-[#293B52] dark:bg-[#0B1220] dark:text-[#F5F7FB]"
                        >
                            <option value="name-asc">Nama A–Z</option>
                            <option value="year-desc">Tahun Terbaru</option>
                            <option value="capacity-desc">Kapasitas Terbesar</option>
                        </select>
                    </div>
                </div>
            </form>

            <!-- Results Count -->
            <div class="mt-6 flex items-center justify-between text-sm text-[#5D6B7C] dark:text-[#AAB7C8]">
                <p>
                    Menampilkan <span class="font-semibold text-[#14243A] dark:text-[#F5F7FB]" x-text="filtered.length"></span> kendaraan
                </p>
                <button
                    type="button"
                    x-show="q !== '' || category !== 'all' || service !== 'all' || sort !== 'name-asc'"
                    x-cloak
                    @click="resetFilters()"
                    class="text-xs font-semibold text-[#0B2A5B] hover:underline dark:text-[#A9C5EB]"
                >
                    Reset Filter
                </button>
            </div>

            <!-- Vehicle Grid (Alpine Reactive) -->
            <div x-show="filtered.length > 0" class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                <template x-for="vehicle in filtered" :key="vehicle.slug">
                    <article class="group flex flex-col overflow-hidden rounded-[24px] border border-[#E3E9F0]/90 bg-white p-2.5 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-[#0B2A5B]/10 dark:border-[#293B52] dark:bg-[#121E30] dark:hover:shadow-black/40">
                        <a :href="'/armada/' + vehicle.slug" class="relative block aspect-[16/10] overflow-hidden rounded-[18px] bg-[#EEF2F7] dark:bg-[#1A2A40]">
                            <img
                                :src="(vehicle.image || '').startsWith('http') ? vehicle.image : '/' + vehicle.image"
                                :alt="vehicle.name + ' ' + vehicle.category + ' ' + vehicle.year"
                                width="800"
                                height="500"
                                loading="lazy"
                                class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04]"
                            >
                            <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/40 to-transparent pointer-events-none"></div>
                            <div class="absolute top-3 left-3">
                                <span class="glass-panel inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold text-[#0B2A5B] dark:text-[#F5F7FB]" x-text="vehicle.category"></span>
                            </div>
                            <div class="absolute top-3 right-3">
                                <span class="glass-dark inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium text-white" x-text="vehicle.year"></span>
                            </div>
                        </a>

                        <div class="flex flex-1 flex-col px-3 pt-4 pb-3">
                            <p class="text-xs font-medium text-[#526071] dark:text-[#A8B5C7]" x-text="vehicle.brand"></p>

                            <h2 class="mt-0.5 font-display text-xl font-bold tracking-tight text-[#0F1D32] dark:text-[#F5F7FB]">
                                <a :href="'/armada/' + vehicle.slug" class="hover:text-[#0B2A5B] dark:hover:text-[#A9C5EB] transition-colors" x-text="vehicle.name"></a>
                            </h2>

                            <div class="mt-3 grid grid-cols-3 gap-2 border-y border-[#E3E9F0] py-2.5 text-xs text-[#526071] dark:border-[#293B52] dark:text-[#A8B5C7]">
                                <span x-text="vehicle.capacity + ' Kursi'"></span>
                                <span x-text="vehicle.transmission"></span>
                                <span x-text="vehicle.fuel"></span>
                            </div>

                            <div class="mt-auto pt-4 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-medium text-[#526071] dark:text-[#A8B5C7]">Layanan</p>
                                    <p class="font-display text-sm font-bold text-[#0B2A5B] dark:text-[#F5F7FB]" x-text="formatServices(vehicle.services)"></p>
                                </div>
                                <a
                                    :href="'/armada/' + vehicle.slug"
                                    class="inline-flex h-10 items-center justify-center rounded-full bg-[#0B2A5B] px-5 text-xs font-semibold text-white transition-all duration-200 hover:bg-[#153D78] group-hover:shadow-md dark:bg-[#416BA8] dark:hover:bg-[#537EC0]"
                                >
                                    Detail
                                </a>
                            </div>
                        </div>
                    </article>
                </template>
            </div>

            <!-- Empty State -->
            <div x-show="filtered.length === 0" x-cloak class="mt-12 rounded-[24px] border border-[#E3E9F0] bg-white px-6 py-16 text-center dark:border-[#293B52] dark:bg-[#121E30]">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#EEF2F7] text-[#0B2A5B] dark:bg-[#1A2A40] dark:text-[#A9C5EB]">
                    <i data-lucide="car" class="h-7 w-7"></i>
                </div>
                <h2 class="mt-4 text-lg font-bold text-[#14243A] dark:text-[#F5F7FB]">
                    Maaf, kendaraan yang Anda cari belum tersedia.
                </h2>
                <p class="mt-2 text-sm text-[#5D6B7C] dark:text-[#AAB7C8]">
                    Coba ubah kata kunci pencarian atau hapus filter yang sedang aktif.
                </p>
                <button
                    type="button"
                    @click="resetFilters()"
                    class="mt-6 inline-flex items-center gap-2 rounded-[12px] bg-[#0B2A5B] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#153D78] dark:bg-[#416BA8] dark:hover:bg-[#537EC0]"
                >
                    <span>Hapus Filter</span>
                </button>
            </div>

            <!-- No-JS Server Fallback -->
            <noscript>
                <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @forelse ($vehicles as $vehicle)
                        <x-vehicle-card :vehicle="$vehicle" />
                    @empty
                        <p class="col-span-full text-center text-sm">Maaf, kendaraan yang Anda cari belum tersedia.</p>
                    @endforelse
                </div>
            </noscript>
        </div>
    </section>
@endsection
