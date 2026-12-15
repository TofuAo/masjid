<div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
    <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold">{{ __('Senarai Pelajar') }}</h2>
            <p class="text-sm text-slate-500">{{ $rows->total() }} {{ __('pelajar') }}</p>
        </div>
        @if ($canCreate)
            <a href="{{ route('students.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 font-semibold text-white hover:bg-green-700"><x-icon name="user-plus" class="h-5 w-5" />{{ __('Tambah Pelajar') }}</a>
        @endif
    </div>

    <div class="mb-4 flex flex-wrap gap-3">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('Cari nama / no. IC / telefon...') }}" class="min-w-[14rem] flex-1 rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-emerald-500">
        <select wire:model.live="kelas" class="rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            <option value="">{{ __('Semua kelas') }}</option>
            @foreach ($classes as $k)<option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>@endforeach
        </select>
        <select wire:model.live="status" class="rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            <option value="">{{ __('Semua status') }}</option>
            <option value="aktif">{{ __('Pelajar Aktif') }}</option>
            <option value="cuti">{{ __('Cuti') }}</option>
            <option value="tidak_aktif">{{ __('Tidak Aktif') }}</option>
            <option value="tamat">{{ __('Tamat') }}</option>
            <option value="menunggu">{{ __('Menunggu') }}</option>
        </select>
        <button type="button" wire:click="resetFilters" class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50" title="{{ __('Set semula') }}">&#8635;</button>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-900">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Nama') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('No. Telefon') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Kelas') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Tarikh Daftar') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Status') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $u)
                    <tr class="border-b border-slate-200" wire:key="stu-{{ $u->id }}">
                        <td class="px-4 py-3 font-medium">{{ $u->nama }}</td>
                        <td class="px-4 py-3 font-mono text-slate-500">{{ $u->telefon }}</td>
                        <td class="px-4 py-3">{{ $u->student?->kelas?->nama_kelas ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $u->student?->tarikh_daftar ? date('d/m/Y', strtotime($u->student->tarikh_daftar)) : '-' }}</td>
                        <td class="px-4 py-3 text-xs font-semibold {{ \App\Support\Options::statusColour($u->status) }}">{{ \App\Support\Options::statusLabel($u->status) }}</td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('students.show', $u->id) }}" class="font-semibold text-green-600 hover:underline">{{ __('Lihat') }} &rarr;</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">{{ __('Tiada pelajar ditemui.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $rows->links() }}</div>
</div>