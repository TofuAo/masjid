<div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
    <div class="mb-5 flex flex-wrap items-center gap-3">
        <a href="{{ route('exams') }}" class="rounded-lg bg-slate-100 px-3 py-2 text-sm hover:bg-slate-200">&larr; {{ __('Kembali') }}</a>
        <div>
            <h2 class="text-xl font-bold">{{ $exam->subject }} - {{ $exam->kelas?->nama_kelas }}</h2>
            <p class="text-sm text-slate-500">{{ date('d/m/Y', strtotime($exam->tarikh_exam)) }} - {{ $exam->released ? __('Dilepaskan') : __('Belum dilepaskan') }}</p>
        </div>
    </div>

    @if ($error)<div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $error }}</div>@endif
    @if ($saved)<div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ $saved }}</div>@endif

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-900"><tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-300">{{ __('Pelajar') }}</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-300">{{ __('Markah') }} (0-100)</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-300">{{ __('Gred') }}</th>
            </tr></thead>
            <tbody>
                @forelse ($students as $s)
                    <tr class="border-b border-slate-200" wire:key="mk-{{ $s->user_id }}">
                        <td class="px-4 py-3 font-medium">{{ $s->user->nama }}</td>
                        <td class="px-4 py-3"><input type="text" inputmode="numeric" wire:model.live.debounce.300ms="marks.{{ $s->user_id }}" class="w-24 rounded-lg border border-gray-300 px-2 py-1"></td>
                        <td class="px-4 py-3 font-semibold">{{ $preview[$s->user_id] ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-10 text-center text-slate-500">{{ __('Tiada pelajar dalam kelas ini.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if (count($students))
        <div class="mt-5 text-right"><button type="button" wire:click="save" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ __('Simpan Markah') }}</button></div>
    @endif
</div>