<?php

namespace App\Livewire\Fees;

use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PaymentReturn extends Component
{
    public ?int $paymentId = null;
    public string $state = 'unknown'; // completed, failed, pending, unknown

    public function mount(?string $billcode = null): void
    {
        $code = (string) ($billcode ?? request()->query('billcode', request()->query('billCode', '')));
        $payment = $code !== '' ? Payment::where('bill_code', $code)->first() : null;

        if (! $payment) {
            return;
        }
        $me = Auth::user();
        abort_unless($payment->student_id === $me->id || $me->hasAnyRole(['admin', 'pic', 'ib']), 403);

        $this->paymentId = $payment->id;
        $this->check();
    }

    public function check(): void
    {
        $payment = Payment::find($this->paymentId);
        if (! $payment) {
            return;
        }

        try {
            $payment = PaymentService::verify($payment);
        } catch (\Throwable $e) {
            report($e);
        }

        $this->state = match ($payment->status) {
            'completed' => 'completed',
            'failed' => 'failed',
            default => 'pending',
        };
    }

    public function render()
    {
        return view('livewire.fees.return', ['payment' => $this->paymentId ? Payment::with('fee')->find($this->paymentId) : null]);
    }
}