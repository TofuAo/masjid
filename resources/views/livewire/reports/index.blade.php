<div class="space-y-6">
    <div class="print:hidden">
        <h2 class="text-2xl font-bold">{{ __('Laporan Kehadiran & Bayaran') }}</h2>
        <p class="text-slate-500">{{ __('Ringkasan prestasi pelajar mengikut kelas.') }}</p>
    </div>
    <div class="hidden print:block">
        <h2 class="text-xl font-bold">Masjid Negeri Sultan Ahmad 1 - {{ __('Laporan Kehadiran & Bayaran') }}</h2>
        <p class="text-sm">{{ date('d/m/Y', strtotime($from ?? now())) }}</p>
    </div>

    <div class="flex flex-wrap items-end gap-4 print:hidden">
        <div><label class="mb-1 block text-sm font-medium">{{ __('Tarikh mula') }}</label><input type="date" wire:model.live="from" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500"></div>
        <div><label class="mb-1 block text-sm font-medium">{{ __('Tarikh akhir') }}</label><input type="date" wire:model.live="to" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500"></div>
        <div><label class="mb-1 block text-sm font-medium">{{ __('Kelas') }}</label>
            <select wire:model.live="kelas" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500">
                <option value="">{{ __('Semua kelas') }}</option>
                @foreach ($classes as $k)<option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>@endforeach
            </select></div>
        <button type="button" onclick="window.print()" class="rounded-lg border border-emerald-300 px-4 py-2 text-sm text-emerald-700 hover:bg-emerald-50">{{ __('Cetak') }}</button>
        <a href="{{ route('reports.csv') }}?{{ $query }}" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ __('Muat turun CSV') }}</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        @if ($showAttendance)
            <div class="rounded-xl border border-emerald-100 bg-white p-5 shadow-mosque"><p class="text-sm text-slate-500">{{ __('Kadar kehadiran') }}</p><p class="mt-1 text-3xl font-bold">{{ $report['totals']['rate'] !== null ? $report['totals']['rate'].'%' : '-' }}</p></div>
        @endif
        @if ($showPayments)
            <div class="rounded-xl border border-emerald-100 bg-white p-5 shadow-mosque"><p class="text-sm text-slate-500">{{ __('Jumlah kutipan') }}</p><p class="mt-1 text-3xl font-bold">RM{{ number_format($report['totals']['collected'], 2) }}</p></div>
            <div class="rounded-xl border border-emerald-100 bg-white p-5 shadow-mosque"><p class="text-sm text-slate-500">{{ __('Tunggakan') }}</p><p class="mt-1 text-3xl font-bold text-red-600">RM{{ number_format($report['totals']['overdue'], 2) }}</p></div>
        @endif
    </div>

    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
        <h3 class="mb-4 text-lg font-semibold">{{ __('Ringkasan mengikut kelas') }}</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-emerald-50"><tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Kelas') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Pelajar') }}</th>
                    @if ($showAttendance)<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Hadir') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Kadar') }}</th>@endif
                    @if ($showPayments)<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Bayaran') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Status') }}</th>@endif
                </tr></thead>
                <tbody>
                    @forelse ($report['rows'] as $r)
                        <tr class="border-t border-emerald-100">
                            <td class="px-4 py-3 font-medium">{{ $r['kelas'] }}</td>
                            <td class="px-4 py-3">{{ $r['students'] }}</td>
                            @if ($showAttendance)
                                <td class="px-4 py-3">{{ $r['present'] }}/{{ $r['records'] }}</td>
                                <td class="px-4 py-3">{{ $r['rate'] !== null ? $r['rate'].'%' : '-' }}</td>
                            @endif
                            @if ($showPayments)
                                <td class="px-4 py-3">RM{{ number_format($r['paid'], 0) }} / RM{{ number_format($r['billed'], 0) }}</td>
                                <td class="px-4 py-3">
                                    @if ($r['billed'] <= 0)<span class="text-slate-400">-</span>
                                    @elseif ($r['unpaidPct'] === 0)<span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">{{ __('Baik') }}</span>
                                    @elseif ($r['unpaidPct'] >= 20)<span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">{{ $r['unpaidPct'] }}% {{ __('tunggak') }}</span>
                                    @else<span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">{{ $r['unpaidPct'] }}% {{ __('tunggak') }}</span>@endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">{{ __('Tiada kelas.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>