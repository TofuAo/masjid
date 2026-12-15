@php
    $pill = ['green' => 'bg-emerald-100 text-emerald-800', 'amber' => 'bg-amber-100 text-amber-800', 'red' => 'bg-red-100 text-red-700', 'blue' => 'bg-blue-100 text-blue-700'];
@endphp
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold">{{ __('Yuran Saya') }}</h2>
        <p class="text-slate-500">{{ __('Semak yuran dan lengkapkan bayaran kelas anda.') }}</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><p class="text-sm text-slate-500">{{ __('Jumlah perlu dibayar') }}</p><p class="mt-1 text-3xl font-bold">RM{{ number_format($due, 2) }}</p></div>
        <div class="rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><p class="text-sm text-slate-500">{{ __('Bayaran dalam talian melalui') }}</p><p class="mt-1 text-xl font-bold">FPX (ToyyibPay)</p></div>
    </div>

    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-emerald-50"><tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Bulan / Tahun') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Jumlah') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Tarikh akhir') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Status') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Tarikh Bayar') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600"></th>
                </tr></thead>
                <tbody>
                    @forelse ($fees as $f)
                        @php [$label, $colour] = \App\Services\FeeStatus::label($f); @endphp
                        <tr class="border-t border-emerald-100" wire:key="fee-{{ $f->id }}">
                            <td class="px-4 py-3 font-medium">{{ __($f->bulan) }} {{ $f->tahun }}</td>
                            <td class="px-4 py-3">RM{{ number_format((float) $f->jumlah, 2) }}</td>
                            <td class="px-4 py-3">{{ \App\Services\FeeStatus::dueDate($f) ?? '-' }}</td>
                            <td class="px-4 py-3"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $pill[$colour] }}">{{ __($label) }}</span></td>
                            <td class="px-4 py-3">{{ $f->tarikh_bayar ? date('d/m/Y', strtotime($f->tarikh_bayar)) : '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                @if ($colour === 'green')
                                    <a href="{{ route('fees.receipt', $f->id) }}" class="font-semibold text-emerald-700 hover:underline">{{ __('Resit') }}</a>
                                @else
                                    <a href="{{ route('fees.pay', $f->id) }}" class="rounded-lg bg-emerald-600 px-4 py-1.5 font-semibold text-white hover:bg-emerald-700">{{ __('Bayar') }}</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">{{ __('Tiada rekod yuran.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $fees->links() }}</div>
    </div>
</div>