@php $pill = ['dimohon' => 'bg-amber-100 text-amber-800', 'diluluskan' => 'bg-emerald-100 text-emerald-800', 'ditolak' => 'bg-red-100 text-red-700']; @endphp
<div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
    <h2 class="mb-1 text-2xl font-bold">{{ __('Permohonan Ulangan') }}</h2>
    <p class="mb-4 text-sm text-slate-500">{{ __('Luluskan atau tolak permohonan pelajar untuk mengulang peperiksaan.') }}</p>
    @if ($message)<div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ $message }}</div>@endif

    <div class="overflow-x-auto"><table class="min-w-full text-sm">
        <thead class="bg-slate-900"><tr>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Pelajar') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Subjek / Modul') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Kelas') }}</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Markah') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Status') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300"></th>
        </tr></thead>
        <tbody>
            @forelse ($apps as $a)
                <tr class="border-b border-slate-200" wire:key="ra-{{ $a->id }}">
                    <td class="px-4 py-3 font-medium">{{ $a->student?->nama }}</td>
                    <td class="px-4 py-3">{{ $a->result?->exam?->subject }}</td>
                    <td class="px-4 py-3">{{ $a->result?->exam?->kelas?->nama_kelas }}</td>
                    <td class="px-4 py-3">{{ $a->result?->markah }} ({{ $a->result?->gred }})</td>
                    <td class="px-4 py-3"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $pill[$a->status] }}">{{ __(ucfirst($a->status)) }}</span></td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        @if ($canDecide && $a->status === 'dimohon')
                            <button type="button" wire:click="decide({{ $a->id }}, 'diluluskan')" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-white hover:bg-emerald-700">{{ __('Lulus') }}</button>
                            <button type="button" wire:click="decide({{ $a->id }}, 'ditolak')" class="rounded-lg bg-red-600 px-3 py-1.5 text-white hover:bg-red-500">{{ __('Tolak') }}</button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">{{ __('Tiada permohonan ulangan.') }}</td></tr>
            @endforelse
        </tbody>
    </table></div>
</div>