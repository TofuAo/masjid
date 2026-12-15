<div class="mx-auto max-w-xl rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
    <div class="mb-4 text-center">
        <h2 class="text-xl font-bold">{{ __('Resit Pembayaran') }}</h2>
        <p class="text-sm text-slate-500">Masjid Negeri Sultan Ahmad 1</p>
    </div>
    <dl class="divide-y divide-emerald-100 text-sm">
        <div class="flex justify-between py-2"><dt class="text-slate-500">{{ __('No. Resit') }}</dt><dd class="font-semibold">{{ $fee->no_resit }}</dd></div>
        <div class="flex justify-between py-2"><dt class="text-slate-500">{{ __('Pelajar') }}</dt><dd>{{ $fee->student?->nama }}</dd></div>
        <div class="flex justify-between py-2"><dt class="text-slate-500">{{ __('Kelas') }}</dt><dd>{{ $fee->student?->student?->kelas?->nama_kelas ?? '-' }}</dd></div>
        <div class="flex justify-between py-2"><dt class="text-slate-500">{{ __('Bulan / Tahun') }}</dt><dd>{{ __($fee->bulan) }} {{ $fee->tahun }}</dd></div>
        <div class="flex justify-between py-2"><dt class="text-slate-500">{{ __('Jumlah') }}</dt><dd class="font-semibold">RM{{ number_format((float) $fee->jumlah, 2) }}</dd></div>
        <div class="flex justify-between py-2"><dt class="text-slate-500">{{ __('Kaedah bayaran') }}</dt><dd>{{ $fee->cara_bayar }}</dd></div>
        <div class="flex justify-between py-2"><dt class="text-slate-500">{{ __('Tarikh Bayar') }}</dt><dd>{{ $fee->tarikh_bayar ? date('d/m/Y', strtotime($fee->tarikh_bayar)) : '-' }}</dd></div>
    </dl>
    <div class="mt-6 flex justify-between print:hidden">
        <a href="{{ route('fees') }}" class="text-sm font-semibold">&larr; {{ __('Kembali') }}</a>
        <button type="button" onclick="window.print()" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ __('Cetak') }}</button>
    </div>
</div>