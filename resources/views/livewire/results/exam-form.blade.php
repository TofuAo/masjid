<div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
    <div class="mb-5 flex items-center gap-3">
        <a href="{{ route('exams') }}" class="rounded-lg bg-slate-100 px-3 py-2 text-sm hover:bg-slate-200">&larr; {{ __('Kembali') }}</a>
        <h2 class="text-xl font-bold">{{ $examId ? __('Edit Peperiksaan') : __('Tambah Peperiksaan') }}</h2>
    </div>
    @if ($error)<div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $error }}</div>@endif

    <form wire:submit="save" class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium" for="kelas_id">{{ __('Kelas') }} <span class="text-red-500">*</span></label>
            <select id="kelas_id" wire:model="kelas_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                <option value="">{{ __('Pilih kelas') }}</option>
                @foreach ($classes as $k)<option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>@endforeach
            </select>
            @error('kelas_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="subject">{{ __('Subjek / Modul') }} <span class="text-red-500">*</span></label>
            <input id="subject" type="text" wire:model="subject" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            @error('subject') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="tarikh_exam">{{ __('Tarikh') }} <span class="text-red-500">*</span></label>
            <input id="tarikh_exam" type="date" wire:model="tarikh_exam" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            @error('tarikh_exam') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="semester">{{ __('Semester') }}</label>
            <select id="semester" wire:model="semester" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                <option value="">-</option><option value="1">1</option><option value="2">2</option>
            </select>
            @error('semester') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="tahun">{{ __('Tahun') }}</label>
            <input id="tahun" type="text" wire:model="tahun" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            @error('tahun') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-between gap-3 sm:col-span-2">
            <div>@if ($examId)<button type="button" wire:click="delete" wire:confirm="{{ __('Padam peperiksaan ini?') }}" class="rounded-lg border border-red-300 px-4 py-2 text-sm text-red-600 hover:bg-red-50">{{ __('Padam') }}</button>@endif</div>
            <div class="flex items-center gap-3">
                <a href="{{ route('exams') }}" class="text-sm font-semibold">{{ __('Batal') }}</a>
                <button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ __('Simpan') }}</button>
            </div>
        </div>
    </form>
</div>