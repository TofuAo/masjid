<div class="mx-auto max-w-3xl space-y-6"
     x-data="{ locate() { navigator.geolocation && navigator.geolocation.getCurrentPosition(p => { $wire.set('lat', p.coords.latitude.toFixed(7)); $wire.set('lng', p.coords.longitude.toFixed(7)); }); } }">
    <h2 class="text-2xl font-bold">{{ __('Tetapan') }}</h2>
    @if ($saved)<div class="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ __('Tetapan disimpan.') }}</div>@endif

    <div class="flex flex-wrap gap-3 text-sm">
        <a href="{{ route('results.grades') }}" class="rounded-lg border border-emerald-300 px-4 py-2 text-emerald-700 hover:bg-emerald-50">{{ __('Tetapkan Gred') }}</a>
        <a href="{{ route('toyyibpay') }}" class="rounded-lg border border-emerald-300 px-4 py-2 text-emerald-700 hover:bg-emerald-50">{{ __('Tetapan ToyyibPay') }}</a>
    </div>

    <form wire:submit="save" class="space-y-6">
        <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque"><h3 class="mb-4 text-lg font-semibold">{{ __('Maklumat Masjid') }}</h3><div class="grid gap-4 sm:grid-cols-2">
            <div><label class="mb-1 block text-sm font-medium" for="nama">{{ __('Nama Masjid') }}</label>
                <input id="nama" type="text" wire:model="nama" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('nama')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-1 block text-sm font-medium" for="telefon">{{ __('Telefon') }}</label>
                <input id="telefon" type="text" wire:model="telefon" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('telefon')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-1 block text-sm font-medium" for="emel">{{ __('E-mel') }}</label>
                <input id="emel" type="email" wire:model="emel" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('emel')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-1 block text-sm font-medium" for="alamat">{{ __('Alamat') }}</label>
                <input id="alamat" type="text" wire:model="alamat" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('alamat')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
        </div></div>

        <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque"><div class="mb-4 flex items-center justify-between"><h3 class="text-lg font-semibold">{{ __('Lokasi Daftar Masuk') }}</h3>
            <button type="button" @click="locate()" class="rounded-lg border border-emerald-300 px-3 py-1.5 text-sm text-emerald-700 hover:bg-emerald-50">{{ __('Guna lokasi semasa') }}</button></div>
            <div class="grid gap-4 sm:grid-cols-3">
            <div><label class="mb-1 block text-sm font-medium" for="lat">{{ __('Latitud') }}</label>
                <input id="lat" type="text" wire:model="lat" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('lat')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-1 block text-sm font-medium" for="lng">{{ __('Longitud') }}</label>
                <input id="lng" type="text" wire:model="lng" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('lng')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-1 block text-sm font-medium" for="radius">{{ __('Jejari (meter)') }}</label>
                <input id="radius" type="text" wire:model="radius" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('radius')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
        </div></div>

        <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-mosque"><h3 class="mb-4 text-lg font-semibold">{{ __('Waktu Solat dan Ulangan') }}</h3><div class="grid gap-4 sm:grid-cols-2">
            <div><label class="mb-1 block text-sm font-medium" for="zone">{{ __('Kod zon JAKIM') }}</label>
                <input id="zone" type="text" wire:model="zone" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"><p class="mt-1 text-xs text-slate-500">{{ __('Contoh: PHG02 (Kuantan, Pekan, Rompin)') }}</p>
                @error('zone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-1 block text-sm font-medium" for="resitFee">{{ __('Yuran ulangan (RM)') }}</label>
                <input id="resitFee" type="text" wire:model="resitFee" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('resitFee')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
        </div></div>

        <div class="text-right"><button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">{{ __('Simpan') }}</button></div>
    </form>
</div>