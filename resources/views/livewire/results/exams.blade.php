<div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold">{{ __('Peperiksaan') }}</h2>
            <p class="text-sm text-slate-500">{{ __('Cipta peperiksaan, masukkan markah, kemudian lepaskan keputusan kepada pelajar.') }}</p>
        </div>
        @if ($isAdmin)
            <a href="{{ route('exams.create') }}" class="rounded-lg bg-green-600 px-4 py-2 font-semibold text-white hover:bg-green-700">+ {{ __('Tambah Peperiksaan') }}</a>
        @endif
    </div>

    @if ($message)<div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ $message }}</div>@endif

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-900"><tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-300">{{ __('Subjek') }}</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-300">{{ __('Kelas') }}</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-300">{{ __('Tarikh') }}</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-300">{{ __('Semester') }}</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-300">{{ __('Markah') }}</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-300">{{ __('Keputusan') }}</th>
                <th class="px-4 py-3"></th>
            </tr></thead>
            <tbody>
                @forelse ($exams as $e)
                    <tr class="border-b border-slate-200" wire:key="exam-{{ $e->id }}">
                        <td class="px-4 py-3 font-medium">{{ $e->subject }}</td>
                        <td class="px-4 py-3">{{ $e->kelas?->nama_kelas }}</td>
                        <td class="px-4 py-3">{{ date('d/m/Y', strtotime($e->tarikh_exam)) }}</td>
                        <td class="px-4 py-3">{{ $e->semester ? $e->semester.' / ' : '' }}{{ $e->tahun ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $entered[$e->id] ?? 0 }}/{{ $expected[$e->kelas_id] ?? 0 }}</td>
                        <td class="px-4 py-3 text-xs font-semibold {{ $e->released ? 'text-emerald-700' : 'text-amber-600' }}">{{ $e->released ? __('Dilepaskan') : __('Belum dilepaskan') }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            @if ($canEnter)<a href="{{ route('results.entry', $e->id) }}" class="font-semibold text-green-600 hover:underline">{{ __('Markah') }}</a>@endif
                            @if ($isAdmin)
                                <button type="button" wire:click="toggleRelease({{ $e->id }})" class="ml-3 font-semibold text-emerald-700 hover:underline">{{ $e->released ? __('Tarik balik') : __('Lepaskan keputusan') }}</button>
                                <a href="{{ route('exams.edit', $e->id) }}" class="ml-3 font-semibold text-slate-600 hover:underline">{{ __('Edit') }}</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">{{ __('Tiada peperiksaan.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>