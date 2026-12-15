@php
    $pill = ['green' => 'bg-emerald-100 text-emerald-800', 'amber' => 'bg-amber-100 text-amber-800', 'red' => 'bg-red-100 text-red-700', 'blue' => 'bg-blue-100 text-blue-700'];
@endphp
<div class="space-y-6">
    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-bold">{{ __('Pengurusan Yuran') }}</h2>
            @if ($isAdmin)
                <a href="{{ route('toyyibpay') }}" class="rounded-lg border border-emerald-300 px-4 py-2 text-sm text-emerald-700 hover:bg-emerald-50">{{ __('Tetapan ToyyibPay') }}</a>
            @endif
        </div>

        @if ($message)<div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ $message }}</div>@endif
        @if ($error)<div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $error }}</div>@endif

        <div class="flex flex-wrap gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('Cari pelajar, kelas atau resit...') }}" class="min-w-[14rem] flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500">
            <select wire:model.live="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500">
                <option value="">{{ __('Semua Status') }}</option>
                <option value="terbayar">{{ __('Terbayar') }}</option>
                <option value="belum">{{ __('Belum Bayar') }}</option>
                <option value="tunggak">{{ __('Tunggak') }}</option>
            </select>
            <select wire:model.live="bulan" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500">
                <option value="">{{ __('Semua Bulan') }}</option>
                @foreach ($months as $m)<option value="{{ $m }}">{{ __($m) }}</option>@endforeach
            </select>
        </div>

        @if ($isAdmin)
            <div class="mt-4 flex flex-wrap items-end gap-3 rounded-xl bg-emerald-50 p-4">
                <div><label class="mb-1 block text-xs font-medium">{{ __('Bulan') }}</label>
                    <select wire:model="genBulan" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500">@foreach ($months as $m)<option value="{{ $m }}">{{ __($m) }}</option>@endforeach</select></div>
                <div><label class="mb-1 block text-xs font-medium">{{ __('Tahun') }}</label>
                    <input type="text" wire:model="genTahun" class="w-24 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500"></div>
                <button type="button" wire:click="generate" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ __('Jana Yuran Bulanan') }}</button>
                <p class="text-xs text-slate-500">{{ __('Mengambil yuran daripada setiap kelas. Yuran sedia ada tidak diganda.') }}</p>
            </div>
        @endif

        @if ($recordId)
            <div class="mt-4 flex flex-wrap items-end gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4">
                <div><label class="mb-1 block text-xs font-medium">{{ __('Kaedah bayaran') }}</label>
                    <select wire:model="cara" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500">@foreach ($caraOptions as $c)<option value="{{ $c }}">{{ $c }}</option>@endforeach</select></div>
                <div><label class="mb-1 block text-xs font-medium">{{ __('No. Resit (pilihan)') }}</label>
                    <input type="text" wire:model="noResit" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500"></div>
                <button type="button" wire:click="recordPayment" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ __('Rekod Bayaran') }}</button>
                <button type="button" wire:click="cancelRecord" class="text-sm font-semibold">{{ __('Batal') }}</button>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
        <div class="rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><p class="text-xs text-slate-500">{{ __('Jumlah Yuran') }}</p><p class="mt-1 text-3xl font-bold">{{ $stats['total'] }}</p></div>
        <div class="rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><p class="text-xs text-slate-500">{{ __('Terbayar') }}</p><p class="mt-1 text-3xl font-bold text-emerald-700">{{ $stats['paid'] }}</p></div>
        <div class="rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><p class="text-xs text-slate-500">{{ __('Tunggak') }}</p><p class="mt-1 text-3xl font-bold text-red-600">{{ $stats['overdue'] }}</p></div>
        <div class="rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><p class="text-xs text-slate-500">{{ __('Kutipan') }}</p><p class="mt-1 text-2xl font-bold">RM{{ number_format($stats['collected'], 2) }}</p></div>
        <div class="rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><p class="text-xs text-slate-500">{{ __('Tunggakan') }}</p><p class="mt-1 text-2xl font-bold text-amber-600">RM{{ number_format($stats['overdueSum'], 2) }}</p></div>
    </div>

    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
        <h3 class="mb-4 text-lg font-semibold">{{ __('Senarai Yuran') }} ({{ $stats['total'] }})</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50"><tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Pelajar') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Kelas') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Bulan / Tahun') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Jumlah') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Status') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Tarikh Bayar') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600"></th>
                </tr></thead>
                <tbody>
                    @forelse ($rows as $f)
                        @php [$label, $colour] = \App\Services\FeeStatus::label($f); @endphp
                        <tr class="border-t border-slate-100" wire:key="fee-{{ $f->id }}">
                            <td class="px-4 py-3 font-medium">{{ $f->student?->nama }}</td>
                            <td class="px-4 py-3">{{ $f->student?->student?->kelas?->nama_kelas ?? '-' }}</td>
                            <td class="px-4 py-3">{{ __($f->bulan) }} {{ $f->tahun }}</td>
                            <td class="px-4 py-3">RM{{ number_format((float) $f->jumlah, 2) }}</td>
                            <td class="px-4 py-3"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $pill[$colour] }}">{{ __($label) }}</span></td>
                            <td class="px-4 py-3">{{ $f->tarikh_bayar ? date('d/m/Y', strtotime($f->tarikh_bayar)) : '-' }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if ($colour === 'green')
                                    <a href="{{ route('fees.receipt', $f->id) }}" class="font-semibold text-emerald-700 hover:underline">{{ __('Resit') }}</a>
                                @elseif ($isAdmin)
                                    <button type="button" wire:click="startRecord({{ $f->id }})" class="font-semibold text-emerald-700 hover:underline">{{ __('Rekod') }}</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">{{ __('Tiada rekod yuran.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $rows->links() }}</div>
    </div>
</div>