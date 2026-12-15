@php
    $gradePill = fn ($g) => str_starts_with($g, 'A') ? 'bg-emerald-100 text-emerald-800' : (str_starts_with($g, 'B') ? 'bg-blue-100 text-blue-700' : (str_starts_with($g, 'C') ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700'));
@endphp
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold">{{ __('Keputusan Peperiksaan') }}</h2>
        <p class="text-slate-500">{{ __('Lihat keputusan peperiksaan anda mengikut semester dan tahun.') }}</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="flex items-center gap-4 rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><div><p class="text-sm text-slate-500">{{ __('Jumlah keputusan') }}</p><p class="text-2xl font-bold">{{ $total }}</p></div></div>
        <div class="flex items-center gap-4 rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><div><p class="text-sm text-slate-500">{{ __('Lulus') }}</p><p class="text-2xl font-bold">{{ $pass }}</p></div></div>
        <div class="flex items-center gap-4 rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><div><p class="text-sm text-slate-500">{{ __('Purata markah') }}</p><p class="text-2xl font-bold">{{ $avg }}%</p></div></div>
    </div>

    @forelse ($groups as $title => $items)
        <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
            <h3 class="mb-4 text-lg font-semibold">{{ __('Keputusan') }} {{ $title }}</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-emerald-50"><tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Subjek / Modul') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Tarikh') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Markah') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Gred') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Status') }}</th>
                    </tr></thead>
                    <tbody>
                        @foreach ($items as $r)
                            <tr class="border-t border-emerald-100">
                                <td class="px-4 py-3">{{ $r->exam->subject }}</td>
                                <td class="px-4 py-3">{{ date('d/m/Y', strtotime($r->exam->tarikh_exam)) }}</td>
                                <td class="px-4 py-3">{{ $r->markah }}</td>
                                <td class="px-4 py-3"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $gradePill($r->gred) }}">{{ $r->gred }}</span></td>
                                <td class="px-4 py-3">{{ $r->status === 'lulus' ? __('Lulus') : __('Ulangan tersedia') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque text-center text-slate-500">{{ __('Tiada keputusan dilepaskan lagi.') }}</div>
    @endforelse
</div>