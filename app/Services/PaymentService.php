<?php

namespace App\Services;

use App\Models\Fee;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /** Asks ToyyibPay about the bill and settles the payment. Safe to call many times. */
    public static function verify(Payment $payment): Payment
    {
        if ($payment->status === 'completed' || ! $payment->bill_code) {
            return $payment;
        }

        $s = ToyyibPay::billStatus($payment->bill_code);

        return self::settle($payment, $s['status'], $s['amount'], $s['transactionId'], $s['paidAt'], $s['channel']);
    }

    public static function settle(Payment $payment, string $status, ?float $amount, ?string $txId, ?string $paidAt, ?string $channel): Payment
    {
        return DB::transaction(function () use ($payment, $status, $amount, $txId, $paidAt, $channel) {
            $payment = Payment::findOrFail($payment->id);
            if ($payment->status === 'completed') {
                return $payment;
            }

            if ($status === 'completed') {
                if (! ToyyibPay::amountMatches($amount, (float) $payment->amount)) {
                    $payment->update(['status' => 'failed', 'note' => 'Amount mismatch']);

                    return $payment;
                }

                $payment->update([
                    'status' => 'completed',
                    'transaction_id' => $txId,
                    'channel' => $channel,
                    'paid_at' => $paidAt ? (date_create($paidAt) ?: now()) : now(),
                ]);

                $fee = Fee::findOrFail($payment->fee_id);
                if (! in_array($fee->status, ['terbayar', 'Bayar'], true)) {
                    $fee->update([
                        'status' => 'terbayar',
                        'tarikh_bayar' => now()->toDateString(),
                        'cara_bayar' => 'FPX Online Banking',
                        'no_resit' => $fee->no_resit ?: self::receiptNumber($fee),
                    ]);
                }
                Notifier::send($fee->student_id, __('Pembayaran berjaya'), 'RM'.number_format((float) $fee->jumlah, 2), route('fees.receipt', $fee->id));
            } elseif ($status === 'failed') {
                $payment->update(['status' => 'failed']);
            }

            return $payment->fresh();
        });
    }

    public static function receiptNumber(Fee $fee): string
    {
        return 'R'.str_pad((string) $fee->id, 6, '0', STR_PAD_LEFT);
    }
}