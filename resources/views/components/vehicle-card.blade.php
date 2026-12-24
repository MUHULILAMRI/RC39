@props(['vehicle'])

@php
    $serviceLabels = collect($vehicle['services'] ?? [])->map(fn ($s) => match ($s) {
        'lepas-kunci' => 'Lepas Kunci',
        'dengan-sopir' => 'Dengan Sopir',
        default => $s,
    })->implode(' / ');
@endphp

<article class="group flex flex-col overflow-hidden rounded-[26px] border border-[#E3E9F0]/90 bg-white/95 p-2.5 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1.5 hover:border-[#0B2A5B]/20 hover:shadow-[0_20px_45px_-15px_rgba(11,42,91,0.16)] dark:border-[#293B52] dark:bg-[#121E30]/95 dark:hover:border-[#A9C5EB]/30 dark:hover:shadow-[0_20px_45px_-15px_rgba(0,0,0,0.55)]">
    <!-- Vehicle Photography -->
    <a href="{{ route('vehicle.detail', $vehicle['slug']) }}" class="relative block aspect-[16/10] overflow-hidden rounded-[20px] bg-[#EEF2F7] dark:bg-[#1A2A40]">
        <img
            src="{{ asset($vehicle['image']) }}"
            alt="{{ $vehicle['name'] }} {{ $vehicle['category'] }} {{ $vehicle['year'] }}"
            width="800"
            height="500"
            loading="lazy"
            class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.06]"
        >
        <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/45 via-black/10 to-transparent pointer-events-none"></div>
        <div class="absolute top-3 left-3">
            <span class="glass-panel inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold text-[#0B2A5B] dark:text-[#F5F7FB]">
                {{ $vehicle['category'] }}
            </span>
        </div>
        <div class="absolute top-3 right-3">
            <span class="glass-dark inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium tabular-nums text-white">
                {{ $vehicle['year'] }}
            </span>
        </div>
    </a>

    <!-- Card Body -->
    <div class="flex flex-1 flex-col px-3 pt-4 pb-2.5">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#526071]/80 dark:text-[#A8B5C7]/80">
            {{ $vehicle['brand'] }}
        </p>

        <h3 class="mt-0.5 font-display text-xl font-bold tracking-tight text-[#0F1D32] dark:text-[#F5F7FB]">
            <a href="{{ route('vehicle.detail', $vehicle['slug']) }}" class="hover:text-[#0B2A5B] dark:hover:text-[#A9C5EB] transition-colors">
                {{ $vehicle['name'] }}
            </a>
        </h3>

        <!-- Clean Spec Pills -->
        <div class="mt-3.5 flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-[#526071] dark:text-[#A8B5C7]">
            <span class="inline-flex items-center gap-1 rounded-full bg-[#F6F8FC] px-2.5 py-1 border border-[#E3E9F0]/80 dark:bg-[#080E1A]/70 dark:border-[#293B52]">
                <i data-lucide="users" class="h-3 w-3 text-[#0B2A5B] dark:text-[#A9C5EB]"></i>
                <span class="tabular-nums">{{ $vehicle['capacity'] }} Kursi</span>
            </span>
            <span class="inline-flex items-center gap-1 rounded-full bg-[#F6F8FC] px-2.5 py-1 border border-[#E3E9F0]/80 dark:bg-[#080E1A]/70 dark:border-[#293B52]">
                <i data-lucide="gauge" class="h-3 w-3 text-[#0B2A5B] dark:text-[#A9C5EB]"></i>
                <span>{{ $vehicle['transmission'] }}</span>
            </span>
            <span class="inline-flex items-center gap-1 rounded-full bg-[#F6F8FC] px-2.5 py-1 border border-[#E3E9F0]/80 dark:bg-[#080E1A]/70 dark:border-[#293B52]">
                <i data-lucide="fuel" class="h-3 w-3 text-[#0B2A5B] dark:text-[#A9C5EB]"></i>
                <span>{{ $vehicle['fuel'] }}</span>
            </span>
        </div>

        <!-- Service & Action -->
        <div class="mt-auto pt-4 flex items-center justify-between gap-3 border-t border-[#E3E9F0]/70 dark:border-[#293B52]/70 mt-4">
            <div>
                <p class="text-[11px] font-medium text-[#526071] dark:text-[#A8B5C7]">Layanan</p>
                <p class="font-display text-sm font-bold text-[#0B2A5B] dark:text-[#F5F7FB]">
                    {{ $serviceLabels ?: 'Tersedia' }}
                </p>
            </div>
            <a
                href="{{ route('vehicle.detail', $vehicle['slug']) }}"
                aria-label="Lihat detail {{ $vehicle['name'] }}"
                class="inline-flex h-10 items-center justify-center gap-1.5 rounded-full bg-[#0B2A5B] px-5 text-xs font-semibold text-white transition-all duration-200 hover:bg-[#153D78] active:scale-[0.97] group-hover:shadow-md dark:bg-[#416BA8] dark:hover:bg-[#537EC0]"
            >
                <span>Detail</span>
                <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-0.5"></i>
            </a>
        </div>
    </div>
</article>
