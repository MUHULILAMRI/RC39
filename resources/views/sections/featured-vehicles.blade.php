@props(['vehicles'])

@if ($vehicles->isNotEmpty())
    <section class="py-16 sm:py-20 lg:py-24 bg-white dark:bg-[#121E30]/50">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <div class="reveal flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <x-section-heading
                    align="left"
                    eyebrow="Armada Unggulan"
                    title="Pilihan Kendaraan Terbaik untuk Perjalanan Anda"
                    subtitle="Unit bersih, terawat, dan siap digunakan dengan pilihan layanan lepas kunci maupun dengan sopir."
                />
                <a
                    href="{{ route('fleet') }}"
                    class="inline-flex shrink-0 items-center gap-2 self-start md:self-auto rounded-[12px] border border-[#E3E9F0] bg-[#F7F9FC] px-5 py-3 text-sm font-semibold text-[#14243A] transition-colors hover:bg-[#EEF2F7] dark:border-[#293B52] dark:bg-[#1A2A40] dark:text-[#F5F7FB] dark:hover:bg-[#233754]"
                >
                    <span>Lihat Semua Armada</span>
                </a>
            </div>

            <div class="reveal-stagger mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($vehicles as $vehicle)
                    <x-vehicle-card :vehicle="$vehicle" />
                @endforeach
            </div>
        </div>
    </section>
@endif
