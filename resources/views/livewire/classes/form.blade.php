<div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
    <div class="mb-5 flex items-center gap-3">
        <a href="{{ route('classes') }}" class="rounded-lg bg-slate-100 px-3 py-2 text-sm hover:bg-slate-200">&larr; {{ __('Kembali') }}</a>
        <h2 class="text-xl font-bold">{{ $kelasId ? __('Maklumat Kelas') : __('Tambah Kelas Baru') }}</h2>
    </div>

    @if ($error)<div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $error }}</div>@endif
    @if ($kelasId)<p class="mb-4 text-sm text-slate-500">{{ __('Bilangan pelajar semasa') }}: {{ $studentCount }}</p>@endif

    <form wire:submit="save" class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium" for="nama_kelas">{{ __('Nama Kelas') }} <span class="text-red-500">*</span></label>
            <input id="nama_kelas" type="text" wire:model="nama_kelas" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
            @error('nama_kelas') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="level">{{ __('Tahap') }}</label>
            <input id="level" type="text" wire:model="level" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
            @error('level') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="guru_id">{{ __('Guru') }}</label>
            <select id="guru_id" wire:model="guru_id" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
                <option value="">{{ __('(belum ditetapkan)') }}</option>
                @foreach ($teachers as $t)<option value="{{ $t->id }}">{{ $t->nama }}</option>@endforeach
            </select>
            @error('guru_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="jadual">{{ __('Jadual (contoh: Isnin & Rabu, 8:00 malam)') }}</label>
            <input id="jadual" type="text" wire:model="jadual" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
            @error('jadual') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="sm:col-span-2">
            <p class="mb-2 text-sm font-medium">{{ __('Hari Kelas') }}</p>
            <div class="flex flex-wrap gap-4">
                @foreach ($days as $day)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" value="{{ $day }}" wire:model="sessions" @disabled(! $editable) class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                        {{ $day }}
                    </label>
                @endforeach
            </div>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="yuran">{{ __('Yuran Bulanan (RM)') }} <span class="text-red-500">*</span></label>
            <input id="yuran" type="text" wire:model="yuran" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
            @error('yuran') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="kapasiti">{{ __('Kapasiti') }} <span class="text-red-500">*</span></label>
            <input id="kapasiti" type="text" wire:model="kapasiti" @disabled(! $editable) class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 disabled:bg-slate-100 disabled:text-slate-600">
            @error('kapasiti') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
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
                    @if ($kelasId)
                        <button type="button" wire:click="delete" wire:confirm="{{ __('Padam kelas ini?') }}" class="rounded-lg border border-red-300 px-4 py-2 text-sm text-red-600 hover:bg-red-50">{{ __('Padam') }}</button>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('classes') }}" class="text-sm font-semibold">{{ __('Batal') }}</a>
                    <button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ $kelasId ? __('Simpan') : __('Tambah Kelas') }}</button>
                </div>
            </div>
        @endif
    </form>
</div>