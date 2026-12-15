@php
    $pill = ['green' => 'bg-emerald-100 text-emerald-800', 'amber' => 'bg-amber-100 text-amber-800', 'red' => 'bg-red-100 text-red-700', 'blue' => 'bg-blue-100 text-blue-700'];
@endphp
@php [$label, $colour] = \App\Services\FeeStatus::label($fee); @endphp
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold">{{ __('Bayaran Yuran') }}</h2>
        <p class="text-slate-500">{{ __('Semak yuran dan lengkapkan bayaran kelas anda.') }}</p>
    </div>

    @if ($error)<div class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $error }}</div>@endif

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><p class="text-sm text-slate-500">{{ __('Jumlah perlu dibayar') }}</p><p class="mt-1 text-3xl font-bold">RM{{ number_format((float) $fee->jumlah, 2) }}</p></div>
        <div class="rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><p class="text-sm text-slate-500">{{ __('Status') }}</p><p class="mt-2"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $pill[$colour] }}">{{ __($label) }}</span></p></div>
        <div class="rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><p class="text-sm text-slate-500">{{ __('Tarikh akhir') }}</p><p class="mt-1 text-3xl font-bold">{{ \App\Services\FeeStatus::dueDate($fee) ?? '-' }}</p></div>
    </div>

    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
        <h3 class="mb-4 text-lg font-semibold">{{ __('Maklumat Yuran') }}</h3>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="mb-1 block text-sm font-medium">{{ __('Pelajar') }}</label><input type="text" value="{{ $fee->student?->nama }}" disabled class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100"></div>
            <div><label class="mb-1 block text-sm font-medium">{{ __('Kelas') }}</label><input type="text" value="{{ $fee->student?->student?->kelas?->nama_kelas }}" disabled class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100"></div>
            <div><label class="mb-1 block text-sm font-medium">{{ __('Bulan / Tahun') }}</label><input type="text" value="{{ __($fee->bulan) }} {{ $fee->tahun }}" disabled class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100"></div>
            <div><label class="mb-1 block text-sm font-medium">{{ __('Jumlah') }}</label><input type="text" value="RM{{ number_format((float) $fee->jumlah, 2) }}" disabled class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100"></div>
        </div>
    </div>

    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
        <h3 class="mb-4 text-lg font-semibold">{{ __('Pilih kaedah bayaran') }}</h3>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="mb-1 block text-sm font-medium">{{ __('Kaedah bayaran') }}</label>
                <select disabled class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100"><option>FPX Online Banking</option></select></div>
            <div><label class="mb-1 block text-sm font-medium" for="email">{{ __('Emel penerima resit') }}</label>
                <input id="email" type="email" wire:model="email" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror</div>
        </div>
        <p class="mt-3 text-sm text-slate-500">{{ __('Anda akan dibawa ke halaman pembayaran selamat selepas menekan butang di bawah.') }}</p>
        <button type="button" wire:click="pay" wire:loading.attr="disabled" class="mt-4 rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ __('Teruskan Bayaran') }} RM{{ number_format((float) $fee->jumlah, 2) }}</button>
    </div>
</div>