<div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
    <h2 class="mb-1 text-2xl font-bold">{{ __('Kehadiran') }}</h2>
    <p class="mb-5 text-sm text-slate-500">{{ __('Pilih kelas dan tarikh, kemudian tandakan kehadiran setiap pelajar.') }}</p>

    @if ($error)<div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $error }}</div>@endif
    @if ($saved)<div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ $saved }}</div>@endif

    <div class="mb-5 grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium" for="kelasId">{{ __('Kelas') }}</label>
            <select id="kelasId" wire:model.live="kelasId" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
                <option value="">{{ __('Pilih kelas') }}</option>
                @foreach ($classes as $k)<option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>@endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="tarikh">{{ __('Tarikh') }}</label>
            <input id="tarikh" type="date" wire:model.live="tarikh" max="{{ now()->toDateString() }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
        </div>
    </div>

    @if (count($rows))
        <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-2 text-xs">
                @foreach ($statuses as $s)
                    <span class="rounded-full bg-slate-100 px-3 py-1">{{ __($s) }}: <strong>{{ $summary[$s] }}</strong></span>
                @endforeach
            </div>
            @if ($canSave)
                <button type="button" wire:click="markAll('Hadir')" class="rounded-lg border border-emerald-300 px-3 py-1.5 text-sm text-emerald-700 hover:bg-emerald-50">{{ __('Tandakan semua hadir') }}</button>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-900"><tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Nama') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Status') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Catatan') }}</th>
                </tr></thead>
                <tbody>
                    @foreach ($rows as $id => $row)
                        <tr class="border-b border-slate-200" wire:key="att-{{ $id }}">
                            <td class="px-4 py-3 font-medium">{{ $names[$id] ?? $id }}</td>
                            <td class="px-4 py-3">
                                <select wire:model.live="rows.{{ $id }}.status" @disabled(! $canSave) class="rounded-lg border border-gray-300 px-2 py-1">
                                    @foreach ($statuses as $s)<option value="{{ $s }}">{{ __($s) }}</option>@endforeach
                                </select>
                            </td>
                            <td class="px-4 py-3"><input type="text" wire:model="rows.{{ $id }}.catatan" @disabled(! $canSave) class="w-full rounded-lg border border-gray-300 px-2 py-1"></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($canSave)
            <div class="mt-5 text-right"><button type="button" wire:click="save" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ __('Simpan Kehadiran') }}</button></div>
        @endif
    @elseif ($kelasId !== '')
        <p class="rounded-lg bg-slate-50 p-4 text-center text-slate-500">{{ __('Tiada pelajar aktif dalam kelas ini.') }}</p>
    @endif
</div>