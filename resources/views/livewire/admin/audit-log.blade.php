<div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
    <h2 class="mb-1 text-2xl font-bold">{{ __('Log Audit') }}</h2>
    <p class="mb-4 text-sm text-slate-500">{{ __('Rekod siapa melakukan apa. Kata laluan, nombor telefon dan alamat tidak disimpan di sini.') }}</p>

    <div class="mb-4 flex flex-wrap gap-3">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('Cari...') }}" class="min-w-[12rem] flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500">
        <select wire:model.live="action" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500"><option value="">{{ __('Semua tindakan') }}</option>@foreach ($actions as $a)<option value="{{ $a }}">{{ $a }}</option>@endforeach</select>
        <input type="date" wire:model.live="from" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500"><input type="date" wire:model.live="to" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500">
    </div>

    <div class="overflow-x-auto"><table class="min-w-full text-sm">
        <thead class="bg-slate-900"><tr>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Masa') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Pengguna') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Tindakan') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Butiran') }}</th>
        </tr></thead>
        <tbody>
            @forelse ($rows as $r)
                <tr class="border-b border-slate-200 align-top" wire:key="au-{{ $r->id }}">
                    <td class="whitespace-nowrap px-4 py-3">{{ $r->created_at?->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3">{{ $r->user?->nama ?? '-' }}</td>
                    <td class="px-4 py-3 font-mono text-xs">{{ $r->action }}</td>
                    <td class="px-4 py-3">{{ $r->summary }}
                        @if (! empty($r->details['changes']))
                            <div class="mt-1 text-xs text-slate-500">@foreach ($r->details['changes'] as $field => [$old, $new]){{ $field }}: {{ is_scalar($old) ? $old : '' }} &rarr; {{ is_scalar($new) ? $new : '' }}@if (! $loop->last); @endif @endforeach</div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">{{ __('Tiada rekod.') }}</td></tr>
            @endforelse
        </tbody>
    </table></div>
    <div class="mt-4">{{ $rows->links() }}</div>
</div>