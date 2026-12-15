<div class="space-y-6">
    <h2 class="text-2xl font-bold">{{ __('Waktu Solat') }}</h2>
    @if ($data)
        <div class="rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-800 p-6 text-white shadow-lg">
            <p class="text-sm opacity-90">{{ $data['date'] }} @if ($data['hijri']) &middot; {{ $data['hijri'] }} @endif &middot; {{ __('Zon') }} {{ $data['zone'] }}</p>
            <p class="mt-2 text-lg">{{ $next ? __('Waktu seterusnya').': '.$next.' '.$data['times'][$next] : __('Semua waktu solat hari ini telah berlalu.') }}</p>
        </div>
        <div class="grid gap-3 sm:grid-cols-4 lg:grid-cols-7">
            @foreach ($data['times'] as $name => $time)
                <div class="rounded-xl border border-emerald-100 bg-white p-5 shadow-mosque text-center {{ $name === $next ? 'ring-2 ring-emerald-500' : '' }}">
                    <p class="text-sm text-slate-500">{{ $name }}</p><p class="mt-1 text-2xl font-bold">{{ $time }}</p>
                </div>
            @endforeach
        </div>
        <p class="text-xs text-slate-500">{{ __('Sumber: JAKIM e-solat.') }}</p>
    @else
        <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque text-center text-slate-500">{{ __('Waktu solat tidak dapat dimuatkan. Semak sambungan internet.') }}</div>
    @endif
</div>