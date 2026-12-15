<div class="mx-auto max-w-2xl space-y-4">
    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
        <h2 class="mb-1 text-xl font-bold">{{ __('Tetapan ToyyibPay') }}</h2>
        <p class="mb-4 text-sm text-slate-500">{{ __('Kunci disimpan dalam fail .env di pelayan, bukan dalam pangkalan data.') }}</p>

        <dl class="divide-y divide-emerald-100 text-sm">
            <div class="flex justify-between py-2"><dt>{{ __('Status') }}</dt><dd class="font-semibold {{ $configured ? 'text-emerald-700' : 'text-red-600' }}">{{ $configured ? __('Sedia digunakan') : __('Belum disediakan') }}</dd></div>
            <div class="flex justify-between py-2"><dt>TOYYIBPAY_SECRET_KEY</dt><dd>{{ $hasSecret ? __('ditetapkan') : __('tiada') }}</dd></div>
            <div class="flex justify-between py-2"><dt>TOYYIBPAY_CATEGORY_CODE</dt><dd>{{ $hasCategory ? __('ditetapkan') : __('tiada') }}</dd></div>
            <div class="flex justify-between py-2"><dt>{{ __('Mod') }}</dt><dd>{{ $sandbox ? 'Sandbox (dev.toyyibpay.com)' : 'Live (toyyibpay.com)' }}</dd></div>
        </dl>
    </div>

    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque text-sm">
        <h3 class="mb-2 font-semibold">{{ __('Alamat untuk ToyyibPay') }}</h3>
        <p class="text-slate-500">{{ __('Callback (ToyyibPay hantar status ke sini; mesti alamat awam):') }}</p>
        <p class="mb-2 break-all font-mono">{{ $callback }}</p>
        <p class="text-slate-500">{{ __('Return (pelajar dibawa balik ke sini selepas bayar):') }}</p>
        <p class="break-all font-mono">{{ $return }}</p>
        <p class="mt-4 text-slate-500">{{ __('Di komputer sendiri (localhost), callback tidak dapat sampai. Selepas bayar, pelajar dibawa ke halaman return yang menyemak status terus dengan ToyyibPay.') }}</p>
    </div>
</div>