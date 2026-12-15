<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class SettingsPage extends Component
{
    public string $nama = '';
    public string $alamat = '';
    public string $telefon = '';
    public string $emel = '';
    public string $lat = '';
    public string $lng = '';
    public string $radius = '100';
    public string $zone = 'PHG02';
    public string $resitFee = '0';
    public bool $saved = false;

    public function mount(): void
    {
        $m = Setting::getValue('masjid', []);
        $c = Setting::getValue('checkin', []);
        $this->nama = (string) ($m['nama'] ?? 'Masjid Negeri Sultan Ahmad 1');
        $this->alamat = (string) ($m['alamat'] ?? '');
        $this->telefon = (string) ($m['telefon'] ?? '');
        $this->emel = (string) ($m['emel'] ?? '');
        $this->lat = (string) ($c['lat'] ?? '');
        $this->lng = (string) ($c['lng'] ?? '');
        $this->radius = (string) ($c['radius'] ?? '100');
        $this->zone = (string) Setting::getValue('solat_zone', 'PHG02');
        $this->resitFee = (string) Setting::getValue('resit_fee', 0);
    }

    public function save(): void
    {
        $this->saved = false;
        $this->lat = trim($this->lat);
        $this->lng = trim($this->lng);

        $d = $this->validate([
            'nama' => 'required|string|max:150',
            'alamat' => 'nullable|string|max:300',
            'telefon' => 'nullable|string|max:30',
            'emel' => 'nullable|email|max:150',
            'lat' => 'nullable|required_with:lng|numeric|between:-90,90',
            'lng' => 'nullable|required_with:lat|numeric|between:-180,180',
            'radius' => 'required|integer|between:10,5000',
            'zone' => ['required', 'regex:/^[A-Z]{3}\d{2}$/'],
            'resitFee' => 'required|numeric|min:0',
        ], [
            'nama.required' => __('Sila masukkan nama masjid.'),
            'lat.between' => __('Latitud mesti antara -90 dan 90.'),
            'lng.between' => __('Longitud mesti antara -180 dan 180.'),
            'radius.between' => __('Jejari mesti antara 10 dan 5000 meter.'),
            'zone.regex' => __('Kod zon tidak sah. Contoh: PHG02.'),
        ]);

        Setting::putValue('masjid', ['nama' => $d['nama'], 'alamat' => $d['alamat'], 'telefon' => $d['telefon'], 'emel' => $d['emel']]);
        Setting::putValue('checkin', ['lat' => $d['lat'], 'lng' => $d['lng'], 'radius' => (int) $d['radius']]);
        Setting::putValue('solat_zone', $d['zone']);
        Setting::putValue('resit_fee', (float) $d['resitFee']);

        $this->saved = true;
    }

    public function render()
    {
        return view('livewire.admin.settings');
    }
}