<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login CMS — Rental Car 39</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ \App\Support\SiteContent::googleFontsUrl() }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#070C17] via-[#0B2A5B] to-[#080E1A] p-4 antialiased relative overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 -right-24 h-96 w-96 rounded-full bg-[#416BA8]/25 blur-3xl"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-[#A9C5EB]/15 blur-3xl"></div>

    <div class="relative w-full max-w-md rounded-[28px] border border-white/15 bg-white/95 p-8 shadow-2xl backdrop-blur-xl dark:bg-[#121E30]/95">
        <div class="flex items-center gap-3.5">
            <img
                src="{{ asset('images/logo-rc39.jpeg') }}"
                alt="Logo RC 39"
                width="48"
                height="48"
                class="h-12 w-12 rounded-2xl object-cover shadow-md ring-1 ring-black/5 dark:ring-white/15"
            >
            <div>
                <h1 class="font-display text-xl font-bold text-[#0F1D32] dark:text-white">RC 39 CMS</h1>
                <p class="text-xs text-[#526071] dark:text-[#A8B5C7]">Masuk untuk mengelola konten, armada &amp; tema</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs font-medium text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-[#0F1D32] dark:text-[#F5F7FB]">Email</label>
                <div class="relative mt-1.5">
                    <i data-lucide="mail" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-[#526071]"></i>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="admin@rentalcar39.com"
                        class="w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] pl-10 pr-4 py-2.5 text-sm text-[#0F1D32] focus:border-[#0B2A5B] focus:outline-none focus:ring-2 focus:ring-[#0B2A5B]/20 dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white"
                    >
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-[#0F1D32] dark:text-[#F5F7FB]">Password</label>
                <div class="relative mt-1.5">
                    <i data-lucide="lock" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-[#526071]"></i>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        placeholder="••••••••"
                        class="w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] pl-10 pr-4 py-2.5 text-sm text-[#0F1D32] focus:border-[#0B2A5B] focus:outline-none focus:ring-2 focus:ring-[#0B2A5B]/20 dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white"
                    >
                </div>
            </div>

            <label class="flex items-center gap-2 text-xs text-[#526071] dark:text-[#A8B5C7]">
                <input type="checkbox" name="remember" class="rounded border-[#E3E9F0] text-[#0B2A5B]">
                <span>Ingat sesi saya</span>
            </label>

            <button
                type="submit"
                class="flex w-full items-center justify-center gap-2 rounded-full bg-[#0B2A5B] px-6 py-3 text-sm font-semibold text-white shadow-md transition-all hover:bg-[#153D78]"
            >
                <span>Masuk ke CMS</span>
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-xs font-medium text-[#526071] hover:text-[#0B2A5B] dark:text-[#A8B5C7]">
                &larr; Kembali ke Website
            </a>
        </div>
    </div>
</body>
</html>
