<div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-2xl font-bold">{{ __('Notifikasi') }}</h2>
        <button type="button" wire:click="markAll" class="text-sm font-semibold text-emerald-700 hover:underline">{{ __('Tandakan semua telah dibaca') }}</button>
    </div>
    <ul class="divide-y divide-emerald-100">
        @forelse ($items as $n)
            <li wire:key="nt-{{ $n->id }}">
                <button type="button" wire:click="open({{ $n->id }})" class="flex w-full items-start gap-3 py-3 text-left hover:bg-emerald-50">
                    <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full {{ $n->read_at ? 'bg-slate-200' : 'bg-red-500' }}"></span>
                    <span class="min-w-0 flex-1">
                        <span class="block font-medium {{ $n->read_at ? 'text-slate-600' : '' }}">{{ $n->title }}</span>
                        @if ($n->body)<span class="block text-sm text-slate-500">{{ $n->body }}</span>@endif
                    </span>
                    <span class="text-xs text-slate-400">{{ $n->created_at?->format('d/m/Y H:i') }}</span>
                </button>
            </li>
        @empty
            <li class="py-10 text-center text-slate-500">{{ __('Tiada notifikasi.') }}</li>
        @endforelse
    </ul>
</div>