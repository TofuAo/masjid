<div class="space-y-6"
     x-data="{
        busy: false, geoError: null,
        locate(action) {
            this.geoError = null;
            if (! navigator.geolocation) { this.geoError = '{{ __('Pelayar ini tidak menyokong lokasi.') }}'; return; }
            this.busy = true;
            navigator.geolocation.getCurrentPosition(
                p => { this.busy = false; $wire[action](p.coords.latitude, p.coords.longitude, p.coords.accuracy); },
                e => { this.busy = false; this.geoError = '{{ __('Tidak dapat mendapatkan lokasi. Benarkan akses lokasi pada pelayar anda.') }}'; },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
            );
        }
     }">
    <h2 class="text-2xl font-bold">{{ __('Daftar Masuk / Keluar') }}</h2>

    @if (! $configured)<div class="rounded-lg bg-amber-50 p-3 text-sm text-amber-900">{{ __('Lokasi masjid belum ditetapkan oleh admin.') }}</div>@endif
    @if ($message)<div class="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ $message }}</div>@endif
    @if ($error)<div class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $error }}</div>@endif
    <div x-show="geoError" x-cloak class="rounded-lg bg-red-50 p-3 text-sm text-red-700" x-text="geoError"></div>

    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque text-center">
        <h3 class="mb-3 text-lg font-semibold">{{ __('Status Hari Ini') }}</h3>
        @if (! $today)
            <p class="mb-4 text-slate-500">{{ __('Tiada rekod daftar masuk hari ini.') }}</p>
            <button type="button" @click="locate('checkIn')" :disabled="busy" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700"><span x-show="! busy">{{ __('Daftar Masuk') }}</span><span x-show="busy" x-cloak>{{ __('Mencari lokasi...') }}</span></button>
        @elseif ($today->status === 'checked_in')
            <p class="mb-4">{{ __('Masuk pada') }} <strong>{{ $today->check_in_at->format('H:i') }}</strong> ({{ $today->check_in_distance }} m)</p>
            <button type="button" @click="locate('checkOut')" :disabled="busy" class="rounded-lg bg-slate-800 px-5 py-2 font-semibold text-white hover:bg-slate-700"><span x-show="! busy">{{ __('Daftar Keluar') }}</span><span x-show="busy" x-cloak>{{ __('Mencari lokasi...') }}</span></button>
        @else
            <p class="text-slate-600">{{ __('Masuk') }} {{ $today->check_in_at->format('H:i') }} - {{ __('Keluar') }} {{ $today->check_out_at->format('H:i') }}</p>
        @endif
    </div>

    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque">
        <div class="mb-4 flex flex-wrap items-end gap-3">
            <h3 class="mr-auto text-lg font-semibold">{{ __('Sejarah Daftar Masuk') }}</h3>
            <div><label class="mb-1 block text-xs font-medium">{{ __('Tarikh mula') }}</label><input type="date" wire:model.live="from" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500"></div>
            <div><label class="mb-1 block text-xs font-medium">{{ __('Tarikh akhir') }}</label><input type="date" wire:model.live="to" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500"></div>
            @if ($isAdmin)
                <div><label class="mb-1 block text-xs font-medium">{{ __('Staf') }}</label>
                    <select wire:model.live="staff" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-emerald-500"><option value="">{{ __('Semua staf') }}</option>@foreach ($staffList as $s)<option value="{{ $s->id }}">{{ $s->nama }}</option>@endforeach</select></div>
                <a href="{{ route('checkin.csv', ['from' => $from, 'to' => $to]) }}" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700 !py-2">{{ __('Muat turun CSV') }}</a>
            @endif
        </div>
        <div class="overflow-x-auto"><table class="min-w-full text-sm">
            <thead class="bg-slate-900"><tr>
                @if ($isAdmin)<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Staf') }}</th>@endif
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Tarikh') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Masuk') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Keluar') }}</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-300">{{ __('Jarak') }}</th>
            </tr></thead>
            <tbody>
                @forelse ($rows as $c)
                    <tr class="border-b border-slate-200" wire:key="ci-{{ $c->id }}">
                        @if ($isAdmin)<td class="px-4 py-3 font-medium">{{ $c->user?->nama }}</td>@endif
                        <td class="px-4 py-3">{{ $c->check_in_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $c->check_in_at->format('H:i') }}</td>
                        <td class="px-4 py-3">{{ $c->check_out_at?->format('H:i') ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $c->check_in_distance }} m</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">{{ __('Tiada rekod daftar masuk.') }}</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
</div>