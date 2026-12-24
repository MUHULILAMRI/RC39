@props(['services'])

<section class="py-16 sm:py-20 lg:py-24 bg-[#F6F8FC] dark:bg-[#080E1A]">
    <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
        <div class="reveal">
            <x-section-heading
                align="left"
                eyebrow="Layanan Kami"
                title="Fleksibel Sesuai Rencana Perjalanan"
                subtitle="Pilih skema layanan yang paling sesuai dengan kenyamanan dan kebutuhan mobilitas Anda."
            />
        </div>

        <div class="reveal-stagger mt-12 grid grid-cols-1 gap-6 md:grid-cols-2">
            @foreach ($services as $service)
                <div class="group relative flex flex-col justify-between rounded-[26px] border border-[#E3E9F0] bg-white p-7 sm:p-10 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#0B2A5B]/25 hover:shadow-[0_20px_45px_-15px_rgba(11,42,91,0.12)] dark:border-[#293B52] dark:bg-[#121E30] dark:hover:border-[#A9C5EB]/30 dark:hover:shadow-black/40">
                    <div>
                        <div class="mb-5 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EEF2F7] text-[#0B2A5B] dark:bg-[#1A2A40] dark:text-[#A9C5EB]">
                            <i data-lucide="{{ $service['icon'] ?? 'car' }}" class="h-5 w-5"></i>
                        </div>

                        <h3 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-[#0F1D32] dark:text-[#F5F7FB]">
                            {{ $service['title'] }}
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed sm:text-base text-[#526071] dark:text-[#A8B5C7]">
                            {{ $service['description'] }}
                        </p>

                        <ul class="mt-6 space-y-2.5 pt-5 border-t border-[#E3E9F0] text-sm text-[#526071] dark:border-[#293B52] dark:text-[#A8B5C7]">
                            @foreach ($service['highlights'] as $highlight)
                                <li class="flex items-start gap-2.5">
                                    <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-[#0B2A5B] dark:text-[#A9C5EB]"></i>
                                    <span>{{ $highlight }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-8">
                        <a
                            href="{{ route('fleet', ['service' => $service['slug']]) }}"
                            class="inline-flex items-center gap-2 rounded-full bg-[#0B2A5B] px-6 py-3 text-sm font-semibold text-white transition-all duration-200 hover:bg-[#153D78] active:scale-[0.98] dark:bg-[#416BA8] dark:hover:bg-[#537EC0]"
                        >
                            <span>Lihat Armada {{ $service['short_label'] }}</span>
                            <i data-lucide="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
