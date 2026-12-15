<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/** Thin client for the ToyyibPay bill API. Keys come from config/toyyibpay.php (.env). */
class ToyyibPay
{
    public static function configured(): bool
    {
        return filled(config('toyyibpay.secret_key')) && filled(config('toyyibpay.category_code'));
    }

    public static function baseUrl(): string
    {
        return config('toyyibpay.sandbox') ? 'https://dev.toyyibpay.com' : 'https://toyyibpay.com';
    }

    /** @return array{billCode: string, url: string} */
    public static function createBill(string $name, string $description, float $amount, string $reference, string $returnUrl, string $callbackUrl, string $customer, ?string $email, string $phone): array
    {
        $res = Http::asForm()->timeout(30)->post(self::baseUrl().'/index.php/api/createBill', [
            'userSecretKey' => config('toyyibpay.secret_key'),
            'categoryCode' => config('toyyibpay.category_code'),
            'billName' => mb_substr($name, 0, 30),
            'billDescription' => mb_substr($description, 0, 100),
            'billPriceSetting' => 1,
            'billPayorInfo' => 1,
            'billAmount' => (int) round($amount * 100), // in cents
            'billReturnUrl' => $returnUrl,
            'billCallbackUrl' => $callbackUrl,
            'billExternalReferenceNo' => $reference,
            'billTo' => $customer,
            'billEmail' => $email ?? '',
            'billPhone' => $phone,
            'billSplitPayment' => 0,
            'billPaymentChannel' => 0,
            'billExpiryDays' => 3,
            'billChargeToCustomer' => 0,
        ]);

        $json = $res->json();
        $code = is_array($json) ? ($json[0]['BillCode'] ?? null) : null;
        if (! $res->ok() || ! $code) {
            throw new \RuntimeException('ToyyibPay did not return a bill code.');
        }

        return ['billCode' => $code, 'url' => self::baseUrl().'/'.$code];
    }

    /**
     * Asks ToyyibPay itself whether a bill was paid. Callbacks carry no signature,
     * so this is the only thing we trust.
     *
     * @return array{status: string, amount: ?float, transactionId: ?string, paidAt: ?string, channel: ?string}
     */
    public static function billStatus(string $billCode): array
    {
        $none = ['status' => 'pending', 'amount' => null, 'transactionId' => null, 'paidAt' => null, 'channel' => null];

        $res = Http::asForm()->timeout(30)->post(self::baseUrl().'/index.php/api/getBillTransactions', [
            'userSecretKey' => config('toyyibpay.secret_key'),
            'billCode' => $billCode,
        ]);
        $rows = $res->json();
        if (! $res->ok() || ! is_array($rows) || $rows === []) {
            return $none;
        }

        foreach ($rows as $r) {
            if ((string) ($r['billpaymentStatus'] ?? '') === '1') {
                return [
                    'status' => 'completed',
                    'amount' => isset($r['billpaymentAmount']) ? (float) $r['billpaymentAmount'] : null,
                    'transactionId' => $r['billpaymentInvoiceNo'] ?? null,
                    'paidAt' => $r['billPaymentDate'] ?? ($r['billpaymentDate'] ?? null),
                    'channel' => $r['billpaymentChannel'] ?? null,
                ];
            }
        }

        // 3 = failed in ToyyibPay's docs; anything else is still waiting.
        $failed = collect($rows)->contains(fn ($r) => (string) ($r['billpaymentStatus'] ?? '') === '3');

        return ['status' => $failed ? 'failed' : 'pending'] + $none;
    }

    /** ToyyibPay may report the amount in RM or in cents, so accept either. */
    public static function amountMatches(?float $reported, float $expected): bool
    {
        if ($reported === null) {
            return false;
        }

        return abs($reported - $expected) < 0.01 || abs($reported / 100 - $expected) < 0.01;
    }
}