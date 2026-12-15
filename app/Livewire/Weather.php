<?php

namespace App\Livewire;

use App\Services\WeatherService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Weather extends Component
{
    public function render()
    {
        $data = WeatherService::get();

        return view('livewire.weather', ['data' => $data]);
    }
}