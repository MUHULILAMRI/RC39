<button
    type="button"
    x-data="{ dark: window.rc39Theme ? window.rc39Theme.isDark() : false }"
    x-init="window.addEventListener('rc39-theme-changed', e => dark = e.detail.dark)"
    @click="window.rc39Theme.toggle()"
    :aria-label="dark ? 'Aktifkan Light Mode' : 'Aktifkan Dark Mode'"
    :title="dark ? 'Aktifkan Light Mode' : 'Aktifkan Dark Mode'"
    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#E3E9F0] bg-white/90 text-[#0F1D32] transition-colors duration-200 hover:bg-[#EEF2F7] focus:outline-none focus:ring-2 focus:ring-[#0B2A5B]/30 dark:border-white/15 dark:bg-white/10 dark:text-[#F5F7FB] dark:hover:bg-white/20 dark:focus:ring-[#A9C5EB]/40"
>
    <span x-show="!dark" class="inline-flex items-center justify-center">
        <i data-lucide="moon" class="h-4 w-4"></i>
    </span>
    <span x-show="dark" x-cloak class="inline-flex items-center justify-center">
        <i data-lucide="sun" class="h-4 w-4"></i>
    </span>
</button>
