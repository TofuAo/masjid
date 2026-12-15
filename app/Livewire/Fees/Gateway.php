<?php

namespace App\Livewire\Fees;

use App\Services\ToyyibPay;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Gateway extends Component
{
    public function render()
    {
        return view('livewire.fees.gateway', [
            'configured' => ToyyibPay::configured(),
            'sandbox' => (bool) config('toyyibpay.sandbox'),
            'hasSecret' => filled(config('toyyibpay.secret_key')),
            'hasCategory' => filled(config('toyyibpay.category_code')),
            'callback' => route('toyyibpay.callback'),
            'return' => route('fees.return'),
        ]);
    }
}