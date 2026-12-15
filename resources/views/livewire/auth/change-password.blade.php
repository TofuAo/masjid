<div class="mx-auto max-w-md">
    <h2 class="mb-2 text-xl font-semibold">{{ __('Tukar Kata Laluan') }}</h2>
    @if (auth()->user()->must_change_password)
        <p class="mb-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-900">{{ __('Anda mesti menukar kata laluan sementara sebelum meneruskan.') }}</p>
    @endif

    <form wire:submit="save" class="space-y-4 rounded-xl border border-brand-border bg-white p-6 shadow-sm">
        <div>
            <label class="mb-1 block text-sm font-medium" for="current">{{ __('Kata Laluan Semasa') }}</label>
            <input id="current" type="password" wire:model="current" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand">
            @error('current') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="password">{{ __('Kata Laluan Baharu') }}</label>
            <input id="password" type="password" wire:model="password" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand">
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="password_confirmation">{{ __('Sahkan Kata Laluan Baharu') }}</label>
            <input id="password_confirmation" type="password" wire:model="password_confirmation" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand">
            @error('password_confirmation') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="w-full rounded-lg bg-emerald-600 py-2.5 font-semibold text-white hover:bg-emerald-700">{{ __('Simpan') }}</button>
    </form>
</div>