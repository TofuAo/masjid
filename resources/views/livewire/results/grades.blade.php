<div class="mx-auto max-w-2xl rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
    <div class="mb-5 flex items-center gap-3">
        <a href="{{ route('results') }}" class="rounded-lg bg-slate-100 px-3 py-2 text-sm hover:bg-slate-200">&larr; {{ __('Kembali') }}</a>
        <h2 class="text-xl font-bold">{{ __('Tetapkan Gred') }}</h2>
    </div>
    <p class="mb-4 text-sm text-slate-500">{{ __('Julat mesti bersambung dari 0 hingga 100. Lulus ialah gred C- atau lebih baik (D dan F gagal).') }}</p>

    @if ($error)<div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $error }}</div>@endif
    @if ($saved)<div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ $saved }}</div>@endif

    <table class="mb-4 w-full text-sm">
        <thead><tr class="text-left text-xs uppercase text-slate-500"><th class="py-2">{{ __('Gred') }}</th><th>{{ __('Min') }}</th><th>{{ __('Maks') }}</th><th></th></tr></thead>
        <tbody>
            @foreach ($ranges as $i => $r)
                <tr wire:key="gr-{{ $i }}">
                    <td class="py-1 pr-2"><input type="text" wire:model="ranges.{{ $i }}.gred" class="w-20 rounded-lg border border-gray-300 px-2 py-1"></td>
                    <td class="pr-2"><input type="text" wire:model="ranges.{{ $i }}.min" class="w-20 rounded-lg border border-gray-300 px-2 py-1"></td>
                    <td class="pr-2"><input type="text" wire:model="ranges.{{ $i }}.max" class="w-20 rounded-lg border border-gray-300 px-2 py-1"></td>
                    <td><button type="button" wire:click="removeRow({{ $i }})" class="text-red-600 hover:underline">{{ __('Buang') }}</button></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="flex flex-wrap items-center gap-3">
        <button type="button" wire:click="addRow" class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50">+ {{ __('Tambah baris') }}</button>
        <button type="button" wire:click="save" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ __('Simpan') }}</button>
        <button type="button" wire:click="resetDefault" wire:confirm="{{ __('Kembalikan julat gred kepada asal?') }}" class="text-sm text-slate-600 hover:underline">{{ __('Kembali kepada asal') }}</button>
        <button type="button" wire:click="recalculate" wire:confirm="{{ __('Kira semula gred semua keputusan yang telah disimpan?') }}" class="text-sm text-slate-600 hover:underline">{{ __('Kira semula semua keputusan') }}</button>
    </div>
</div>