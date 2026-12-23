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

        <div class="reveal mt-12 grid grid-cols-1 gap-6 md:grid-cols-2">
            @foreach ($services as $index => $service)
                @php $isDarkCard = $index === 1; @endphp
                <div class="relative overflow-hidden flex flex-col justify-between rounded-[28px] p-7 sm:p-10 transition-all duration-300 hover:-translate-y-1 {{ $isDarkCard
                    ? 'bg-gradient-to-br from-[#0B2A5B] via-[#12366E] to-[#0B1220] text-white shadow-2xl shadow-[#0B2A5B]/20'
                    : 'border border-[#E3E9F0] bg-white shadow-sm hover:shadow-xl hover:shadow-[#0B2A5B]/8 dark:border-[#293B52] dark:bg-[#121E30]' }}">
                    <div>
                        <h3 class="font-display text-2xl sm:text-3xl font-bold tracking-tight {{ $isDarkCard ? 'text-white' : 'text-[#0F1D32] dark:text-[#F5F7FB]' }}">
                            {{ $service['title'] }}
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed sm:text-base {{ $isDarkCard ? 'text-[#DCE8F7]/90' : 'text-[#526071] dark:text-[#A8B5C7]' }}">
                            {{ $service['description'] }}
                        </p>

                        <ul class="mt-6 space-y-2.5 pt-5 border-t text-sm {{ $isDarkCard ? 'border-white/15 text-[#DCE8F7]' : 'border-[#E3E9F0] text-[#526071] dark:border-[#293B52] dark:text-[#A8B5C7]' }}">
                            @foreach ($service['highlights'] as $highlight)
                                <li>{{ $highlight }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-8">
                        <a
                            href="{{ route('fleet', ['service' => $service['slug']]) }}"
                            class="inline-flex items-center rounded-full px-6 py-3 text-sm font-semibold transition-all duration-200 {{ $isDarkCard
                                ? 'bg-white text-[#0B2A5B] hover:bg-[#DCE8F7]'
                                : 'bg-[#0B2A5B] text-white hover:bg-[#153D78] dark:bg-[#416BA8] dark:hover:bg-[#537EC0]' }}"
                        >
                            Lihat Armada {{ $service['short_label'] }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
