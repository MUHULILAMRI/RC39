@props(['gallery'])

@if (count($gallery) > 0)
    <section
        x-data="{
            open: false,
            active: 0,
            items: @js(array_values($gallery)),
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
        class="py-16 sm:py-20 lg:py-24 bg-[#F7F9FC] dark:bg-[#0B1220]"
    >
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <div class="reveal">
                <x-section-heading
                    align="left"
                    eyebrow="Galeri"
                    title="Dokumentasi Armada &amp; Kabin"
                    subtitle="Tampilan nyata eksterior dan interior kendaraan yang disiapkan untuk perjalanan Anda."
                />
            </div>

            <!-- Asymmetric Editorial Bento Grid -->
            <div class="reveal mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:auto-rows-[210px]">
                @foreach ($gallery as $index => $item)
                    @php
                        $spanClass = match ($index) {
                            0 => 'sm:col-span-2 lg:col-span-2 lg:row-span-2',
                            3 => 'lg:col-span-2',
                            default => '',
                        };
                    @endphp
                    <button
                        type="button"
                        @click="openAt({{ $index }})"
                        class="group relative overflow-hidden rounded-[18px] bg-[#EEF2F7] text-left focus:outline-none focus:ring-2 focus:ring-[#0B2A5B]/40 dark:bg-[#121E30] {{ $spanClass }} {{ $index === 0 ? 'aspect-[16/10] lg:aspect-auto' : 'aspect-[16/10] lg:aspect-auto' }}"
                    >
                        <img
                            src="{{ asset($item['image']) }}"
                            alt="{{ $item['alt'] ?? $item['title'] }}"
                            width="800"
                            height="500"
                            loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.04]"
                        >
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#0B1220]/85 via-[#0B1220]/35 to-transparent p-4 pt-12 flex items-end justify-between gap-3">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#A9C5EB]">
                                    {{ $item['category'] }}
                                </p>
                                <p class="mt-0.5 text-sm font-semibold text-white">
                                    {{ $item['title'] }}
                                </p>
                            </div>
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/15 text-white backdrop-blur-md transition-colors group-hover:bg-white group-hover:text-[#0B2A5B]">
                                <i data-lucide="zoom-in" class="h-4 w-4"></i>
                            </span>
                        </div>
                    </button>
                @endforeach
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
                        :src="'/' + items[active]?.image"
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
