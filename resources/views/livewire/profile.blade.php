<div class="mx-auto max-w-lg">
    <h2 class="mb-4 text-xl font-semibold">{{ __('Profil Saya') }}</h2>

    @if ($saved)
        <div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ __('Profil dikemas kini.') }}</div>
    @endif

    <div class="mb-4 rounded-xl border border-emerald-100 bg-white p-4 text-sm shadow-mosque">
        <p><span class="text-slate-500">{{ __('Nama') }}:</span> {{ $user->nama }}</p>
    </div>

    <form wire:submit="save" class="space-y-4 rounded-xl border border-emerald-100 bg-white p-6 shadow-mosque">
        <div>
            <label class="mb-1 block text-sm font-medium" for="email">{{ __('E-mel') }}</label>
            <input id="email" type="email" wire:model="email" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="telefon">{{ __('No. Telefon (digunakan untuk log masuk)') }}</label>
            <input id="telefon" type="text" wire:model="telefon" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            @error('telefon') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="ic">{{ __('No. IC (12 digit, pilihan)') }}</label>
            <input id="ic" type="text" wire:model="ic" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            @error('ic') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="umur">{{ __('Umur') }}</label>
            <input id="umur" type="text" wire:model="umur" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            @error('umur') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="alamat">{{ __('Alamat') }}</label>
            <textarea id="alamat" rows="3" wire:model="alamat" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"></textarea>
            @error('alamat') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="w-full rounded-lg bg-emerald-600 py-2.5 font-semibold text-white hover:bg-emerald-700">{{ __('Simpan') }}</button>
    </form>

    <p class="mt-4 text-sm"><a href="{{ route('password.change') }}" class="text-emerald-700 hover:underline">{{ __('Tukar kata laluan') }}</a></p>
</div>