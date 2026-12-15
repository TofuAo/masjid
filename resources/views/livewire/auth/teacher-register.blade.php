<div>
    <h2 class="mb-1 text-center text-lg font-semibold">{{ __('Pendaftaran Guru') }}</h2>
    <p class="mb-5 text-center text-sm text-slate-500">{{ __('Sila isi maklumat di bawah. Permohonan anda akan dihantar untuk kelulusan pentadbir.') }}</p>
    <div class="mb-5 rounded-lg border border-blue-100 bg-blue-50 p-4 text-sm text-blue-900">
        <p class="mb-1 font-semibold">{{ __('Maklumat Penting:') }}</p>
        <ul class="list-disc space-y-0.5 pl-5">
            <li>{{ __('Permohonan anda akan ditinjau oleh pentadbir sebelum diluluskan') }}</li>
            <li>{{ __('Sila pastikan semua maklumat yang diisi adalah tepat') }}</li>
            <li>{{ __('Anda akan dimaklumkan selepas permohonan diluluskan') }}</li>
            <li>{{ __('Medan yang bertanda (*) adalah wajib diisi') }}</li>
        </ul>
    </div>
    <form wire:submit="register" class="space-y-4">
        <div>
            <label class="mb-1 block text-sm font-medium" for="nama">{{ __('Nama Penuh') }} <span class="text-red-500">*</span></label>
            <input id="nama" type="text" wire:model="nama" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium" for="telefon">{{ __('Nombor Telefon') }} <span class="text-red-500">*</span></label>
                <input id="telefon" type="text" wire:model="telefon" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('telefon') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium" for="email">{{ __('Emel (Pilihan)') }}</label>
                <input id="email" type="email" wire:model="email" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>
        <div>
            <p class="mb-2 text-sm font-medium">{{ __('Kepakaran') }} <span class="text-red-500">*</span></p>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                @foreach ($specialties as $s)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" value="{{ $s }}" wire:model.live="kepakaran" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                        {{ $s }}
                    </label>
                @endforeach
            </div>
            @error('kepakaran') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            @if (count($kepakaran))
                <div class="mt-3 rounded-lg bg-emerald-50 p-3 text-sm">
                    <p class="mb-1 font-semibold text-emerald-900">{{ __('Kepakaran dipilih:') }}</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($kepakaran as $s)
                            <span class="rounded bg-emerald-100 px-2 py-0.5 text-xs text-emerald-800">{{ $s }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium" for="password">{{ __('Kata Laluan') }} <span class="text-red-500">*</span></label>
                <input id="password" type="password" wire:model="password" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium" for="password_confirmation">{{ __('Sahkan Kata Laluan') }} <span class="text-red-500">*</span></label>
                <input id="password_confirmation" type="password" wire:model="password_confirmation" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('password_confirmation') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>
        <p class="-mt-2 text-xs text-slate-500">{{ __('Kata laluan mestilah sekurang-kurangnya 5 aksara') }}</p>
        <button type="submit" class="w-full rounded-lg bg-emerald-600 py-2.5 font-semibold text-white hover:bg-emerald-700">{{ __('Hantar Permohonan') }}</button>
    </form>
    <p class="mt-5 text-center text-sm">{{ __('Sudah ada akaun?') }} <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:underline">{{ __('Log Masuk') }}</a></p>
</div>