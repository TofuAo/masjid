<?php

namespace App\Livewire\Fees;

use App\Models\Fee;
use App\Models\Payment;
use App\Services\ToyyibPay;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Pay extends Component
{
    public int $feeId;
    public string $email = '';
    public ?string $error = null;

    public function mount(int $id): void
    {
        $fee = Fee::where('student_id', Auth::id())->find($id);
        abort_unless($fee, 404);
        $this->feeId = $fee->id;
        $this->email = (string) Auth::user()->email;
    }

    public function pay()
    {
        $this->error = null;
        $user = Auth::user();
        $fee = Fee::where('student_id', $user->id)->findOrFail($this->feeId);

        if (in_array($fee->status, ['terbayar', 'Bayar'], true)) {
            return $this->redirect(route('fees'));
        }
        if ((float) $fee->jumlah <= 0) {
            $this->error = __('Jumlah yuran tidak sah.');
            return;
        }
        $this->validate(['email' => 'nullable|email'], ['email.email' => __('Format e-mel tidak sah.')]);

        if (! ToyyibPay::configured()) {
            $this->error = __('Pembayaran dalam talian belum disediakan. Sila hubungi admin.');
            return;
        }

        $payment = Payment::create([
            'fee_id' => $fee->id,
            'student_id' => $user->id,
            'amount' => $fee->jumlah,
            'reference' => 'FEE-'.$fee->id.'-'.Str::upper(Str::random(6)),
        ]);

        try {
            $bill = ToyyibPay::createBill(
                'Yuran '.trim($fee->bulan.' '.$fee->tahun),
                'Yuran kelas '.trim($fee->bulan.' '.$fee->tahun).' - '.$user->nama,
                (float) $fee->jumlah,
                $payment->reference,
                route('fees.return'),
                route('toyyibpay.callback'),
                $user->nama,
                $this->email !== '' ? $this->email : null,
                preg_replace('/\D/', '', (string) $user->telefon),
            );
        } catch (\Throwable $e) {
            report($e);
            $payment->update(['status' => 'failed', 'note' => 'createBill failed']);
            $this->error = __('Tidak dapat menghubungi ToyyibPay. Cuba lagi sebentar.');
            return;
        }

        $payment->update(['bill_code' => $bill['billCode']]);

        return $this->redirect($bill['url']);
    }

    public function render()
    {
        $fee = Fee::with('student.student.kelas')->findOrFail($this->feeId);

        return view('livewire.fees.pay', ['fee' => $fee, 'user' => Auth::user()]);
    }
}