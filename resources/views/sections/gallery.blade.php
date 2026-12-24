@props(['gallery'])

@php
    $galleryItems = collect($gallery)->values()->map(fn (array $item) => [
        'image' => asset($item['image']),
        'title' => $item['title'] ?? '',
        'category' => $item['category'] ?? 'Galeri',
        'alt' => $item['alt'] ?? ($item['title'] ?? 'Galeri RC 39'),
    ])->all();
@endphp

@if (count($galleryItems) > 0)
    <section
        x-data="{
            open: false,
            active: 0,
            current: 0,
            paused: false,
            timer: null,
            touchStartX: 0,
            items: @js($galleryItems),
            init() {
                this.startAutoPlay();
            },
            startAutoPlay() {
                this.stopAutoPlay();
                if (this.items.length <= 1) return;
                this.timer = setInterval(() => {
                    if (!this.paused && !this.open) {
                        this.nextSlide();
                    }
                }, 4000);
            },
            stopAutoPlay() {
                if (this.timer) {
                    clearInterval(this.timer);
                    this.timer = null;
                }
            },
            nextSlide() {
                this.current = (this.current + 1) % this.items.length;
            },
            prevSlide() {
                this.current = (this.current - 1 + this.items.length) % this.items.length;
            },
            goToSlide(index) {
                this.current = index;
                this.startAutoPlay();
            },
            cardStyle(index) {
                const len = this.items.length;
                const offset = (index - this.current + len) % len;
                if (offset === 0) {
                    return 'transform: translateX(0px) scale(1); opacity: 1; z-index: 30;';
                }
                if (offset === 1) {
                    return 'transform: translateX(26px) scale(0.94); opacity: 0.88; z-index: 20;';
                }
                if (offset === 2 && len > 2) {
                    return 'transform: translateX(50px) scale(0.88); opacity: 0.62; z-index: 10;';
                }
                if (offset === len - 1 && len > 3) {
                    return 'transform: translateX(-32px) scale(0.96); opacity: 0; z-index: 5; pointer-events: none;';
                }
                return 'transform: translateX(64px) scale(0.84); opacity: 0; z-index: 0; pointer-events: none;';
            },
            onTouchStart(e) {
                this.touchStartX = e.changedTouches[0].screenX;
                this.paused = true;
            },
            onTouchEnd(e) {
                const diff = e.changedTouches[0].screenX - this.touchStartX;
                if (diff < -40) this.nextSlide();
                if (diff > 40) this.prevSlide();
                this.paused = false;
                this.startAutoPlay();
            },
            openAt(index) {
                this.active = index;
                this.open = true;
                document.body.style.overflow = 'hidden';
            },
            close() {
                this.open = false;
                document.body.style.overflow = '';
            },
            prev() {
                this.active = (this.active - 1 + this.items.length) % this.items.length;
            },
            next() {
                this.active = (this.active + 1) % this.items.length;
            }
        }"
        @keydown.escape.window="if (open) close()"
        @keydown.arrow-left.window="if (open) prev()"
        @keydown.arrow-right.window="if (open) next()"
        class="overflow-hidden py-16 sm:py-20 lg:py-24 bg-[#F7F9FC] dark:bg-[#0B1220]"
    >
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <!-- Header + Controls -->
            <div class="reveal flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <x-section-heading
                    align="left"
                    eyebrow="Galeri"
                    title="Dokumentasi Armada &amp; Kabin"
                    subtitle="Tampilan nyata eksterior dan interior kendaraan yang disiapkan untuk perjalanan Anda."
                />

                <div class="flex items-center gap-2.5 self-start md:self-auto">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#E3E9F0] bg-white px-3.5 py-2 text-xs font-semibold tabular-nums text-[#526071] dark:border-[#293B52] dark:bg-[#121E30] dark:text-[#A8B5C7]">
                        <span class="h-2 w-2 rounded-full" :class="paused ? 'bg-amber-400' : 'bg-[#25D366] animate-pulse'"></span>
                        <span x-text="(current + 1) + ' / ' + items.length"></span>
                    </span>
                    <button
                        type="button"
                        @click="prevSlide(); startAutoPlay();"
                        aria-label="Slide sebelumnya"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#E3E9F0] bg-white text-[#0F1D32] shadow-sm transition-all hover:border-[#0B2A5B] hover:bg-[#0B2A5B] hover:text-white dark:border-[#293B52] dark:bg-[#121E30] dark:text-white dark:hover:bg-[#416BA8]"
                    >
                        <i data-lucide="chevron-left" class="h-4 w-4"></i>
                    </button>
                    <button
                        type="button"
                        @click="nextSlide(); startAutoPlay();"
                        aria-label="Slide berikutnya"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#E3E9F0] bg-white text-[#0F1D32] shadow-sm transition-all hover:border-[#0B2A5B] hover:bg-[#0B2A5B] hover:text-white dark:border-[#293B52] dark:bg-[#121E30] dark:text-white dark:hover:bg-[#416BA8]"
                    >
                        <i data-lucide="chevron-right" class="h-4 w-4"></i>
                    </button>
                </div>
            </div>

            <!-- Stacked Card Deck + Side Thumbnail Queue -->
            <div
                @mouseenter="paused = true"
                @mouseleave="paused = false"
                class="reveal mt-10 grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-10"
            >
                <!-- Stacked Card Deck (Left / Main) -->
                <div
                    @touchstart.passive="onTouchStart($event)"
                    @touchend.passive="onTouchEnd($event)"
                    class="relative lg:col-span-7 pr-6 sm:pr-12"
                >
                    <div class="relative aspect-[16/10] w-full">
                        <template x-for="(item, index) in items" :key="index">
                            <div
                                :style="cardStyle(index)"
                                @click="index === current ? openAt(index) : goToSlide(index)"
                                class="group absolute inset-0 cursor-pointer overflow-hidden rounded-[24px] border border-[#E3E9F0] bg-[#EEF2F7] shadow-xl shadow-[#0B2A5B]/15 transition-all duration-700 ease-out dark:border-[#293B52] dark:bg-[#121E30] dark:shadow-black/50"
                            >
                                <img
                                    :src="item.image"
                                    :alt="item.alt"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                >
                                <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 bg-gradient-to-t from-[#080E1A]/90 via-[#080E1A]/40 to-transparent p-5 pt-16 sm:p-6">
                                    <div>
                                        <span class="inline-block rounded-full bg-white/15 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-[#DCE8F7] backdrop-blur-md" x-text="item.category"></span>
                                        <p class="mt-2 font-display text-base font-bold text-white sm:text-xl" x-text="item.title"></p>
                                    </div>
                                    <span
                                        x-show="index === current"
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/20 text-white backdrop-blur-md transition-colors group-hover:bg-white group-hover:text-[#0B2A5B]"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8"/><line x1="21" x2="16.65" y1="21" y2="16.65"/><line x1="11" x2="11" y1="8" y2="14"/><line x1="8" x2="14" y1="11" y2="11"/>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Side Queue / Horizontal Scroll Strip -->
                <div class="lg:col-span-5 flex flex-row gap-3 overflow-x-auto pb-2 lg:flex-col lg:overflow-x-visible lg:pb-0">
                    <template x-for="(item, index) in items" :key="'thumb-' + index">
                        <button
                            type="button"
                            @click="goToSlide(index)"
                            :class="current === index
                                ? 'border-[#0B2A5B] bg-white shadow-md dark:border-[#A9C5EB] dark:bg-[#121E30]'
                                : 'border-[#E3E9F0] bg-white/60 opacity-75 hover:opacity-100 dark:border-[#293B52] dark:bg-[#121E30]/50'"
                            class="group flex min-w-[220px] shrink-0 items-center gap-3.5 rounded-[18px] border p-2.5 text-left transition-all duration-300 lg:min-w-0"
                        >
                            <img
                                :src="item.image"
                                :alt="item.alt"
                                class="h-14 w-20 shrink-0 rounded-xl object-cover bg-[#EEF2F7] dark:bg-[#1A2A40]"
                            >
                            <div class="min-w-0 flex-1">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#0B2A5B] dark:text-[#A9C5EB]" x-text="item.category"></p>
                                <p class="mt-0.5 truncate font-display text-xs font-bold text-[#0F1D32] sm:text-sm dark:text-white" x-text="item.title"></p>
                            </div>
                            <span
                                class="hidden sm:inline-flex h-2 w-2 shrink-0 rounded-full transition-all"
                                :class="current === index ? 'bg-[#0B2A5B] scale-125 dark:bg-[#A9C5EB]' : 'bg-[#CBD5E1] dark:bg-[#293B52]'"
                            ></span>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <!-- Lightbox Modal -->
        <div
            x-show="open"
            x-transition.opacity
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-label="Galeri Foto Kendaraan"
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#0B1220]/90 p-4 backdrop-blur-sm"
            @click.self="close()"
        >
            <div class="relative w-full max-w-4xl rounded-[20px] border border-white/15 bg-[#121E30] p-4 sm:p-6 shadow-2xl">
                <div class="flex items-center justify-between gap-4 pb-4">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#A9C5EB]" x-text="items[active]?.category"></p>
                        <h3 class="text-base sm:text-lg font-bold text-white" x-text="items[active]?.title"></h3>
                    </div>
                    <button
                        type="button"
                        @click="close()"
                        aria-label="Tutup galeri"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-[10px] bg-white/10 text-white transition-colors hover:bg-white/20"
                    >
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>

                <div class="relative overflow-hidden rounded-[14px] bg-[#0B1220]">
                    <img
                        :src="items[active]?.image"
                        :alt="items[active]?.alt || items[active]?.title"
                        class="w-full max-h-[65vh] object-contain"
                    >
                </div>

                <div class="mt-4 flex items-center justify-between">
                    <button
                        type="button"
                        @click="prev()"
                        aria-label="Foto sebelumnya"
                        class="inline-flex items-center gap-2 rounded-[10px] bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white transition-colors hover:bg-white/20"
                    >
                        <i data-lucide="chevron-left" class="h-4 w-4"></i>
                        <span>Sebelumnya</span>
                    </button>
                    <span class="text-xs font-medium tabular-nums text-[#AAB7C8]" x-text="(active + 1) + ' / ' + items.length"></span>
                    <button
                        type="button"
                        @click="next()"
                        aria-label="Foto berikutnya"
                        class="inline-flex items-center gap-2 rounded-[10px] bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white transition-colors hover:bg-white/20"
                    >
                        <span>Berikutnya</span>
                        <i data-lucide="chevron-right" class="h-4 w-4"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>
@endif
