@props(['items'])

<section class="py-16 sm:py-20 lg:py-24 bg-white dark:bg-[#0D1526]">
    <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
        <div class="reveal">
            <x-section-heading
                align="center"
                eyebrow="Mengapa RC 39"
                title="Dirancang untuk Perjalanan yang Lebih Tenang"
                subtitle="Kombinasi armada terawat, layanan fleksibel, dan komunikasi langsung yang cepat tanpa proses rumit."
            />
        </div>

        <div class="reveal-stagger mt-12 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6">
            @foreach ($items as $index => $item)
                @php
                    $bentoSpan = match ($index) {
                        0, 1 => 'lg:col-span-3',
                        default => 'lg:col-span-2',
                    };
                @endphp
                <div class="{{ $bentoSpan }} rounded-[24px] border border-[#E3E9F0] bg-[#F6F8FC] p-6 sm:p-7 transition-all duration-300 hover:-translate-y-1 hover:border-[#0B2A5B]/25 hover:bg-white hover:shadow-xl hover:shadow-[#0B2A5B]/6 dark:border-[#293B52] dark:bg-[#121E30] dark:hover:border-[#416BA8]/50">
                    <h3 class="font-display text-xl font-bold text-[#0F1D32] dark:text-[#F5F7FB]">
                        {{ $item['title'] }}
                    </h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-[#526071] dark:text-[#A8B5C7]">
                        {{ $item['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
