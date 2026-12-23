@php
    $waUrl = \App\Support\VehicleCatalog::whatsappUrl('Halo RC 39, saya ingin menanyakan ketersediaan dan informasi sewa kendaraan.');
@endphp

<div class="fixed bottom-5 right-5 z-40">
    <a
        href="{{ $waUrl }}"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Hubungi Rental Car 39 via WhatsApp"
        class="group inline-flex items-center gap-2.5 rounded-full bg-[#16A36A] px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-[#16A36A]/30 transition-all duration-200 hover:scale-105 hover:bg-[#138A59] focus:outline-none focus:ring-2 focus:ring-[#16A36A]/50"
    >
        <x-whatsapp-icon class="h-5 w-5" />
        <span class="hidden sm:inline">Chat WhatsApp</span>
    </a>
</div>
