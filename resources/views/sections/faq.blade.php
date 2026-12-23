@props(['faqs'])

<section class="py-16 sm:py-20 lg:py-24 bg-white dark:bg-[#0D1526]">
    <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
        <div class="reveal grid grid-cols-1 gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-section-heading
                    align="left"
                    eyebrow="FAQ"
                    title="Pertanyaan yang Sering Diajukan"
                    subtitle="Informasi singkat mengenai layanan lepas kunci, sopir, pilihan armada, dan cara menghubungi RC 39."
                />
                <div class="mt-6">
                    <a
                        href="{{ \App\Support\VehicleCatalog::whatsappUrl('Halo RC 39, saya memiliki pertanyaan mengenai layanan rental mobil.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-full bg-[#F1F5F9] px-5 py-2.5 text-sm font-semibold text-[#0B2A5B] transition-colors hover:bg-[#DCE8F7] dark:bg-[#1A2A40] dark:text-[#A9C5EB] dark:hover:bg-[#243854]"
                    >
                        <x-whatsapp-icon class="h-4 w-4 text-[#25D366]" />
                        <span>Tanyakan via WhatsApp</span>
                    </a>
                </div>
            </div>

            <div x-data="{ openIndex: 0 }" class="lg:col-span-7 space-y-3">
                @foreach ($faqs as $index => $faq)
                    <div class="overflow-hidden rounded-[20px] border border-[#E3E9F0] bg-[#F6F8FC] transition-colors dark:border-[#293B52] dark:bg-[#121E30]">
                        <button
                            type="button"
                            @click="openIndex = openIndex === {{ $index }} ? null : {{ $index }}"
                            :aria-expanded="(openIndex === {{ $index }}).toString()"
                            class="flex w-full items-center justify-between gap-4 px-6 py-4.5 text-left focus:outline-none"
                        >
                            <span class="font-display text-base font-bold text-[#0F1D32] dark:text-[#F5F7FB]">
                                {{ $faq['question'] }}
                            </span>
                            <span
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-[#0B2A5B] shadow-xs transition-transform duration-200 dark:bg-[#1A2A40] dark:text-[#A9C5EB]"
                                :class="openIndex === {{ $index }} ? 'rotate-180' : ''"
                            >
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </button>
                        <div
                            x-show="openIndex === {{ $index }}"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-cloak
                            class="px-6 pb-5 text-sm leading-relaxed text-[#526071] dark:text-[#A8B5C7]"
                        >
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
