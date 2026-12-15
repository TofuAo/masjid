@php
    $pill = [
        'green' => 'bg-emerald-100 text-emerald-800', 'amber' => 'bg-amber-100 text-amber-800',
        'red' => 'bg-red-100 text-red-700', 'blue' => 'bg-blue-100 text-blue-700',
    ];
    $statusColour = fn ($s) => match ($s) {
        'Hadir', 'aktif' => 'green', 'Tidak Hadir', 'ditolak' => 'red', 'menunggu', 'Lewat', 'Sakit', 'Cuti' => 'amber', default => 'blue',
    };
    $card = 'rounded-xl border border-emerald-100 bg-white p-5 shadow-mosque';
    $th = 'px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600';
    $stat = fn ($from, $to) => "rounded-xl bg-gradient-to-br {$from} {$to} p-5 text-white shadow-lg";
@endphp
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold">{{ __('Selamat datang') }}, {{ $user->nama }}!</h2>
        <p class="text-slate-500">
            @switch($role)
                @case('pending') {{ __('Akaun anda menunggu kelulusan admin.') }} @break
                @case('admin') {{ __('Ringkasan sistem dan tindakan yang perlu dibuat.') }} @break
                @case('teacher') {{ __('Urus kelas, kehadiran dan prestasi pelajar anda.') }} @break
                @case('student') {{ __('Ringkasan pembelajaran dan aktiviti akaun anda.') }} @break
                @default {{ __('Ringkasan tugas anda.') }}
            @endswitch
        </p>
    </div>

    @if ($role === 'pending')
        <div class="{{ $card }}">
            <p>{{ __('Setelah diluluskan, anda akan dapat melihat kelas, kehadiran, yuran dan keputusan anda.') }}</p>
            <p class="mt-2 text-sm text-slate-500">{{ __('Sementara itu, anda boleh mengemas kini profil anda.') }}</p>
            <a href="{{ route('profile') }}" class="mt-4 inline-block rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">{{ __('Profil Saya') }}</a>
        </div>
    @else
        {{-- Daily Quran quote --}}
        <div class="rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-800 p-6 text-white shadow-lg">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="font-semibold">{{ __('Ayat Al-Quran Hari Ini') }}</h3>
                <button wire:click="newAyah" class="rounded-lg bg-white/15 px-3 py-1 text-sm hover:bg-white/25">{{ __('Ayat lain') }}</button>
            </div>
            @if ($quote)
                <p dir="rtl" class="font-arabic text-3xl leading-loose">{{ $quote['arabic'] }}</p>
                <p class="mt-3 text-emerald-50">{{ app()->getLocale() === 'en' ? ($quote['en'] ?? $quote['ms']) : ($quote['ms'] ?? $quote['en']) }}</p>
                <p class="mt-2 text-sm text-emerald-100">{{ $quote['surahEn'] }} ({{ $quote['surahNo'] }}:{{ $quote['ayah'] }})</p>
            @else
                <p class="text-emerald-100">{{ __('Ayat tidak dapat dimuatkan. Semak sambungan internet.') }}</p>
            @endif
        </div>

        {{-- Quick actions --}}
        <div class="{{ $card }}">
            <h3 class="mb-4 text-lg font-semibold">{{ __('Tindakan Pantas') }}</h3>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($actions as $a)
                    @if (\Illuminate\Support\Facades\Route::has($a['route']))
                        <a href="{{ route($a['route']) }}" class="flex items-center gap-3 rounded-xl p-4 text-white shadow transition {{ $a['colour'] }}">
                            <x-icon :name="$a['icon']" /><span class="text-sm font-medium">{{ __($a['label']) }}</span>
                        </a>
                    @else
                        <span class="flex cursor-not-allowed items-center gap-3 rounded-xl p-4 text-white opacity-40 {{ explode(' ', $a['colour'])[0] }}" title="{{ __('Akan datang') }}">
                            <x-icon :name="$a['icon']" /><span class="text-sm font-medium">{{ __($a['label']) }}</span>
                        </span>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Role statistics --}}
        @if ($role === 'admin')
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="{{ $stat('from-blue-500', 'to-blue-600') }}"><p class="text-sm text-blue-100">{{ __('Jumlah Pelajar') }}</p><p class="mt-1 text-3xl font-bold">{{ $d['totalStudents'] }}</p><p class="text-xs text-blue-100">{{ $d['activeStudents'] }} {{ __('aktif') }}</p></div>
                <div class="{{ $stat('from-green-500', 'to-green-600') }}"><p class="text-sm text-green-100">{{ __('Jumlah Guru') }}</p><p class="mt-1 text-3xl font-bold">{{ $d['totalTeachers'] }}</p><p class="text-xs text-green-100">{{ $d['activeTeachers'] }} {{ __('aktif') }}</p></div>
                <div class="{{ $stat('from-purple-500', 'to-purple-600') }}"><p class="text-sm text-purple-100">{{ __('Jumlah Kelas') }}</p><p class="mt-1 text-3xl font-bold">{{ $d['totalClasses'] }}</p></div>
                <div class="{{ $stat('from-orange-500', 'to-orange-600') }}"><p class="text-sm text-orange-100">{{ __('Kehadiran Hari Ini') }}</p><p class="mt-1 text-3xl font-bold">{{ $d['todayAttendance'] !== null ? $d['todayAttendance'].'%' : '-' }}</p></div>
            </div>
            @if ($d['pending'] > 0)
                <a href="{{ route('registrations') }}" class="block rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900 hover:bg-amber-100">
                    {{ $d['pending'] }} {{ __('pendaftaran baru menunggu kelulusan.') }} <span class="font-semibold underline">{{ __('Lihat') }}</span>
                </a>
            @endif
        @elseif ($role === 'teacher')
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="{{ $stat('from-green-500', 'to-green-600') }}"><p class="text-sm text-green-100">{{ __('Kelas Saya') }}</p><p class="mt-1 text-3xl font-bold">{{ $d['myClasses'] }}</p></div>
                <div class="{{ $stat('from-blue-500', 'to-blue-600') }}"><p class="text-sm text-blue-100">{{ __('Jumlah pelajar') }}</p><p class="mt-1 text-3xl font-bold">{{ $d['students'] }}</p></div>
                <div class="{{ $stat('from-purple-500', 'to-purple-600') }}"><p class="text-sm text-purple-100">{{ __('Kehadiran Kelas Hari Ini') }}</p><p class="mt-1 text-3xl font-bold">{{ $d['classAttendance'] !== null ? $d['classAttendance'].'%' : '-' }}</p></div>
                <div class="{{ $stat('from-orange-500', 'to-orange-600') }}"><p class="text-sm text-orange-100">{{ __('Tugas Tertunggak') }}</p><p class="mt-1 text-3xl font-bold">{{ $d['pendingTasks'] }}</p></div>
            </div>
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
                {{ $d['recordedToday'] }}/{{ $d['todayClasses'] }} {{ __('kelas hari ini telah direkod kehadirannya.') }}
            </div>
        @elseif ($role === 'student')
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="{{ $stat('from-blue-500', 'to-blue-600') }}"><p class="text-sm text-blue-100">{{ __('Kehadiran Saya') }}</p><p class="mt-1 text-3xl font-bold">{{ $d['rate'] }}%</p></div>
                <div class="{{ $stat('from-green-500', 'to-green-600') }}"><p class="text-sm text-green-100">{{ __('Prestasi') }}</p><p class="mt-1 text-3xl font-bold">{{ $d['grade'] ?? '-' }}</p></div>
                <div class="{{ $stat('from-red-500', 'to-red-600') }}"><p class="text-sm text-red-100">{{ __('Baki Yuran') }}</p><p class="mt-1 text-3xl font-bold">RM{{ number_format($d['feeBalance'], 2) }}</p></div>
            </div>
            @if ($d['nextFee'])
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
                    {{ __('Yuran Seterusnya') }}: RM{{ number_format((float) $d['nextFee']->jumlah, 2) }}
                    ({{ trim($d['nextFee']->bulan.' '.$d['nextFee']->tahun) }}) -
                    <span class="font-semibold">{{ __($d['nextFeeLabel'][0]) }}</span>
                </div>
            @endif

            <div class="{{ $card }}">
                <h3 class="mb-4 text-lg font-semibold">{{ __('Kehadiran Bulan Ini') }}</h3>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-lg bg-emerald-50 p-4"><p class="text-xs text-slate-500">{{ __('Jumlah Rekod') }}</p><p class="text-2xl font-bold">{{ $d['total'] }}</p></div>
                    <div class="rounded-lg bg-emerald-50 p-4"><p class="text-xs text-slate-500">{{ __('Hadir') }}</p><p class="text-2xl font-bold text-emerald-700">{{ $d['hadir'] }}</p></div>
                    <div class="rounded-lg bg-emerald-50 p-4"><p class="text-xs text-slate-500">{{ __('Tidak Hadir') }}</p><p class="text-2xl font-bold text-red-600">{{ $d['tidakHadir'] }}</p></div>
                    <div class="rounded-lg bg-emerald-50 p-4"><p class="text-xs text-slate-500">{{ __('Kadar Kehadiran') }}</p><p class="text-2xl font-bold">{{ $d['rate'] }}%</p></div>
                </div>
                <div class="mt-4 overflow-x-auto"><table class="min-w-full text-sm">
                    <thead class="bg-emerald-50"><tr><th class="{{ $th }}">{{ __('Tarikh') }}</th><th class="{{ $th }}">{{ __('Kelas') }}</th><th class="{{ $th }}">{{ __('Status') }}</th></tr></thead>
                    <tbody>
                    @forelse ($d['month'] as $a)
                        <tr class="border-t border-emerald-100"><td class="px-4 py-3">{{ date('d/m/Y', strtotime($a->tarikh)) }}</td><td class="px-4 py-3">{{ $a->kelas?->nama_kelas }}</td><td class="px-4 py-3"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $pill[$statusColour($a->status)] }}">{{ __($a->status) }}</span></td></tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-slate-500">{{ __('Tiada rekod kehadiran bulan ini.') }}</td></tr>
                    @endforelse
                    </tbody>
                </table></div>
            </div>
        @elseif ($role === 'pic')
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="{{ $stat('from-orange-500', 'to-orange-600') }}"><p class="text-sm text-orange-100">{{ __('Permohonan Pending') }}</p><p class="mt-1 text-3xl font-bold">{{ $d['pending'] }}</p></div>
            </div>
        @elseif ($role === 'ib')
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="{{ $stat('from-yellow-500', 'to-yellow-600') }}"><p class="text-sm text-yellow-100">{{ __('Menunggu pengesahan') }}</p><p class="mt-1 text-3xl font-bold">{{ $d['waiting'] }}</p></div>
            </div>
        @endif

        {{-- Announcements --}}
        @if ($announcements->count())
            <div class="{{ $card }}">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-lg font-semibold">{{ __('Pengumuman') }}</h3>
                    <a href="{{ route('announcements') }}" class="text-sm font-semibold text-emerald-700 hover:underline">{{ __('Lihat semua') }}</a>
                </div>
                <ul class="divide-y divide-emerald-100 text-sm">
                    @foreach ($announcements as $a)
                        <li class="py-3">
                            <p class="font-semibold">@if ($a->priority === 'penting')<span class="mr-2 rounded bg-red-100 px-2 py-0.5 text-xs text-red-700">{{ __('Penting') }}</span>@endif{{ $a->title }}</p>
                            <p class="text-slate-600">{{ \Illuminate\Support\Str::limit($a->content, 140) }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Recent activity --}}
        @if (in_array($role, ['admin', 'teacher', 'student'], true))
            <div class="{{ $card }}">
                <h3 class="mb-4 text-lg font-semibold">{{ __('Aktiviti Terkini') }}</h3>
                <ul class="divide-y divide-emerald-100 text-sm">
                    @forelse ($d['recent'] as $r)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <span>{{ $r['text'] }}</span>
                            <span class="flex items-center gap-3"><span class="text-slate-500">{{ $r['date'] }}</span><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $pill[$statusColour($r['status'])] }}">{{ __($r['status']) }}</span></span>
                        </li>
                    @empty
                        <li class="py-4 text-center text-slate-500">{{ __('Tiada aktiviti lagi.') }}</li>
                    @endforelse
                </ul>
            </div>
        @endif
    @endif
</div>