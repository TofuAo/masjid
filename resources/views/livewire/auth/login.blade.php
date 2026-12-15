<div>
    <h2 class="mb-1 text-center text-lg font-semibold">{{ __('Log Masuk') }}</h2>
    <p class="mb-5 text-center text-sm text-slate-500">{{ __('Masukkan nombor telefon dan kata laluan anda.') }}</p>

    @if ($error)
        <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $error }}</div>
    @endif

    <form wire:submit="login" class="space-y-4">
        <div>
            <label class="mb-1 block text-sm font-medium" for="telefon">{{ __('No. Telefon') }}</label>
            <input id="telefon" type="text" wire:model="telefon" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand">
            @error('telefon') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="password">{{ __('Kata Laluan') }}</label>
            <input id="password" type="password" wire:model="password" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand">
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="w-full rounded-lg bg-emerald-600 py-2.5 font-semibold text-white hover:bg-emerald-700">{{ __('Log Masuk') }}</button>
    </form>

    <div class="mt-5 space-y-1 text-center text-sm">
        <p><a href="{{ route('password.request') }}" class="text-emerald-700 hover:underline">{{ __('Lupa kata laluan') }}</a></p>
        <p>{{ __('Belum ada akaun?') }}
            <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:underline">{{ __('Daftar pelajar') }}</a>
            <span class="text-slate-400">|</span>
            <a href="{{ route('register.teacher') }}" class="font-semibold text-emerald-700 hover:underline">{{ __('Daftar guru') }}</a>
        </p>
    </div>
</div>