<div class="rounded-xl border border-brand-border bg-white p-6 shadow-sm">
    <h2 class="mb-4 text-xl font-semibold">{{ __('Pendaftaran Baru') }}</h2>

    @if ($error)
        <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $error }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-brand-mint">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">{{ __('Nama') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">{{ __('Jenis') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">{{ __('Telefon') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">{{ __('Tarikh') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">{{ __('Kelas') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr class="border-t border-brand-border" wire:key="reg-{{ $row->id }}">
                        <td class="px-4 py-3">{{ $row->nama }}</td>
                        <td class="px-4 py-3">{{ $row->role === 'teacher' ? __('Guru') : __('Pelajar') }}</td>
                        <td class="px-4 py-3">{{ $row->telefon }}</td>
                        <td class="px-4 py-3">{{ $row->created_at?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            @if ($row->role === 'student')
                                <select wire:model="kelas.{{ $row->id }}" class="rounded-lg border border-gray-300 px-2 py-1">
                                    <option value="">{{ __('(tiada kelas)') }}</option>
                                    @foreach ($classes as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                    @endforeach
                                </select>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <button wire:click="approve({{ $row->id }})" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-white hover:bg-emerald-700">{{ __('Lulus') }}</button>
                            <button wire:click="reject({{ $row->id }})" wire:confirm="{{ __('Tolak pendaftaran ini?') }}" class="rounded-lg bg-red-600 px-3 py-1.5 text-white hover:bg-red-500">{{ __('Tolak') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">{{ __('Tiada pendaftaran menunggu.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>