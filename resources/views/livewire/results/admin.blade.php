@php
    $gradePill = fn ($g) => str_starts_with($g, 'A') ? 'bg-emerald-100 text-emerald-800' : (str_starts_with($g, 'B') ? 'bg-blue-100 text-blue-700' : (str_starts_with($g, 'C') ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700'));
@endphp
<div class="space-y-6">
    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
        <h2 class="text-2xl font-bold">{{ __('Keputusan Peperiksaan') }}</h2>
        <p class="mb-5 text-sm text-slate-500">{{ __('Lihat keputusan peperiksaan mengikut semester dan tahun.') }}</p>

        <div class="flex flex-wrap items-center gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('Cari pelajar...') }}" class="min-w-[10rem] flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500">
            <select wire:model.live="examId" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500">
                <option value="">{{ __('Semua Peperiksaan') }}</option>
                @foreach ($exams as $e)<option value="{{ $e->id }}">{{ $e->subject }} ({{ $e->kelas?->nama_kelas }})</option>@endforeach
            </select>
            <select wire:model.live="tahun" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500">
                <option value="">{{ __('Semua Tahun') }}</option>
                @foreach ($years as $y)<option value="{{ $y }}">{{ $y }}</option>@endforeach
            </select>
            <select wire:model.live="semester" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500">
                <option value="">{{ __('Semua Semester') }}</option>
                <option value="1">{{ __('Semester') }} 1</option><option value="2">{{ __('Semester') }} 2</option>
            </select>
            <select wire:model.live="gred" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500">
                <option value="">{{ __('Semua Gred') }}</option>
                @foreach ($grades as $g)<option value="{{ $g }}">{{ $g }}</option>@endforeach
            </select>
            @if ($isAdmin)<a href="{{ route('results.grades') }}" class="rounded-lg border border-emerald-300 px-3 py-2 text-sm text-emerald-700 hover:bg-emerald-50">{{ __('Tetapkan Gred') }}</a>@endif
            <a href="{{ route('exams') }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">+ {{ __('Tambah Keputusan') }}</a>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="flex items-center gap-4 rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 text-blue-600"><x-icon name="doc" /></span><div><p class="text-sm font-medium">{{ __('Jumlah Keputusan') }}</p><p class="text-2xl font-bold">{{ $stats['total'] }}</p></div></div>
        <div class="flex items-center gap-4 rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><span class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600"><x-icon name="trend" /></span><div><p class="text-sm font-medium">{{ __('Lulus') }}</p><p class="text-2xl font-bold">{{ $stats['pass'] }}</p></div></div>
        <div class="flex items-center gap-4 rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><span class="flex h-10 w-10 items-center justify-center rounded-lg bg-red-100 text-red-600"><x-icon name="x" /></span><div><p class="text-sm font-medium">{{ __('Gagal') }}</p><p class="text-2xl font-bold">{{ $stats['fail'] }}</p></div></div>
        <div class="flex items-center gap-4 rounded-xl border border-emerald-100 bg-white p-4 shadow-mosque"><span class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600"><x-icon name="check" /></span><div><p class="text-sm font-medium">{{ __('Purata Markah') }}</p><p class="text-2xl font-bold">{{ $stats['avg'] }}</p></div></div>
    </div>

    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
        <h3 class="mb-1 text-lg font-semibold">{{ __('Senarai Keputusan') }} ({{ $stats['total'] }})</h3>
        <p class="mb-4 text-sm text-slate-500">{{ __('Menunjukkan') }} {{ $rows->count() }} {{ __('daripada') }} {{ $stats['total'] }} {{ __('keputusan') }}</p>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50"><tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Pelajar') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Peperiksaan') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Kelas') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Tarikh') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Markah') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Gred') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Status') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">{{ __('Dilepaskan') }}</th>
                </tr></thead>
                <tbody>
                    @forelse ($rows as $r)
                        <tr class="border-t border-slate-100" wire:key="res-{{ $r->id }}">
                            <td class="px-4 py-3 font-medium">{{ $r->student?->nama }}</td>
                            <td class="px-4 py-3">{{ $r->exam?->subject }}</td>
                            <td class="px-4 py-3">{{ $r->exam?->kelas?->nama_kelas }}</td>
                            <td class="px-4 py-3">{{ $r->exam?->tarikh_exam ? date('d/m/Y', strtotime($r->exam->tarikh_exam)) : '-' }}</td>
                            <td class="px-4 py-3">{{ $r->markah }}</td>
                            <td class="px-4 py-3"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $gradePill($r->gred) }}">{{ $r->gred }}</span></td>
                            <td class="px-4 py-3">{{ $r->status === 'lulus' ? __('Lulus') : __('Gagal') }}</td>
                            <td class="px-4 py-3">{{ $r->exam?->released ? __('Ya') : __('Belum') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-10 text-center text-slate-500">{{ __('Tiada keputusan ditemui') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $rows->links() }}</div>
    </div>
</div>