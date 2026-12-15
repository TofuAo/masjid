<div>
    <h2 class="mb-4 text-center text-lg font-semibold">{{ __('Tetapkan Kata Laluan Baharu') }}</h2>

    @if ($error)
        <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $error }}</div>
    @endif

    <form wire:submit="resetPassword" class="space-y-4">
        <div>
            <label class="mb-1 block text-sm font-medium" for="email">{{ __('E-mel') }}</label>
            <input id="email" type="email" wire:model="email" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="password">{{ __('Kata Laluan Baharu') }}</label>
            <input id="password" type="password" wire:model="password" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand">
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="password_confirmation">{{ __('Sahkan Kata Laluan') }}</label>
            <input id="password_confirmation" type="password" wire:model="password_confirmation" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand">
            @error('password_confirmation') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="w-full rounded-lg bg-emerald-600 py-2.5 font-semibold text-white hover:bg-emerald-700">{{ __('Simpan') }}</button>
    </form>
</div>