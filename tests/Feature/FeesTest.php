<?php

namespace Tests\Feature;

use App\Livewire\Fees\Index as FeeIndex;
use App\Livewire\Fees\Pay;
use App\Livewire\Fees\PaymentReturn;
use App\Models\Fee;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\AppTestCase;

class FeesTest extends AppTestCase
{
    private function fee(int $studentId, array $over = []): Fee
    {
        return Fee::create($over + ['student_id' => $studentId, 'jumlah' => 150, 'tarikh' => '2026-12-01', 'bulan' => 'Disember', 'tahun' => 2026]);
    }

    private function enableGateway(): void
    {
        config(['toyyibpay.secret_key' => 'test-secret', 'toyyibpay.category_code' => 'test-cat', 'toyyibpay.sandbox' => true]);
    }

    private function fakeTransactions(array $rows): void
    {
        Http::fake(['dev.toyyibpay.com/index.php/api/getBillTransactions' => Http::response($rows)]);
    }

    private function payment(Fee $fee, string $bill = 'abc123'): Payment
    {
        return Payment::create(['fee_id' => $fee->id, 'student_id' => $fee->student_id, 'amount' => $fee->jumlah, 'bill_code' => $bill, 'reference' => 'FEE-'.$fee->id]);
    }

    // ---------- admin side ----------

    public function test_generate_monthly_fees_is_idempotent_and_skips_pending_students_and_free_classes(): void
    {
        $paid = $this->makeClass(null, ['nama_kelas' => 'Berbayar', 'yuran' => 120]);
        $free = $this->makeClass(null, ['nama_kelas' => 'Percuma', 'yuran' => 0]);
        $s1 = $this->makeUser('student');
        $s2 = $this->makeUser('student');
        $s3 = $this->makeUser('student', ['status' => 'menunggu']);
        $this->enroll($s1, $paid);
        $this->enroll($s2, $free);
        $this->enroll($s3, $paid);

        $this->actingAs($this->makeUser('admin'));
        Livewire::test(FeeIndex::class)->set('genBulan', 'Disember')->set('genTahun', '2026')->call('generate')
            ->assertSet('message', 'Yuran dijana: 1 baharu, 0 sedia ada.')
            ->call('generate')
            ->assertSet('message', 'Yuran dijana: 0 baharu, 1 sedia ada.');

        $this->assertSame(1, Fee::count());
        $this->assertSame(120.0, (float) Fee::first()->jumlah);
    }

    public function test_admin_records_a_cash_payment_and_pic_cannot(): void
    {
        $fee = $this->fee($this->makeUser('student')->id);

        $this->actingAs($this->makeUser('pic'));
        Livewire::test(FeeIndex::class)->call('startRecord', $fee->id)->assertForbidden();

        $this->actingAs($this->makeUser('admin'));
        Livewire::test(FeeIndex::class)->call('startRecord', $fee->id)->set('cara', 'Tunai')->call('recordPayment')
            ->assertSet('message', 'Bayaran direkodkan.');

        $fee->refresh();
        $this->assertSame('terbayar', $fee->status);
        $this->assertSame('Tunai', $fee->cara_bayar);
        $this->assertSame('R'.str_pad((string) $fee->id, 6, '0', STR_PAD_LEFT), $fee->no_resit);
    }

    public function test_admin_list_shows_stats_and_filters(): void
    {
        $a = $this->makeUser('student', ['nama' => 'Murid Tunggak']);
        $b = $this->makeUser('student', ['nama' => 'Murid Bayar']);
        $this->fee($a->id, ['bulan' => 'Januari', 'tahun' => 2020]);
        $this->fee($b->id, ['status' => 'terbayar', 'tarikh_bayar' => '2026-12-02']);

        $this->actingAs($this->makeUser('admin'));
        Livewire::test(FeeIndex::class)
            ->assertSee('Murid Tunggak')->assertSee('Murid Bayar')
            ->set('status', 'tunggak')->assertSee('Murid Tunggak')->assertDontSee('Murid Bayar')
            ->set('status', 'terbayar')->assertSee('Murid Bayar')->assertDontSee('Murid Tunggak');
    }

    // ---------- student side ----------

    public function test_student_sees_only_own_fees(): void
    {
        $me = $this->makeUser('student');
        $other = $this->makeUser('student');
        $this->fee($me->id, ['bulan' => 'Mei']);
        $this->fee($other->id, ['bulan' => 'Julai']);

        $this->actingAs($me);
        Livewire::test(FeeIndex::class)->assertSee('Mei')->assertDontSee('Julai')->assertSee('RM150.00');
        Livewire::test(Pay::class, ['id' => Fee::where('student_id', $other->id)->value('id')])->assertNotFound();
    }

    public function test_paying_without_gateway_keys_shows_a_clear_message(): void
    {
        $me = $this->makeUser('student');
        $fee = $this->fee($me->id);

        $this->actingAs($me);
        Livewire::test(Pay::class, ['id' => $fee->id])->call('pay')
            ->assertSet('error', 'Pembayaran dalam talian belum disediakan. Sila hubungi admin.');
        $this->assertSame(0, Payment::count());
    }

    public function test_paying_creates_a_toyyibpay_bill_in_cents_and_redirects(): void
    {
        $this->enableGateway();
        Http::fake(['dev.toyyibpay.com/index.php/api/createBill' => Http::response([['BillCode' => 'abc123']])]);
        $me = $this->makeUser('student');
        $fee = $this->fee($me->id);

        $this->actingAs($me);
        Livewire::test(Pay::class, ['id' => $fee->id])->call('pay')->assertRedirect('https://dev.toyyibpay.com/abc123');

        $this->assertSame('abc123', Payment::first()->bill_code);
        Http::assertSent(fn ($r) => str_contains($r->url(), 'createBill') && (int) $r['billAmount'] === 15000 && $r['userSecretKey'] === 'test-secret');
    }

    public function test_a_paid_return_page_settles_the_fee_after_asking_toyyibpay(): void
    {
        $me = $this->makeUser('student');
        $fee = $this->fee($me->id);
        $this->payment($fee);
        $this->enableGateway();
        $this->fakeTransactions([['billpaymentStatus' => '1', 'billpaymentAmount' => '150.00', 'billpaymentInvoiceNo' => 'TP1', 'billpaymentChannel' => 'FPX']]);

        $this->actingAs($me);
        Livewire::test(PaymentReturn::class, ['billcode' => 'abc123'])->assertSet('state', 'completed');

        $fee->refresh();
        $this->assertSame('terbayar', $fee->status);
        $this->assertNotEmpty($fee->no_resit);
        $this->assertSame('completed', Payment::first()->status);
    }

    public function test_amount_mismatch_does_not_mark_the_fee_paid(): void
    {
        $me = $this->makeUser('student');
        $fee = $this->fee($me->id);
        $this->payment($fee);
        $this->enableGateway();
        $this->fakeTransactions([['billpaymentStatus' => '1', 'billpaymentAmount' => '1.00']]);

        $this->actingAs($me);
        Livewire::test(PaymentReturn::class, ['billcode' => 'abc123'])->assertSet('state', 'failed');

        $this->assertSame('Belum Bayar', $fee->fresh()->status);
    }

    public function test_return_page_for_someone_elses_payment_is_forbidden(): void
    {
        $fee = $this->fee($this->makeUser('student')->id);
        $this->payment($fee);

        $this->actingAs($this->makeUser('student'));
        Livewire::test(PaymentReturn::class, ['billcode' => 'abc123'])->assertForbidden();
    }

    // ---------- callback ----------

    public function test_callback_is_ignored_when_toyyibpay_does_not_confirm(): void
    {
        $this->enableGateway();
        $fee = $this->fee($this->makeUser('student')->id);
        $this->payment($fee);

        // The body claims success, but ToyyibPay itself says nothing was paid.
        $this->fakeTransactions([]);
        $this->post('/toyyibpay/callback', ['billcode' => 'abc123', 'status' => '1'])->assertOk();

        $this->assertSame('Belum Bayar', $fee->fresh()->status);
        $this->assertSame('pending', Payment::first()->status);
    }

    public function test_callback_settles_the_fee_when_toyyibpay_confirms(): void
    {
        $this->enableGateway();
        $fee = $this->fee($this->makeUser('student')->id);
        $this->payment($fee);

        $this->fakeTransactions([['billpaymentStatus' => '1', 'billpaymentAmount' => '150.00', 'billpaymentInvoiceNo' => 'TP9']]);
        $this->post('/toyyibpay/callback', ['billcode' => 'abc123', 'status' => '1'])->assertOk();

        $this->assertSame('terbayar', $fee->fresh()->status);
        $this->assertSame('TP9', Payment::first()->transaction_id);
    }

    public function test_callback_without_bill_code_or_unknown_bill_code(): void
    {
        $this->post('/toyyibpay/callback', [])->assertStatus(400);
        $this->post('/toyyibpay/callback', ['billcode' => 'nope'])->assertOk();
    }

    // ---------- receipt ----------

    public function test_receipt_is_for_paid_fees_and_the_owner_or_staff(): void
    {
        $me = $this->makeUser('student');
        $paid = $this->fee($me->id, ['status' => 'terbayar', 'no_resit' => 'R000009', 'tarikh_bayar' => '2026-12-02', 'cara_bayar' => 'Tunai']);
        $unpaid = $this->fee($me->id, ['bulan' => 'Mei']);

        $this->actingAs($me)->get(route('fees.receipt', $paid->id))->assertOk()->assertSee('R000009');
        $this->actingAs($me)->get(route('fees.receipt', $unpaid->id))->assertNotFound();
        $this->actingAs($this->makeUser('student'))->get(route('fees.receipt', $paid->id))->assertForbidden();
        $this->actingAs($this->makeUser('admin'))->get(route('fees.receipt', $paid->id))->assertOk();
    }

    public function test_gateway_page_is_admin_only_and_never_shows_keys(): void
    {
        $this->enableGateway();

        $this->actingAs($this->makeUser('student'))->get('/tetapan-toyyibpay')->assertForbidden();
        $this->actingAs($this->makeUser('admin'))->get('/tetapan-toyyibpay')->assertOk()->assertSee('Sedia digunakan')->assertDontSee('test-secret');
    }
}