<div class="space-y-6">
    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-2xl font-bold">{{ __('Kehadiran Saya') }}</h2>
            <select wire:model.live="bulan" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @foreach ($months as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-7">
            <div class="rounded-lg bg-emerald-50 p-4"><p class="text-xs text-slate-500">{{ __('Jumlah Rekod') }}</p><p class="text-2xl font-bold">{{ $records->count() }}</p></div>
            @foreach ($counts as $status => $n)
                <div class="rounded-lg bg-emerald-50 p-4"><p class="text-xs text-slate-500">{{ __($status) }}</p><p class="text-2xl font-bold {{ \App\Support\Options::statusColour($status) }}">{{ $n }}</p></div>
            @endforeach
            <div class="rounded-lg bg-emerald-100 p-4"><p class="text-xs text-slate-500">{{ __('Kadar Kehadiran') }}</p><p class="text-2xl font-bold">{{ $rate }}%</p></div>
        </div>
    </div>

    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-900"><tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Tarikh') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Kelas') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Status') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Catatan') }}</th>
                </tr></thead>
                <tbody>
                    @forelse ($records as $r)
                        <tr class="border-b border-slate-200">
                            <td class="px-4 py-3">{{ date('d/m/Y', strtotime($r->tarikh)) }}</td>
                            <td class="px-4 py-3">{{ $r->kelas?->nama_kelas }}</td>
                            <td class="px-4 py-3 text-xs font-semibold {{ \App\Support\Options::statusColour($r->status) }}">{{ __($r->status) }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $r->catatan }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">{{ __('Tiada rekod kehadiran bulan ini.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>