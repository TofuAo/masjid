<div>
    <h2 class="mb-4 text-center text-lg font-semibold">{{ __('Lupa Kata Laluan') }}</h2>

    @if ($sent)
        <div class="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">
            {{ __('Jika akaun ini mempunyai e-mel, pautan untuk menetapkan semula kata laluan telah dihantar.') }}
            {{ __('Jika anda tidak menerima e-mel, sila hubungi admin untuk kata laluan sementara.') }}
        </div>
    @else
        <form wire:submit="send" class="space-y-4">
            <div>
                <label class="mb-1 block text-sm font-medium" for="telefon">{{ __('No. Telefon') }}</label>
                <input id="telefon" type="text" wire:model="telefon" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand">
                @error('telefon') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full rounded-lg bg-emerald-600 py-2.5 font-semibold text-white hover:bg-emerald-700">{{ __('Hantar pautan') }}</button>
        </form>
    @endif

    <p class="mt-5 text-center text-sm"><a href="{{ route('login') }}" class="text-emerald-700 hover:underline">{{ __('Kembali ke log masuk') }}</a></p>
</div>