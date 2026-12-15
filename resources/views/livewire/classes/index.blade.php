<div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
    <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold">{{ __('Senarai Kelas') }}</h2>
            <p class="text-sm text-slate-500">{{ $rows->count() }} {{ __('kelas') }}</p>
        </div>
        @if ($canCreate)
            <a href="{{ route('classes.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 font-semibold text-white hover:bg-green-700"><x-icon name="book" class="h-5 w-5" />{{ __('Tambah Kelas') }}</a>
        @endif
    </div>

    <div class="mb-4 flex flex-wrap gap-3">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('Cari nama kelas...') }}" class="min-w-[14rem] flex-1 rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-emerald-500">
        <select wire:model.live="status" class="rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            <option value="">{{ __('Semua status') }}</option>
            <option value="aktif">{{ __('Aktif') }}</option>
            <option value="penuh">{{ __('Penuh') }}</option>
            <option value="tidak_aktif">{{ __('Tidak Aktif') }}</option>
        </select>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-900">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Kelas') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Tahap') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Guru') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Pelajar') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Yuran') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Jadual') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Status') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $k)
                    <tr class="border-b border-slate-200" wire:key="cls-{{ $k->id }}">
                        <td class="px-4 py-3 font-medium">{{ $k->nama_kelas }}</td>
                        <td class="px-4 py-3">{{ $k->level ?: '-' }}</td>
                        <td class="px-4 py-3">{{ $k->guru?->nama ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $k->students_count }}/{{ $k->kapasiti }}</td>
                        <td class="px-4 py-3">RM{{ number_format((float) $k->yuran, 2) }}</td>
                        <td class="px-4 py-3">{{ $k->jadual ?: implode(', ', $k->sessions ?? []) ?: '-' }}</td>
                        <td class="px-4 py-3 text-xs font-semibold {{ \App\Support\Options::statusColour($k->status) }}">{{ \App\Support\Options::statusLabel($k->status) }}</td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('classes.show', $k->id) }}" class="font-semibold text-green-600 hover:underline">{{ __('Lihat') }} &rarr;</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-10 text-center text-slate-500">{{ __('Tiada kelas ditemui.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>