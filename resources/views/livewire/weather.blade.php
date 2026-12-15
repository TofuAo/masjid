<div class="space-y-6">
    <h2 class="text-2xl font-bold">{{ __('Cuaca') }}</h2>
    @if ($data)
        <div class="rounded-xl bg-gradient-to-br from-sky-500 to-emerald-600 p-6 text-white shadow-lg">
            <p class="text-sm opacity-90">{{ __('Cuaca semasa di masjid') }}</p>
            <p class="mt-1 text-5xl font-bold">{{ round($data['temp']) }}&deg;C</p>
            <p class="mt-1 text-lg">{{ __($data['text']) }}</p>
            <p class="mt-3 text-sm opacity-90">{{ __('Kelembapan') }} {{ $data['humidity'] }}% &middot; {{ __('Angin') }} {{ $data['wind'] }} km/j</p>
        </div>
        <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
            <h3 class="mb-3 text-lg font-semibold">{{ __('Ramalan 5 hari') }}</h3>
            <div class="grid gap-3 sm:grid-cols-5">
                @foreach ($data['days'] as $d)
                    <div class="rounded-lg bg-emerald-50 p-3 text-center text-sm">
                        <p class="font-semibold">{{ date('d/m', strtotime($d['date'])) }}</p>
                        <p>{{ __($d['text']) }}</p>
                        <p class="mt-1 text-slate-600">{{ round($d['min']) }}&deg; - {{ round($d['max']) }}&deg;</p>
                        <p class="text-xs text-slate-500">{{ __('Hujan') }} {{ $d['rain'] ?? 0 }}%</p>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque text-center text-slate-500">{{ __('Data cuaca tidak dapat dimuatkan. Semak sambungan internet.') }}</div>
    @endif
</div>