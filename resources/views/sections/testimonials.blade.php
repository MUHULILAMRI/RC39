@props(['testimonials' => []])

@if (count($testimonials) > 0)
    <section class="py-16 sm:py-20 lg:py-24 bg-white dark:bg-[#121E30]/50">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <div class="reveal">
                <x-section-heading
                    eyebrow="Testimoni"
                    title="Pengalaman Pelanggan RC 39"
                    subtitle="Ulasan dari pelanggan yang telah menggunakan layanan Rental Car 39."
                />
            </div>

            <div class="reveal-stagger mt-12 grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($testimonials as $testimonial)
                    <div class="rounded-[20px] border border-[#E3E9F0] bg-[#F7F9FC] p-6 dark:border-[#293B52] dark:bg-[#121E30]">
                        <p class="text-sm leading-relaxed text-[#5D6B7C] dark:text-[#AAB7C8]">
                            "{{ $testimonial['review'] }}"
                        </p>
                        <div class="mt-4 flex items-center gap-3">
                            <div>
                                <p class="text-sm font-bold text-[#14243A] dark:text-[#F5F7FB]">{{ $testimonial['name'] }}</p>
                                @if (!empty($testimonial['rating']))
                                    <p class="text-xs text-[#0B2A5B] dark:text-[#A9C5EB]">Rating: {{ $testimonial['rating'] }}/5</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
