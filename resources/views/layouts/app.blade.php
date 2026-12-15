<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('e-Sistem Kelas Pengajian Al-Quran') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            colors: { brand: { DEFAULT: '#059669', dark: '#047857', border: '#d1fae5', mint: '#ecfdf5' } },
            fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'], arabic: ['Amiri', 'serif'] },
            boxShadow: { mosque: '0 4px 20px rgba(5, 150, 105, 0.15)' }
        } } }
    </script>
    @livewireStyles
</head>
@php
    $u = auth()->user();
    $groups = \App\Support\Menu::for($u);
    $role = \App\Support\Menu::roleOf($u);
    $roleLabels = ['admin' => 'Admin', 'pic' => 'PIC', 'ib' => 'IB (Pengesah Pembayaran)', 'teacher' => 'Guru', 'student' => 'Pelajar'];
    $hasLogo = file_exists(public_path('images/logo.png'));
@endphp
<body class="bg-gradient-to-br from-emerald-50 to-teal-100 font-sans text-slate-900" x-data="{ open: window.innerWidth >= 1024, userMenu: false }">
<div class="flex h-screen overflow-hidden print:block print:h-auto print:overflow-visible">

    {{-- Sidebar --}}
    <aside :class="open ? 'w-64' : 'w-16'" class="relative flex shrink-0 flex-col print:hidden bg-emerald-700 text-white transition-all duration-300">
        <div class="flex items-center gap-3 border-b border-emerald-600 bg-emerald-800/80 p-3" :class="open ? 'justify-between' : 'flex-col'">
            <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
                @if ($hasLogo)
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-auto shrink-0 object-contain">
                @else
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white/15 text-lg font-bold">eQ</span>
                @endif
                <span x-show="open" class="min-w-0">
                    <span class="block truncate text-sm font-bold">e-Quran</span>
                    <span class="block truncate text-xs opacity-80">Masjid Negeri Sultan Ahmad 1</span>
                </span>
            </a>
            <button type="button" @click="open = ! open" class="rounded-md p-1 hover:bg-white/10" aria-label="Toggle sidebar">
                <span x-show="open"><x-icon name="x" /></span><span x-show="! open"><x-icon name="menu" /></span>
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto p-3">
            @foreach ($groups as $g)
                @php $active = collect($g['children'])->contains(fn ($c) => $c['ready'] && request()->routeIs($c['route'])); @endphp
                <div x-data="{ expanded: {{ $active || $g['key'] === 'dashboard' ? 'true' : 'false' }} }">
                    <button type="button" @click="open ? expanded = ! expanded : open = true" title="{{ __($g['label']) }}"
                            class="flex w-full items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold hover:bg-emerald-600">
                        <span class="flex min-w-0 items-center gap-3"><x-icon :name="$g['icon']" /><span x-show="open" class="truncate">{{ __($g['label']) }}</span></span>
                        <span x-show="open"><span x-show="expanded"><x-icon name="chevron-down" class="h-4 w-4" /></span><span x-show="! expanded"><x-icon name="chevron-right" class="h-4 w-4" /></span></span>
                    </button>
                    <ul x-show="open && expanded" x-cloak class="ml-4 mt-1 space-y-1 border-l-2 border-white/20 pl-3">
                        @foreach ($g['children'] as $c)
                            <li>
                                @if ($c['ready'])
                                    <a href="{{ route($c['route']) }}"
                                       class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs($c['route']) ? 'bg-emerald-50 text-emerald-700 shadow-sm' : 'hover:bg-emerald-600' }}">
                                        <x-icon :name="$c['icon']" class="h-4 w-4 shrink-0" /><span class="truncate">{{ __($c['label']) }}</span>
                                    </a>
                                @else
                                    <span class="flex cursor-not-allowed items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium opacity-50" title="{{ __('Akan datang') }}">
                                        <x-icon :name="$c['icon']" class="h-4 w-4 shrink-0" /><span class="truncate">{{ __($c['label']) }}</span>
                                    </span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>
    </aside>

    {{-- Main --}}
    <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
        <header class="border-b border-gray-200 bg-white shadow-sm print:hidden">
            <div class="flex items-center justify-between px-4 py-3 md:px-6">
                <h1 class="text-lg font-semibold text-black md:text-2xl">e-Quran</h1>
                <div class="flex items-center gap-4 md:gap-6">
                    <button type="button" @click="open = ! open" class="rounded-md p-2 hover:bg-gray-100" aria-label="Menu"><x-icon name="menu" /></button>
                    <a href="{{ route('notifications') }}" class="relative rounded-md p-2 hover:bg-gray-100" title="{{ __('Notifikasi') }}">
                        <x-icon name="bell" />
                        @if (($unread = \App\Models\UserNotification::where('user_id', $u->id)->whereNull('read_at')->count()) > 0)
                            <span class="absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-600 px-1 text-xs font-bold text-white">{{ $unread > 99 ? '99+' : $unread }}</span>
                        @endif
                    </a>
                    <span class="text-sm">
                        <a href="{{ route('locale', 'ms') }}" class="{{ app()->getLocale() === 'ms' ? 'font-bold text-emerald-700' : 'text-slate-500' }}">BM</a>
                        <span class="text-slate-300">|</span>
                        <a href="{{ route('locale', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'font-bold text-emerald-700' : 'text-slate-500' }}">EN</a>
                    </span>
                    <div class="relative" @click.outside="userMenu = false">
                        <button type="button" @click="userMenu = ! userMenu" class="flex items-center gap-3 hover:opacity-80">
                            <span class="hidden text-sm font-medium lg:block">{{ $roleLabels[$role] ?? $role }}</span>
                            <span class="relative">
                                <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-emerald-500 font-bold text-white shadow-md md:h-12 md:w-12">{{ mb_strtoupper(mb_substr($u->nama, 0, 1)) }}</span>
                                <span class="absolute bottom-0 right-0 h-3 w-3 rounded-full border-2 border-white bg-green-500"></span>
                            </span>
                        </button>
                        <div x-show="userMenu" x-cloak class="absolute right-0 top-full z-50 mt-2 w-64 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-xl">
                            <div class="border-b border-gray-200 bg-gray-50 p-4 text-center">
                                <p class="font-semibold">{{ $u->nama }}</p>
                                <p class="text-sm text-slate-500">{{ $roleLabels[$role] ?? $role }}</p>
                            </div>
                            <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-emerald-50"><x-icon name="user" class="h-4 w-4" />{{ __('Profil Saya') }}</a>
                            <a href="{{ route('password.change') }}" class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-emerald-50"><x-icon name="key" class="h-4 w-4" />{{ __('Tukar kata laluan') }}</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="flex w-full items-center gap-3 px-4 py-3 text-left text-sm text-red-600 hover:bg-red-50"><x-icon name="logout" class="h-4 w-4" />{{ __('Keluar') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        @if ($u->isPending())
            <div class="bg-amber-100 print:hidden px-6 py-2 text-center text-sm text-amber-900">{{ __('Akaun anda menunggu kelulusan admin. Akses anda terhad sehingga diluluskan.') }}</div>
        @endif
        @if (! $u->email)
            <div class="bg-sky-100 print:hidden px-6 py-2 text-center text-sm text-sky-900">
                {{ __('Sila tambah e-mel anda untuk pemulihan kata laluan.') }}
                <a href="{{ route('profile') }}" class="font-semibold underline">{{ __('Kemas kini profil') }}</a>
            </div>
        @endif

        <main class="flex-1 overflow-y-auto p-4 md:p-6 print:overflow-visible print:p-0">
            <div class="mx-auto max-w-7xl">
                @if (session('status'))
                    <div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</div>
                @endif
                {{ $slot }}
            </div>
        </main>
    </div>
</div>
@livewireScripts
</body>
</html>