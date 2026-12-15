<div class="mx-auto max-w-3xl space-y-6">
    <h2 class="text-2xl font-bold">{{ __('Hubungi Kami') }}</h2>

    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque text-sm">
        <p class="font-semibold">{{ $info['nama'] ?? 'Masjid Negeri Sultan Ahmad 1' }}</p>
        @if (! empty($info['alamat']))<p class="text-slate-600">{{ $info['alamat'] }}</p>@endif
        @if (! empty($info['telefon']))<p class="text-slate-600">{{ __('Telefon') }}: {{ $info['telefon'] }}</p>@endif
        @if (! empty($info['emel']))<p class="text-slate-600">{{ __('E-mel') }}: {{ $info['emel'] }}</p>@endif
    </div>

    @if ($isAdmin)
        <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
            <h3 class="mb-3 text-lg font-semibold">{{ __('Mesej diterima') }}</h3>
            <ul class="divide-y divide-emerald-100 text-sm">
                @forelse ($messages as $m)
                    <li class="py-3" wire:key="cm-{{ $m->id }}">
                        <div class="flex items-start justify-between gap-3">
                            <div><p class="font-semibold">{{ $m->subject }} @unless ($m->read_at)<span class="ml-2 rounded bg-red-100 px-2 py-0.5 text-xs text-red-700">{{ __('Baharu') }}</span>@endunless</p>
                                <p class="text-xs text-slate-500">{{ $m->user?->nama }} - {{ $m->created_at?->format('d/m/Y H:i') }}</p></div>
                            @unless ($m->read_at)<button type="button" wire:click="markRead({{ $m->id }})" class="text-xs font-semibold text-emerald-700 hover:underline">{{ __('Tandakan dibaca') }}</button>@endunless
                        </div>
                        <p class="mt-1 whitespace-pre-line text-slate-700">{{ $m->message }}</p>
                    </li>
                @empty
                    <li class="py-6 text-center text-slate-500">{{ __('Tiada mesej.') }}</li>
                @endforelse
            </ul>
        </div>
    @else
        <form wire:submit="send" class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque space-y-4">
            @if ($sent)<div class="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ __('Mesej anda telah dihantar.') }}</div>@endif
            <div><label class="mb-1 block text-sm font-medium">{{ __('Tajuk') }}</label><input type="text" wire:model="subject" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">@error('subject')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-1 block text-sm font-medium">{{ __('Mesej') }}</label><textarea rows="5" wire:model="message" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"></textarea>@error('message')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div class="text-right"><button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ __('Hantar') }}</button></div>
        </form>
    @endif
</div>