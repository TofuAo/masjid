<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div><h2 class="text-2xl font-bold">{{ __('Pengumuman') }}</h2><p class="text-slate-500">{{ __('Berita dan makluman daripada pentadbir.') }}</p></div>
        @if ($isAdmin)<button type="button" wire:click="create" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">+ {{ __('Pengumuman Baru') }}</button>@endif
    </div>

    @if ($showForm)
        <form wire:submit="save" class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2"><label class="mb-1 block text-sm font-medium">{{ __('Tajuk') }}</label><input type="text" wire:model="title" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">@error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div class="sm:col-span-2"><label class="mb-1 block text-sm font-medium">{{ __('Kandungan') }}</label><textarea rows="4" wire:model="content" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"></textarea>@error('content')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-1 block text-sm font-medium">{{ __('Untuk') }}</label>
                <select wire:model="audience" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">@foreach ($audiences as $k => $label)<option value="{{ $k }}">{{ __($label) }}</option>@endforeach</select></div>
            <div><label class="mb-1 block text-sm font-medium">{{ __('Keutamaan') }}</label>
                <select wire:model="priority" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"><option value="normal">{{ __('Biasa') }}</option><option value="penting">{{ __('Penting') }}</option></select></div>
            <div><label class="mb-1 block text-sm font-medium">{{ __('Status') }}</label>
                <select wire:model="status" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"><option value="draf">{{ __('Draf') }}</option><option value="diterbitkan">{{ __('Diterbitkan') }}</option></select></div>
            <div class="flex items-end justify-end gap-3">
                <button type="button" wire:click="cancel" class="text-sm font-semibold">{{ __('Batal') }}</button>
                <button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ __('Simpan') }}</button>
            </div>
        </form>
    @endif

    <div class="space-y-3">
        @forelse ($items as $a)
            <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque" wire:key="an-{{ $a->id }}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-semibold">
                            @if ($a->priority === 'penting')<span class="mr-2 rounded bg-red-100 px-2 py-0.5 text-xs text-red-700">{{ __('Penting') }}</span>@endif{{ $a->title }}
                        </h3>
                        <p class="text-xs text-slate-500">{{ $a->published_at?->format('d/m/Y') ?? __('Draf') }} - {{ __($audiences[$a->audience] ?? $a->audience) }}@if ($isAdmin) - {{ $a->status === 'diterbitkan' ? __('Diterbitkan') : __('Draf') }}@endif</p>
                    </div>
                    @if ($isAdmin)
                        <div class="flex gap-3 text-sm">
                            <button type="button" wire:click="edit({{ $a->id }})" class="font-semibold text-emerald-700 hover:underline">{{ __('Edit') }}</button>
                            <button type="button" wire:click="delete({{ $a->id }})" wire:confirm="{{ __('Padam pengumuman ini?') }}" class="font-semibold text-red-600 hover:underline">{{ __('Padam') }}</button>
                        </div>
                    @endif
                </div>
                <p class="mt-3 whitespace-pre-line text-slate-700">{{ $a->content }}</p>
            </div>
        @empty
            <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque text-center text-slate-500">{{ __('Tiada pengumuman.') }}</div>
        @endforelse
    </div>
</div>