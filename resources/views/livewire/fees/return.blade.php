<div class="mx-auto max-w-lg rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque text-center">
    @if (! $payment)
        <h2 class="mb-2 text-xl font-bold">{{ __('Rekod pembayaran tidak ditemui') }}</h2>
        <a href="{{ route('fees') }}" class="font-semibold text-emerald-700 hover:underline">{{ __('Kembali ke Yuran') }}</a>
    @elseif ($state === 'completed')
        <h2 class="mb-2 text-xl font-bold text-emerald-700">{{ __('Pembayaran berjaya') }}</h2>
        <p class="mb-4 text-slate-600">RM{{ number_format((float) $payment->amount, 2) }}</p>
        <a href="{{ route('fees.receipt', $payment->fee_id) }}" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700 inline-block">{{ __('Lihat Resit') }}</a>
    @elseif ($state === 'failed')
        <h2 class="mb-2 text-xl font-bold text-red-600">{{ __('Pembayaran tidak berjaya') }}</h2>
        <p class="mb-4 text-slate-600">{{ __('Anda boleh cuba semula.') }}</p>
        <a href="{{ route('fees') }}" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700 inline-block">{{ __('Kembali ke Yuran') }}</a>
    @else
        <h2 class="mb-2 text-xl font-bold text-amber-600">{{ __('Pembayaran sedang disahkan') }}</h2>
        <p class="mb-4 text-slate-600">{{ __('Sila tunggu sebentar kemudian semak semula.') }}</p>
        <button type="button" wire:click="check" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ __('Semak semula') }}</button>
    @endif
</div>