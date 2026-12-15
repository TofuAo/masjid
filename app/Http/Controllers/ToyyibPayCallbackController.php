<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class ToyyibPayCallbackController extends Controller
{
    /** ToyyibPay posts here after a payment. We never trust the body: we re-check with ToyyibPay. */
    public function __invoke(Request $request)
    {
        $billCode = $request->input('billcode', $request->input('billCode'));
        if (! $billCode) {
            return response('Missing bill code', 400);
        }

        $payment = Payment::where('bill_code', $billCode)->first();
        if ($payment) {
            try {
                PaymentService::verify($payment);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return response('OK', 200);
    }
}