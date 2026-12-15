<div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
    <div class="mb-5 flex items-center gap-3">
        <a href="{{ route('students') }}" class="rounded-lg bg-slate-100 px-3 py-2 text-sm hover:bg-slate-200">&larr; {{ __('Kembali') }}</a>
        <h2 class="text-xl font-bold">{{ $userId ? __('Maklumat Pelajar') : __('Tambah Pelajar Baru') }}</h2>
    </div>

    <form wire:submit="save" class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium" for="nama">{{ __('Nama Penuh') }} <span class="text-red-500">*</span></label>
            <input id="nama" type="text" wire:model="nama" placeholder="{{ __('Masukkan nama penuh') }}" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
            @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="ic">{{ __('Nombor IC (pilihan)') }}</label>
            <input id="ic" type="text" wire:model="ic" placeholder="{{ __('Contoh: 123456-78-9012') }}" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
            <p class="mt-1 text-xs text-slate-500">{{ __('Format: 12 digit (dengan atau tanpa sempang)') }}</p>
            @error('ic') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="umur">{{ __('Umur') }} <span class="text-red-500">*</span></label>
            <input id="umur" type="text" wire:model="umur" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
            @error('umur') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="telefon">{{ __('Nombor Telefon (untuk log masuk)') }} <span class="text-red-500">*</span></label>
            <input id="telefon" type="text" wire:model="telefon" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
            <p class="mt-1 text-xs text-slate-500">{{ __('Contoh: 012-3456789 atau 0123456789') }}</p>
            @error('telefon') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="sm:col-span-2">
            <label class="mb-1 block text-sm font-medium" for="alamat">{{ __('Alamat') }}</label>
            <textarea id="alamat" rows="3" wire:model="alamat" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600"></textarea>
            @error('alamat') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="kelas_id">{{ __('Kelas') }}</label>
            <select id="kelas_id" wire:model="kelas_id" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
                <option value="">{{ __('Pilih Kelas (Pilihan)') }}</option>
                @foreach ($classes as $k)<option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>@endforeach
            </select>
            @error('kelas_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="tarikh_daftar">{{ __('Tarikh Daftar') }} <span class="text-red-500">*</span></label>
            <input id="tarikh_daftar" type="date" wire:model="tarikh_daftar" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
            @error('tarikh_daftar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="email">{{ __('Email') }}</label>
            <input id="email" type="email" wire:model="email" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="password">{{ __('Kata Laluan') }}</label>
            <input id="password" type="password" wire:model="password" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
            <p class="mt-1 text-xs text-slate-500">{{ __('Wajib semasa tambah. Kosongkan semasa kemas kini jika tidak mahu tukar. Minimum 5 aksara.') }}</p>
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="status">{{ __('Status') }} <span class="text-red-500">*</span></label>
            <select id="status" wire:model="status" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
                @foreach ($statuses as $key => $label)<option value="{{ $key }}">{{ __($label) }}</option>@endforeach
            </select>
            @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        @if ($editable)
            <div class="flex items-center justify-between gap-3 sm:col-span-2">
                <div>
                    @if ($userId)
                        <button type="button" wire:click="delete" wire:confirm="{{ __('Padam pelajar ini? Semua rekod kehadiran, keputusan dan yuran akan turut dipadam.') }}" class="rounded-lg border border-red-300 px-4 py-2 text-sm text-red-600 hover:bg-red-50">{{ __('Padam') }}</button>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('students') }}" class="text-sm font-semibold">{{ __('Batal') }}</a>
                    <button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ $userId ? __('Simpan') : __('Tambah Pelajar') }}</button>
                </div>
            </div>
        @endif
    </form>
</div>