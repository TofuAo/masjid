<?php

namespace App\Livewire;

use App\Services\PrayerTimes;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Azan extends Component
{
    public function render()
    {
        $data = PrayerTimes::today();

        return view('livewire.azan', ['data' => $data, 'next' => $data ? PrayerTimes::next($data['times']) : null]);
    }
}