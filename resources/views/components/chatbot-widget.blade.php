@php
    $brand = \App\Support\SiteContent::get('brand', config('rc39.brand'));
    $contact = \App\Support\SiteContent::get('contact', config('rc39.contact'));
    $services = \App\Support\SiteContent::get('services', config('rc39.services'));
    $whyChooseUs = \App\Support\SiteContent::get('why_choose_us', config('rc39.why_choose_us'));
    $about = \App\Support\SiteContent::get('about', config('rc39.about'));
    $faqs = \App\Support\SiteContent::get('faq', config('rc39.faq'));
    $categories = \App\Support\VehicleCatalog::categories();

    $waNumber = preg_replace('/\D+/', '', (string) ($contact['whatsapp'] ?? '6281234567890'));
    $directWaUrl = \App\Support\VehicleCatalog::whatsappUrl('Halo RC 39, saya ingin menanyakan ketersediaan dan informasi sewa kendaraan.');

    $vehiclesPayload = \App\Support\VehicleCatalog::all()->map(fn (array $v) => [
        'slug' => $v['slug'],
        'name' => $v['name'],
        'brand' => $v['brand'],
        'type' => $v['type'] ?? '',
        'category' => $v['category'],
        'year' => $v['year'],
        'capacity' => $v['capacity'],
        'transmission' => $v['transmission'],
        'fuel' => $v['fuel'],
        'luggage' => $v['luggage'] ?? '',
        'services' => $v['services'] ?? [],
        'short_description' => $v['short_description'] ?? '',
        'image' => asset($v['image']),
        'detail_url' => route('vehicle.detail', $v['slug']),
    ])->values()->all();

    $chatbotConfig = [
        'brandName' => $brand['name'] ?? 'Rental Car 39',
        'shortName' => $brand['short_name'] ?? 'RC 39',
        'tagline' => $brand['tagline'] ?? '',
        'brandDescription' => $brand['description'] ?? '',
        'waNumber' => $waNumber,
        'directWaUrl' => $directWaUrl,
        'fleetUrl' => route('fleet'),
        'aboutUrl' => route('about'),
        'contactUrl' => route('contact'),
        'address' => $contact['address'] ?? '',
        'phone' => $contact['phone'] ?? '',
        'email' => $contact['email'] ?? '',
        'operatingHours' => $contact['operating_hours'] ?? [],
        'services' => is_array($services) ? array_values($services) : [],
        'whyChooseUs' => is_array($whyChooseUs) ? array_values($whyChooseUs) : [],
        'about' => is_array($about) ? $about : [],
        'categories' => $categories,
        'vehicles' => $vehiclesPayload,
        'faqs' => is_array($faqs) ? array_values($faqs) : [],
    ];
@endphp

<div
    x-data="rc39Chatbot(@js($chatbotConfig))"
    x-init="init()"
    @keydown.escape.window="if (open) open = false"
    class="fixed bottom-5 right-5 z-40 flex flex-col items-end gap-3"
>
    <!-- Chat Window -->
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-180"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        role="dialog"
        aria-label="Asisten Virtual {{ $brand['short_name'] ?? 'RC 39' }}"
        class="flex h-[min(560px,calc(100dvh-6.5rem))] w-[min(390px,calc(100vw-2rem))] flex-col overflow-hidden rounded-[24px] border border-[#E3E9F0] bg-white shadow-2xl shadow-[#0B2A5B]/20 dark:border-[#293B52] dark:bg-[#0F1828] dark:shadow-black/60"
    >
        <!-- Header -->
        <div class="flex items-center justify-between gap-3 bg-[#0B2A5B] px-4 py-3.5 text-white dark:bg-[#121E30] dark:border-b dark:border-[#293B52]">
            <div class="flex items-center gap-3 min-w-0">
                <div class="relative shrink-0">
                    <img
                        src="{{ asset('images/logo-rc39.jpeg') }}"
                        alt="Logo {{ $brand['short_name'] ?? 'RC 39' }}"
                        class="h-10 w-10 rounded-full object-cover ring-2 ring-white/25"
                    >
                    <span class="absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full bg-[#25D366] ring-2 ring-[#0B2A5B] dark:ring-[#121E30]"></span>
                </div>
                <div class="min-w-0">
                    <p class="truncate font-display text-sm font-bold leading-tight">
                        Asisten {{ $brand['short_name'] ?? 'RC 39' }}
                    </p>
                    <p class="truncate text-[11px] text-[#DCE8F7]/85">
                        {{ $brand['tagline'] ?? 'Online • Info Armada & Reservasi' }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-1">
                <button
                    type="button"
                    @click="resetChat()"
                    title="Mulai ulang percakapan"
                    aria-label="Mulai ulang percakapan"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full text-white/80 transition-colors hover:bg-white/15 hover:text-white"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/>
                    </svg>
                </button>
                <button
                    type="button"
                    @click="open = false"
                    title="Tutup chat"
                    aria-label="Tutup chat"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full text-white/80 transition-colors hover:bg-white/15 hover:text-white"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Messages Area -->
        <div
            x-ref="messagesBox"
            class="flex-1 space-y-3.5 overflow-y-auto bg-[#F7F9FC] p-4 dark:bg-[#0B1220]"
        >
            <template x-for="msg in messages" :key="msg.id">
                <div :class="msg.sender === 'user' ? 'flex justify-end' : 'flex flex-col items-start gap-2'">
                    <!-- Text Bubble -->
                    <div
                        :class="msg.sender === 'user'
                            ? 'max-w-[85%] rounded-2xl rounded-br-sm bg-[#0B2A5B] px-3.5 py-2.5 text-[13px] leading-relaxed text-white shadow-sm dark:bg-[#416BA8]'
                            : 'max-w-[88%] rounded-2xl rounded-bl-sm border border-[#E3E9F0] bg-white px-3.5 py-2.5 text-[13px] leading-relaxed text-[#14243A] shadow-sm dark:border-[#293B52] dark:bg-[#121E30] dark:text-[#F5F7FB]'"
                    >
                        <p class="whitespace-pre-line" x-text="msg.text"></p>
                        <span
                            class="mt-1 block text-[10px]"
                            :class="msg.sender === 'user' ? 'text-right text-white/70' : 'text-[#526071]/70 dark:text-[#A8B5C7]/70'"
                            x-text="msg.time"
                        ></span>
                    </div>

                    <!-- In-Chat Vehicle Cards -->
                    <template x-if="msg.vehicles && msg.vehicles.length">
                        <div class="w-full space-y-2">
                            <template x-for="car in msg.vehicles" :key="car.slug">
                                <div class="flex items-center gap-3 rounded-2xl border border-[#E3E9F0] bg-white p-2.5 shadow-sm transition-colors hover:border-[#0B2A5B]/30 dark:border-[#293B52] dark:bg-[#121E30]">
                                    <img
                                        :src="car.image"
                                        :alt="car.name"
                                        class="h-16 w-20 shrink-0 rounded-xl object-cover bg-[#EEF2F7] dark:bg-[#1A2A40]"
                                    >
                                    <div class="min-w-0 flex-1">
                                        <span class="inline-block rounded-full bg-[#EEF2F7] px-2 py-0.5 text-[10px] font-semibold text-[#0B2A5B] dark:bg-[#1A2A40] dark:text-[#A9C5EB]" x-text="car.category"></span>
                                        <p class="mt-0.5 truncate font-display text-xs font-bold text-[#0F1D32] dark:text-white" x-text="car.name"></p>
                                        <p class="text-[11px] text-[#526071] dark:text-[#A8B5C7]" x-text="`${car.capacity} Kursi • ${car.transmission} • ${car.fuel}`"></p>
                                        <div class="mt-1.5 flex items-center gap-2">
                                            <a
                                                :href="car.detail_url"
                                                class="text-[11px] font-semibold text-[#0B2A5B] hover:underline dark:text-[#A9C5EB]"
                                            >
                                                Detail
                                            </a>
                                            <span class="text-[#CBD5E1] dark:text-[#293B52]">•</span>
                                            <button
                                                type="button"
                                                @click="startBookingForVehicle(car)"
                                                class="text-[11px] font-semibold text-[#16A36A] hover:underline"
                                            >
                                                Pesan Unit
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>

                    <!-- Booking Form Widget Inside Chat -->
                    <template x-if="msg.bookingForm">
                        <div class="w-full rounded-2xl border border-[#E3E9F0] bg-white p-3.5 shadow-sm dark:border-[#293B52] dark:bg-[#121E30]">
                            <p class="font-display text-xs font-bold text-[#0F1D32] dark:text-white">
                                Form Ringkas Reservasi
                            </p>
                            <div class="mt-2.5 space-y-2.5 text-xs">
                                <div>
                                    <label class="mb-1 block text-[11px] font-medium text-[#526071] dark:text-[#A8B5C7]">Pilihan Unit</label>
                                    <select
                                        x-model="booking.vehicle"
                                        class="w-full rounded-xl border border-[#E3E9F0] bg-[#F7F9FC] px-2.5 py-2 text-xs text-[#0F1D32] focus:border-[#0B2A5B] focus:outline-none dark:border-[#293B52] dark:bg-[#0B1220] dark:text-white"
                                    >
                                        <option value="Rekomendasi Tim RC 39">Minta Rekomendasi Tim RC 39</option>
                                        <template x-for="v in config.vehicles" :key="v.slug">
                                            <option :value="v.name" x-text="`${v.name} (${v.category})`"></option>
                                        </template>
                                    </select>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="mb-1 block text-[11px] font-medium text-[#526071] dark:text-[#A8B5C7]">Layanan</label>
                                        <select
                                            x-model="booking.service"
                                            class="w-full rounded-xl border border-[#E3E9F0] bg-[#F7F9FC] px-2.5 py-2 text-xs text-[#0F1D32] focus:border-[#0B2A5B] focus:outline-none dark:border-[#293B52] dark:bg-[#0B1220] dark:text-white"
                                        >
                                            <template x-for="srv in config.services" :key="srv.slug">
                                                <option :value="srv.short_label || srv.title" x-text="srv.short_label || srv.title"></option>
                                            </template>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[11px] font-medium text-[#526071] dark:text-[#A8B5C7]">Durasi (Hari)</label>
                                        <input
                                            type="number"
                                            min="1"
                                            max="60"
                                            x-model="booking.days"
                                            class="w-full rounded-xl border border-[#E3E9F0] bg-[#F7F9FC] px-2.5 py-2 text-xs text-[#0F1D32] focus:border-[#0B2A5B] focus:outline-none dark:border-[#293B52] dark:bg-[#0B1220] dark:text-white"
                                        >
                                    </div>
                                </div>
                                <div>
                                    <label class="mb-1 block text-[11px] font-medium text-[#526071] dark:text-[#A8B5C7]">Tanggal Mulai</label>
                                    <input
                                        type="date"
                                        x-model="booking.date"
                                        class="w-full rounded-xl border border-[#E3E9F0] bg-[#F7F9FC] px-2.5 py-2 text-xs text-[#0F1D32] focus:border-[#0B2A5B] focus:outline-none dark:border-[#293B52] dark:bg-[#0B1220] dark:text-white"
                                    >
                                </div>
                                <a
                                    :href="buildBookingWaUrl()"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#16A36A] px-3.5 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#138A59]"
                                >
                                    <x-whatsapp-icon class="h-4 w-4" />
                                    <span>Kirim ke WhatsApp</span>
                                </a>
                            </div>
                        </div>
                    </template>

                    <!-- Interactive Vehicle Recommender Form -->
                    <template x-if="msg.recommenderForm">
                        <div class="w-full rounded-2xl border border-[#E3E9F0] bg-white p-3.5 shadow-sm dark:border-[#293B52] dark:bg-[#121E30]">
                            <div class="flex items-center justify-between gap-2">
                                <p class="font-display text-xs font-bold text-[#0F1D32] dark:text-white">
                                    Pilih Kriteria Mobil Anda
                                </p>
                                <button
                                    type="button"
                                    x-show="hasActivePreferences()"
                                    @click="resetPreferences()"
                                    class="text-[11px] font-semibold text-[#0B2A5B] hover:underline dark:text-[#A9C5EB]"
                                >
                                    Reset
                                </button>
                            </div>
                            <div class="mt-3 space-y-3 text-[11px]">
                                <!-- Category -->
                                <div>
                                    <p class="mb-1.5 font-semibold text-[#526071] dark:text-[#A8B5C7]">Kategori</p>
                                    <div class="flex flex-wrap gap-1.5">
                                        <button
                                            type="button"
                                            @click="pref.category = 'all'"
                                            :class="pref.category === 'all' ? 'bg-[#0B2A5B] text-white border-[#0B2A5B] dark:bg-[#416BA8] dark:border-[#416BA8]' : 'bg-[#F7F9FC] text-[#14243A] border-[#E3E9F0] dark:bg-[#0B1220] dark:text-[#A8B5C7] dark:border-[#293B52]'"
                                            class="rounded-full border px-2.5 py-1 font-semibold transition-colors"
                                        >Semua</button>
                                        <template x-for="cat in config.categories" :key="'rec-cat-' + cat">
                                            <button
                                                type="button"
                                                @click="pref.category = (pref.category === cat ? 'all' : cat)"
                                                :class="pref.category === cat ? 'bg-[#0B2A5B] text-white border-[#0B2A5B] dark:bg-[#416BA8] dark:border-[#416BA8]' : 'bg-[#F7F9FC] text-[#14243A] border-[#E3E9F0] dark:bg-[#0B1220] dark:text-[#A8B5C7] dark:border-[#293B52]'"
                                                class="rounded-full border px-2.5 py-1 font-semibold transition-colors"
                                                x-text="cat"
                                            ></button>
                                        </template>
                                    </div>
                                </div>

                                <!-- Capacity -->
                                <div>
                                    <p class="mb-1.5 font-semibold text-[#526071] dark:text-[#A8B5C7]">Kapasitas Penumpang</p>
                                    <div class="flex flex-wrap gap-1.5">
                                        <button
                                            type="button"
                                            @click="pref.capacity = 'all'"
                                            :class="pref.capacity === 'all' ? 'bg-[#0B2A5B] text-white border-[#0B2A5B] dark:bg-[#416BA8] dark:border-[#416BA8]' : 'bg-[#F7F9FC] text-[#14243A] border-[#E3E9F0] dark:bg-[#0B1220] dark:text-[#A8B5C7] dark:border-[#293B52]'"
                                            class="rounded-full border px-2.5 py-1 font-semibold transition-colors"
                                        >Semua</button>
                                        <button
                                            type="button"
                                            @click="pref.capacity = (pref.capacity === 'compact' ? 'all' : 'compact')"
                                            :class="pref.capacity === 'compact' ? 'bg-[#0B2A5B] text-white border-[#0B2A5B] dark:bg-[#416BA8] dark:border-[#416BA8]' : 'bg-[#F7F9FC] text-[#14243A] border-[#E3E9F0] dark:bg-[#0B1220] dark:text-[#A8B5C7] dark:border-[#293B52]'"
                                            class="rounded-full border px-2.5 py-1 font-semibold transition-colors"
                                        >4–5 Kursi</button>
                                        <button
                                            type="button"
                                            @click="pref.capacity = (pref.capacity === 'family' ? 'all' : 'family')"
                                            :class="pref.capacity === 'family' ? 'bg-[#0B2A5B] text-white border-[#0B2A5B] dark:bg-[#416BA8] dark:border-[#416BA8]' : 'bg-[#F7F9FC] text-[#14243A] border-[#E3E9F0] dark:bg-[#0B1220] dark:text-[#A8B5C7] dark:border-[#293B52]'"
                                            class="rounded-full border px-2.5 py-1 font-semibold transition-colors"
                                        >6+ Kursi</button>
                                    </div>
                                </div>

                                <!-- Transmission -->
                                <div>
                                    <p class="mb-1.5 font-semibold text-[#526071] dark:text-[#A8B5C7]">Transmisi</p>
                                    <div class="flex flex-wrap gap-1.5">
                                        <button
                                            type="button"
                                            @click="pref.transmission = 'all'"
                                            :class="pref.transmission === 'all' ? 'bg-[#0B2A5B] text-white border-[#0B2A5B] dark:bg-[#416BA8] dark:border-[#416BA8]' : 'bg-[#F7F9FC] text-[#14243A] border-[#E3E9F0] dark:bg-[#0B1220] dark:text-[#A8B5C7] dark:border-[#293B52]'"
                                            class="rounded-full border px-2.5 py-1 font-semibold transition-colors"
                                        >Semua</button>
                                        <template x-for="tr in availableTransmissions()" :key="'rec-tr-' + tr">
                                            <button
                                                type="button"
                                                @click="pref.transmission = (pref.transmission === tr ? 'all' : tr)"
                                                :class="pref.transmission === tr ? 'bg-[#0B2A5B] text-white border-[#0B2A5B] dark:bg-[#416BA8] dark:border-[#416BA8]' : 'bg-[#F7F9FC] text-[#14243A] border-[#E3E9F0] dark:bg-[#0B1220] dark:text-[#A8B5C7] dark:border-[#293B52]'"
                                                class="rounded-full border px-2.5 py-1 font-semibold transition-colors"
                                                x-text="tr"
                                            ></button>
                                        </template>
                                    </div>
                                </div>

                                <!-- Service -->
                                <div>
                                    <p class="mb-1.5 font-semibold text-[#526071] dark:text-[#A8B5C7]">Layanan</p>
                                    <div class="flex flex-wrap gap-1.5">
                                        <button
                                            type="button"
                                            @click="pref.service = 'all'"
                                            :class="pref.service === 'all' ? 'bg-[#0B2A5B] text-white border-[#0B2A5B] dark:bg-[#416BA8] dark:border-[#416BA8]' : 'bg-[#F7F9FC] text-[#14243A] border-[#E3E9F0] dark:bg-[#0B1220] dark:text-[#A8B5C7] dark:border-[#293B52]'"
                                            class="rounded-full border px-2.5 py-1 font-semibold transition-colors"
                                        >Semua</button>
                                        <template x-for="srv in config.services" :key="'rec-srv-' + srv.slug">
                                            <button
                                                type="button"
                                                @click="pref.service = (pref.service === srv.slug ? 'all' : srv.slug)"
                                                :class="pref.service === srv.slug ? 'bg-[#0B2A5B] text-white border-[#0B2A5B] dark:bg-[#416BA8] dark:border-[#416BA8]' : 'bg-[#F7F9FC] text-[#14243A] border-[#E3E9F0] dark:bg-[#0B1220] dark:text-[#A8B5C7] dark:border-[#293B52]'"
                                                class="rounded-full border px-2.5 py-1 font-semibold transition-colors"
                                                x-text="srv.short_label || srv.title"
                                            ></button>
                                        </template>
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    @click="applyRecommendations()"
                                    class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-[#0B2A5B] px-3.5 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#153D78] dark:bg-[#416BA8] dark:hover:bg-[#537EC0]"
                                >
                                    <span x-text="`Tampilkan Rekomendasi (${filteredRecommendations().length} Unit)`"></span>
                                </button>
                            </div>
                        </div>
                    </template>

                    <!-- Action Links -->
                    <template x-if="msg.cta">
                        <a
                            :href="msg.cta.url"
                            :target="msg.cta.external ? '_blank' : '_self'"
                            :rel="msg.cta.external ? 'noopener noreferrer' : ''"
                            class="inline-flex items-center gap-1.5 rounded-full bg-[#16A36A] px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition-colors hover:bg-[#138A59]"
                        >
                            <x-whatsapp-icon class="h-3.5 w-3.5" />
                            <span x-text="msg.cta.label"></span>
                        </a>
                    </template>

                    <!-- Quick Reply Chips -->
                    <template x-if="msg.chips && msg.chips.length">
                        <div class="flex flex-wrap gap-1.5 pt-0.5">
                            <template x-for="chip in msg.chips" :key="chip">
                                <button
                                    type="button"
                                    @click="sendQuickReply(chip)"
                                    class="rounded-full border border-[#0B2A5B]/20 bg-white px-3 py-1.5 text-left text-[11px] font-semibold text-[#0B2A5B] transition-all hover:border-[#0B2A5B] hover:bg-[#0B2A5B] hover:text-white dark:border-[#A9C5EB]/25 dark:bg-[#121E30] dark:text-[#A9C5EB] dark:hover:bg-[#416BA8] dark:hover:text-white"
                                    x-text="chip"
                                ></button>
                            </template>
                        </div>
                    </template>
                </div>
            </template>

            <!-- Typing Indicator -->
            <div x-show="typing" x-cloak class="flex items-start">
                <div class="inline-flex items-center gap-1 rounded-2xl rounded-bl-sm border border-[#E3E9F0] bg-white px-3.5 py-2.5 shadow-sm dark:border-[#293B52] dark:bg-[#121E30]">
                    <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#0B2A5B]/60 dark:bg-[#A9C5EB]/70" style="animation-delay: 0ms"></span>
                    <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#0B2A5B]/60 dark:bg-[#A9C5EB]/70" style="animation-delay: 150ms"></span>
                    <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#0B2A5B]/60 dark:bg-[#A9C5EB]/70" style="animation-delay: 300ms"></span>
                </div>
            </div>
        </div>

        <!-- Input Bar -->
        <form
            @submit.prevent="handleSubmit()"
            class="border-t border-[#E3E9F0] bg-white p-3 dark:border-[#293B52] dark:bg-[#121E30]"
        >
            <div class="flex items-center gap-2">
                <input
                    type="text"
                    x-model="input"
                    placeholder="Tanya armada, layanan, atau FAQ..."
                    class="flex-1 rounded-full border border-[#E3E9F0] bg-[#F7F9FC] px-4 py-2 text-xs text-[#0F1D32] placeholder:text-[#526071]/70 focus:border-[#0B2A5B] focus:bg-white focus:outline-none dark:border-[#293B52] dark:bg-[#0B1220] dark:text-white dark:placeholder:text-[#A8B5C7]/60"
                >
                <button
                    type="submit"
                    aria-label="Kirim pesan"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#0B2A5B] text-white transition-all hover:bg-[#153D78] active:scale-95 disabled:opacity-40 dark:bg-[#416BA8] dark:hover:bg-[#537EC0]"
                    :disabled="!input.trim()"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>
                    </svg>
                </button>
            </div>
            <div class="mt-2 flex items-center justify-between px-1 text-[10px] text-[#526071] dark:text-[#A8B5C7]">
                <span>Asisten Otomatis {{ $brand['short_name'] ?? 'RC 39' }}</span>
                <a
                    href="{{ $directWaUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1 font-semibold text-[#16A36A] hover:underline"
                >
                    <x-whatsapp-icon class="h-3 w-3" />
                    <span>Hubungi Kami via WA</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Teaser Bubble -->
    <div
        x-show="!open && showTeaser"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="hidden sm:flex items-center gap-2 rounded-2xl border border-[#E3E9F0] bg-white px-3.5 py-2 text-xs font-medium text-[#0F1D32] shadow-lg dark:border-[#293B52] dark:bg-[#121E30] dark:text-[#F5F7FB]"
    >
        <button type="button" @click="toggleChat()" class="text-left hover:text-[#0B2A5B] dark:hover:text-[#A9C5EB]">
            Butuh informasi armada? Tanya Asisten {{ $brand['short_name'] ?? 'RC 39' }}
        </button>
        <button
            type="button"
            @click="dismissTeaser()"
            aria-label="Tutup sapaan"
            class="rounded-full p-0.5 text-[#526071] hover:bg-[#F7F9FC] dark:text-[#A8B5C7] dark:hover:bg-[#1A2A40]"
        >
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
            </svg>
        </button>
    </div>

    <!-- Floating Action Buttons -->
    <div class="flex items-center gap-2.5">
        <a
            href="{{ $directWaUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Hubungi {{ $brand['name'] ?? 'Rental Car 39' }} via WhatsApp"
            title="Chat WhatsApp Langsung"
            class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#16A36A] text-white shadow-lg shadow-[#16A36A]/30 transition-all duration-200 hover:scale-105 hover:bg-[#138A59] focus:outline-none focus:ring-2 focus:ring-[#16A36A]/50"
        >
            <x-whatsapp-icon class="h-5 w-5" />
        </a>

        <button
            type="button"
            @click="toggleChat()"
            :aria-expanded="open.toString()"
            aria-label="Buka Asisten Virtual {{ $brand['short_name'] ?? 'RC 39' }}"
            title="Asisten {{ $brand['short_name'] ?? 'RC 39' }}"
            class="group relative inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#0B2A5B] text-white shadow-lg shadow-[#0B2A5B]/30 transition-all duration-200 hover:scale-105 hover:bg-[#153D78] focus:outline-none focus:ring-2 focus:ring-[#0B2A5B]/50 dark:bg-[#416BA8] dark:hover:bg-[#537EC0]"
        >
            <img
                x-show="!open"
                src="{{ asset('images/logo-rc39.jpeg') }}"
                alt="Logo {{ $brand['short_name'] ?? 'RC 39' }}"
                class="h-12 w-12 rounded-full object-cover ring-2 ring-[#0B2A5B] dark:ring-[#416BA8]"
            >
            <svg x-show="open" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
            </svg>
            <span x-show="!open" class="absolute -top-0.5 -right-0.5 h-3 w-3 rounded-full border-2 border-white bg-[#25D366] dark:border-[#0B1220]"></span>
        </button>
    </div>
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('rc39Chatbot', (config) => ({
                    config,
                    open: false,
                    showTeaser: false,
                    typing: false,
                    input: '',
                    messages: [],
                    nextId: 1,
                    booking: {
                        vehicle: 'Rekomendasi Tim RC 39',
                        service: 'Lepas Kunci',
                        days: 1,
                        date: '',
                    },
                    pref: {
                        category: 'all',
                        capacity: 'all',
                        transmission: 'all',
                        service: 'all',
                    },

                    init() {
                        this.booking.date = new Date().toISOString().split('T')[0];
                        if (this.config.services.length > 0) {
                            this.booking.service = this.config.services[0].short_label || this.config.services[0].title;
                        }

                        if (!sessionStorage.getItem('rc39-teaser-dismissed')) {
                            setTimeout(() => {
                                if (!this.open) this.showTeaser = true;
                            }, 2500);
                        }

                        this.resetChat();
                    },

                    toggleChat() {
                        this.open = !this.open;
                        if (this.open) {
                            this.dismissTeaser();
                            this.scrollToBottom();
                        }
                    },

                    dismissTeaser() {
                        this.showTeaser = false;
                        sessionStorage.setItem('rc39-teaser-dismissed', '1');
                    },

                    nowTime() {
                        return new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                    },

                    defaultChips() {
                        const serviceChips = this.config.services
                            .slice(0, 2)
                            .map((s) => s.title);

                        return [
                            'Rekomendasi Mobil',
                            'Booking Cepat',
                            ...serviceChips,
                            'Daftar FAQ',
                            'Tentang & Keunggulan',
                            'Kontak & Jam Operasional',
                        ];
                    },

                    resetChat() {
                        this.messages = [
                            {
                                id: this.nextId++,
                                sender: 'bot',
                                time: this.nowTime(),
                                text: `Halo! Selamat datang di ${this.config.brandName} (${this.config.shortName}).\n${this.config.brandDescription}`,
                                chips: this.defaultChips(),
                            },
                        ];
                        this.scrollToBottom();
                    },

                    scrollToBottom() {
                        this.$nextTick(() => {
                            const box = this.$refs.messagesBox;
                            if (box) box.scrollTop = box.scrollHeight;
                        });
                    },

                    pushUser(text) {
                        this.messages.push({
                            id: this.nextId++,
                            sender: 'user',
                            time: this.nowTime(),
                            text,
                        });
                        this.scrollToBottom();
                    },

                    pushBot(payload) {
                        this.typing = true;
                        this.scrollToBottom();
                        setTimeout(() => {
                            this.typing = false;
                            this.messages.push({
                                id: this.nextId++,
                                sender: 'bot',
                                time: this.nowTime(),
                                ...payload,
                            });
                            this.scrollToBottom();
                        }, 340);
                    },

                    sendQuickReply(label) {
                        this.input = label;
                        this.handleSubmit();
                    },

                    startBookingForVehicle(car) {
                        this.booking.vehicle = car.name;
                        this.pushUser(`Saya ingin memesan ${car.name}`);
                        this.pushBot({
                            text: `Silakan lengkapi detail rencana perjalanan Anda untuk ${car.name}, lalu kirimkan ke tim ${this.config.shortName} melalui WhatsApp:`,
                            bookingForm: true,
                        });
                    },

                    availableTransmissions() {
                        return [...new Set(this.config.vehicles.map((v) => v.transmission).filter(Boolean))];
                    },

                    hasActivePreferences() {
                        return this.pref.category !== 'all'
                            || this.pref.capacity !== 'all'
                            || this.pref.transmission !== 'all'
                            || this.pref.service !== 'all';
                    },

                    resetPreferences() {
                        this.pref = {
                            category: 'all',
                            capacity: 'all',
                            transmission: 'all',
                            service: 'all',
                        };
                    },

                    filteredRecommendations() {
                        return this.config.vehicles.filter((v) => {
                            if (this.pref.category !== 'all' && v.category !== this.pref.category) return false;
                            if (this.pref.capacity === 'compact' && Number(v.capacity) > 5) return false;
                            if (this.pref.capacity === 'family' && Number(v.capacity) < 6) return false;
                            if (this.pref.transmission !== 'all' && v.transmission !== this.pref.transmission) return false;
                            if (this.pref.service !== 'all' && !(v.services || []).includes(this.pref.service)) return false;
                            return true;
                        });
                    },

                    applyRecommendations() {
                        const parts = [];
                        if (this.pref.category !== 'all') parts.push(this.pref.category);
                        if (this.pref.capacity === 'compact') parts.push('4–5 Kursi');
                        if (this.pref.capacity === 'family') parts.push('6+ Kursi');
                        if (this.pref.transmission !== 'all') parts.push(this.pref.transmission);
                        if (this.pref.service !== 'all') {
                            const srv = this.config.services.find((s) => s.slug === this.pref.service);
                            parts.push(srv ? (srv.short_label || srv.title) : this.pref.service);
                        }

                        const summary = parts.length ? parts.join(' • ') : 'Semua Kriteria';
                        this.pushUser(`Rekomendasi: ${summary}`);

                        const results = this.filteredRecommendations();
                        if (results.length > 0) {
                            this.pushBot({
                                text: `Ditemukan ${results.length} unit yang sesuai pilihan Anda (${summary}):`,
                                vehicles: results.slice(0, 5),
                                chips: ['Ubah Pilihan', 'Booking Cepat'],
                            });
                        } else {
                            this.pushBot({
                                text: `Belum ada unit yang cocok untuk kombinasi "${summary}". Silakan ubah kriteria pilihan Anda atau hubungi tim ${this.config.shortName} melalui WhatsApp.`,
                                chips: ['Ubah Pilihan', 'Lihat Armada'],
                                cta: {
                                    label: 'Konsultasi via WhatsApp',
                                    url: this.config.directWaUrl,
                                    external: true,
                                },
                            });
                        }
                    },

                    buildBookingWaUrl() {
                        const text = [
                            `Halo ${this.config.shortName}, saya ingin berkonsultasi dan melakukan reservasi kendaraan:`,
                            `- Unit: ${this.booking.vehicle}`,
                            `- Layanan: ${this.booking.service}`,
                            `- Tanggal Mulai: ${this.booking.date || 'Belum ditentukan'}`,
                            `- Durasi: ${this.booking.days || 1} hari`,
                            `Mohon informasi ketersediaan dan estimasi tarifnya. Terima kasih.`,
                        ].join('\n');

                        return `https://wa.me/${this.config.waNumber}?text=${encodeURIComponent(text)}`;
                    },

                    handleSubmit() {
                        const raw = this.input.trim();
                        if (!raw) return;
                        this.input = '';
                        this.pushUser(raw);
                        this.respondTo(raw);
                    },

                    respondTo(raw) {
                        const q = raw.toLowerCase();

                        // 1. Booking flow trigger
                        if (/(booking|pesan|order|reservasi)/.test(q)) {
                            this.pushBot({
                                text: `Silakan lengkapi detail rencana perjalanan Anda di bawah ini untuk langsung terhubung ke tim ${this.config.shortName} via WhatsApp:`,
                                bookingForm: true,
                            });
                            return;
                        }

                        // 2. Interactive Vehicle Recommender trigger
                        if (/(rekomendasi|ubah pilihan|pilihkan|pilih mobil|cari mobil|cocok)/.test(q)) {
                            this.pushBot({
                                text: 'Silakan pilih kriteria mobil yang Anda inginkan di bawah ini, lalu klik "Tampilkan Rekomendasi":',
                                recommenderForm: true,
                            });
                            return;
                        }

                        // 2. Exact or close FAQ match first (from SiteContent::get('faq'))
                        const exactFaq = this.config.faqs.find(
                            (f) => f.question.toLowerCase() === q
                        );
                        if (exactFaq) {
                            this.pushBot({
                                text: `${exactFaq.question}\n\n${exactFaq.answer}`,
                                chips: ['Lihat Armada', 'Booking Cepat', 'Daftar FAQ'],
                            });
                            return;
                        }

                        // 3. List all FAQs from SiteContent
                        if (/^(daftar faq|faq|pertanyaan umum|pertanyaan)$/.test(q)) {
                            const faqChips = this.config.faqs.map((f) => f.question);
                            this.pushBot({
                                text: 'Berikut pertanyaan yang sering diajukan seputar layanan kami. Pilih salah satu untuk melihat jawabannya:',
                                chips: faqChips.length ? faqChips : this.defaultChips(),
                            });
                            return;
                        }

                        // 4. Match Services dynamically from SiteContent::get('services')
                        const matchedService = this.config.services.find((s) => {
                            const title = (s.title || '').toLowerCase();
                            const label = (s.short_label || '').toLowerCase();
                            return q === title || q === label || (label && q.includes(label)) || (title && q.includes(title));
                        });
                        if (matchedService) {
                            const highlights = (matchedService.highlights || [])
                                .map((h) => `• ${h}`)
                                .join('\n');
                            this.pushBot({
                                text: `${matchedService.title}\n${matchedService.description}${highlights ? '\n\nKeunggulan:\n' + highlights : ''}`,
                                chips: ['Lihat Armada', 'Booking Cepat', 'Daftar FAQ'],
                            });
                            return;
                        }

                        // 5. About & Why Choose Us from SiteContent
                        if (/(tentang|keunggulan|profil|visi|misi|kenapa|why)/.test(q)) {
                            const whyList = this.config.whyChooseUs
                                .map((w) => `• ${w.title}: ${w.description}`)
                                .join('\n');
                            const intro = this.config.about?.intro || this.config.brandDescription;
                            const vision = this.config.about?.vision ? `\n\nVisi:\n${this.config.about.vision}` : '';
                            this.pushBot({
                                text: `${intro}${vision}${whyList ? '\n\nKeunggulan Kami:\n' + whyList : ''}`,
                                chips: ['Lihat Armada', 'Booking Cepat', 'Kontak & Jam Operasional'],
                            });
                            return;
                        }

                        // 6. Contact & Operating Hours from SiteContent
                        if (/(jam|buka|tutup|operasional|lokasi|alamat|maps|kantor|kontak|telepon|email)/.test(q)) {
                            const hours = (this.config.operatingHours || [])
                                .map((h) => `• ${h.day}: ${h.hours}`)
                                .join('\n');
                            this.pushBot({
                                text: `Kontak ${this.config.brandName}:\n• Alamat: ${this.config.address}\n• Telepon: ${this.config.phone}\n• Email: ${this.config.email}${hours ? '\n\nJam Operasional:\n' + hours : ''}`,
                                chips: ['Lihat Armada', 'Booking Cepat'],
                                cta: {
                                    label: 'Hubungi via WhatsApp',
                                    url: this.config.directWaUrl,
                                    external: true,
                                },
                            });
                            return;
                        }

                        // 7. Vehicle search by name, brand, category, transmission, capacity
                        const matchedCars = this.findMatchingVehicles(q);
                        if (matchedCars.length > 0 || /(lihat armada|rekomendasi|armada|mobil|unit|katalog)/.test(q)) {
                            const cars = matchedCars.length > 0 ? matchedCars.slice(0, 3) : this.config.vehicles.slice(0, 3);
                            const intro = matchedCars.length > 0
                                ? `Berikut unit yang sesuai dengan "${raw}":`
                                : `Berikut pilihan unit dari armada ${this.config.shortName} (kategori: ${this.config.categories.join(', ')}):`;

                            this.pushBot({
                                text: intro,
                                vehicles: cars,
                                chips: [...this.config.categories, 'Booking Cepat'],
                            });
                            return;
                        }

                        // 8. Greeting
                        if (/^(halo|hai|hi|hello|pagi|siang|sore|malam|assalamualaikum|permisi)/.test(q)) {
                            this.pushBot({
                                text: `Halo! ${this.config.brandName} siap membantu kebutuhan perjalanan Anda. Silakan pilih topik di bawah atau ketik nama kendaraan / pertanyaan Anda.`,
                                chips: this.defaultChips(),
                            });
                            return;
                        }

                        // 9. Keyword FAQ search from SiteContent::get('faq')
                        const faqMatch = this.findMatchingFaq(q);
                        if (faqMatch) {
                            this.pushBot({
                                text: `${faqMatch.question}\n\n${faqMatch.answer}`,
                                chips: ['Daftar FAQ', 'Lihat Armada', 'Booking Cepat'],
                            });
                            return;
                        }

                        // 10. Fallback
                        this.pushBot({
                            text: `Anda dapat memilih topik informasi di bawah ini atau menghubungi tim ${this.config.shortName} secara langsung melalui WhatsApp untuk informasi lebih lanjut.`,
                            chips: this.defaultChips(),
                            cta: {
                                label: 'Hubungi Kami via WhatsApp',
                                url: this.config.directWaUrl,
                                external: true,
                            },
                        });
                    },

                    findMatchingVehicles(q) {
                        const isFamily = /(keluarga|7 kursi|7 seater|rombongan)/.test(q);
                        const isMatic = /(matic|automatic)/.test(q);
                        const isManual = /(manual)/.test(q);

                        return this.config.vehicles.filter((v) => {
                            const hay = `${v.name} ${v.brand} ${v.type} ${v.category} ${v.transmission} ${v.short_description}`.toLowerCase();
                            if (hay.includes(q)) return true;

                            const words = q.split(/\s+/).filter((w) => w.length >= 3);
                            if (words.some((w) => hay.includes(w))) return true;

                            if (isFamily && Number(v.capacity) >= 7) return true;
                            if (isMatic && v.transmission.toLowerCase().includes('automatic')) return true;
                            if (isManual && v.transmission.toLowerCase().includes('manual')) return true;

                            return false;
                        });
                    },

                    findMatchingFaq(q) {
                        const keywords = q
                            .replace(/[^\w\s]/g, '')
                            .split(/\s+/)
                            .filter((w) => w.length >= 4);

                        if (keywords.length === 0) return null;

                        let best = null;
                        let bestScore = 0;

                        for (const item of this.config.faqs) {
                            const hay = `${item.question} ${item.answer}`.toLowerCase();
                            let score = 0;
                            for (const kw of keywords) {
                                if (hay.includes(kw)) score++;
                            }
                            if (score > bestScore) {
                                bestScore = score;
                                best = item;
                            }
                        }

                        return bestScore > 0 ? best : null;
                    },
                }));
            });
        </script>
    @endpush
@endonce
