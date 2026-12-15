<div class="rounded-xl border border-brand-border bg-white p-6 shadow-sm">
    <h2 class="mb-4 text-xl font-semibold">{{ __('Pengguna') }}</h2>

    @if ($tempPassword)
        <div class="mb-4 rounded-lg border border-amber-300 bg-amber-50 p-4 text-sm">
            <p class="font-semibold">{{ __('Kata laluan sementara (dipaparkan sekali sahaja):') }}</p>
            <p class="my-1 font-mono text-lg">{{ $tempPassword }}</p>
            <p>{{ __('Berikan kepada pengguna. Mereka mesti menukarnya semasa log masuk seterusnya.') }}</p>
        </div>
    @endif

    <div class="mb-4 flex flex-wrap gap-3">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('Cari nama atau IC') }}" class="rounded-lg border border-gray-300 px-3 py-2">
        <select wire:model.live="role" class="rounded-lg border border-gray-300 px-3 py-2">
            <option value="">{{ __('Semua peranan') }}</option>
            <option value="admin">Admin</option>
            <option value="teacher">{{ __('Guru') }}</option>
            <option value="student">{{ __('Pelajar') }}</option>
            <option value="pic">PIC</option>
        </select>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-brand-mint">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">{{ __('Nama') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">{{ __('Peranan') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">{{ __('Status') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">{{ __('E-mel') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $row)
                    <tr class="border-t border-brand-border" wire:key="user-{{ $row->id }}">
                        <td class="px-4 py-3">{{ $row->nama }}</td>
                        <td class="px-4 py-3">{{ $row->role }}</td>
                        <td class="px-4 py-3">{{ $row->status }}</td>
                        <td class="px-4 py-3">
                            @if ($row->email) {{ $row->email }} @else <span class="text-amber-700">{{ __('tiada e-mel') }}</span> @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <button wire:click="resetPassword({{ $row->id }})"
                                    wire:confirm="{{ __('Tetapkan kata laluan sementara untuk') }} {{ $row->nama }}?"
                                    class="rounded-lg bg-slate-700 px-3 py-1.5 text-white hover:bg-slate-600">{{ __('Kata laluan sementara') }}</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>