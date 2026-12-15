<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('e-Sistem Kelas Pengajian Al-Quran') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            colors: { brand: { DEFAULT: '#059669', dark: '#047857', border: '#d1fae5', mint: '#ecfdf5' } },
            fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] }
        } } }
    </script>
    @livewireStyles
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-50 to-cyan-50 font-sans text-slate-900">
    <div class="absolute right-4 top-4 text-sm">
        <a href="{{ route('locale', 'ms') }}" class="{{ app()->getLocale() === 'ms' ? 'font-bold text-brand' : 'text-slate-500' }}">BM</a>
        <span class="text-slate-400">|</span>
        <a href="{{ route('locale', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'font-bold text-brand' : 'text-slate-500' }}">EN</a>
    </div>
    <main class="mx-auto flex min-h-screen max-w-xl flex-col justify-center px-4 py-8">
        <div class="rounded-2xl bg-white p-8 shadow-xl">
            <div class="mb-6 text-center">
                @if (file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mx-auto mb-3 h-16">
                @endif
                <h1 class="text-2xl font-bold text-brand-dark">e-Quran</h1>
                <p class="text-sm text-slate-500">Masjid Negeri Sultan Ahmad 1</p>
            </div>
            @if (session('status'))
                <div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</div>
            @endif
            {{ $slot }}
        </div>
    </main>
    @livewireScripts
</body>
</html>