@php $pill = ['dimohon' => 'bg-amber-100 text-amber-800', 'diluluskan' => 'bg-emerald-100 text-emerald-800', 'ditolak' => 'bg-red-100 text-red-700']; @endphp
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold">{{ __('Resit / Ulangan') }}</h2>
        <p class="text-slate-500">{{ __('Mohon mengulang peperiksaan yang gagal sebelum tarikh akhir.') }}</p>
    </div>
    @if ($message)<div class="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ $message }}</div>@endif
    @if ($error)<div class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $error }}</div>@endif
    @if ($fee > 0)<div class="rounded-lg bg-amber-50 p-3 text-sm text-amber-900">{{ __('Yuran ulangan') }}: RM{{ number_format($fee, 2) }}</div>@endif

    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
        <div class="overflow-x-auto"><table class="min-w-full text-sm">
            <thead class="bg-emerald-50"><tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Subjek / Modul') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Markah') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Gred') }}</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Tarikh akhir') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Status') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600"></th>
            </tr></thead>
            <tbody>
                @forelse ($results as $r)
                    @php $deadline = \App\Livewire\Resit\Index::deadlineFor($r->exam); $open = ! $r->resit && now()->toDateString() <= $deadline; @endphp
                    <tr class="border-t border-emerald-100" wire:key="rs-{{ $r->id }}">
                        <td class="px-4 py-3 font-medium">{{ $r->exam->subject }}</td>
                        <td class="px-4 py-3">{{ $r->markah }}</td>
                        <td class="px-4 py-3">{{ $r->gred }}</td>
                        <td class="px-4 py-3">{{ date('d/m/Y', strtotime($deadline)) }}</td>
                        <td class="px-4 py-3">
                            @if ($r->resit)<span class="rounded-full px-3 py-1 text-xs font-semibold {{ $pill[$r->resit->status] }}">{{ __(ucfirst($r->resit->status)) }}</span>
                            @elseif (! $open)<span class="text-slate-400">{{ __('Tamat tempoh') }}</span>
                            @else<span class="text-slate-500">{{ __('Ulangan tersedia') }}</span>@endif
                        </td>
                        <td class="px-4 py-3 text-right">@if ($open)<button type="button" wire:click="apply({{ $r->id }})" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700 !py-1.5">{{ __('Mohon Ulangan') }}</button>@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">{{ __('Tiada keputusan gagal yang boleh diulang.') }}</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
</div>