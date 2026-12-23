@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'align' => 'center',
])

<div class="{{ $align === 'center' ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl text-left' }}">
    @if ($eyebrow)
        <p class="text-xs font-semibold uppercase tracking-widest text-[#0B2A5B] dark:text-[#A9C5EB]">
            {{ $eyebrow }}
        </p>
    @endif
    <h2 class="mt-2 font-display text-3xl font-bold tracking-tight text-[#0F1D32] sm:text-4xl lg:text-[42px] lg:leading-[1.15] dark:text-[#F5F7FB]">
        {{ $title }}
    </h2>
    @if ($subtitle)
        <p class="mt-3.5 text-base leading-relaxed text-[#526071] dark:text-[#A8B5C7]">
            {{ $subtitle }}
        </p>
    @endif
</div>
