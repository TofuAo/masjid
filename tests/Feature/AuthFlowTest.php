<?php

namespace Tests\Feature;

use App\Livewire\Auth\ChangePassword;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Profile;
use App\Services\LoginService;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Tests\AppTestCase;

class AuthFlowTest extends AppTestCase
{
    public function test_login_page_renders(): void
    {
        $this->get('/log-masuk')->assertOk()->assertSee('Log Masuk');
    }

    public function test_login_by_phone_in_any_format(): void
    {
        $u = $this->makeUser('student', ['telefon' => '012-345 6789', 'password' => 'secret1']);

        Livewire::test(Login::class)
            ->set('telefon', '+60123456789')->set('password', 'secret1')
            ->call('login')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($u);
    }

    public function test_wrong_password_stays_guest(): void
    {
        $this->makeUser('student', ['telefon' => '0123456789', 'password' => 'secret1']);

        Livewire::test(Login::class)
            ->set('telefon', '0123456789')->set('password', 'nope')->call('login')
            ->assertSet('error', LoginService::BAD_LOGIN);

        $this->assertGuest();
    }

    public function test_account_locks_after_five_failures(): void
    {
        $this->makeUser('student', ['telefon' => '0123456789', 'password' => 'secret1']);

        $c = Livewire::test(Login::class)->set('telefon', '0123456789')->set('password', 'bad');
        for ($i = 0; $i < 5; $i++) {
            $c->call('login');
        }

        $c->set('password', 'secret1')->call('login')
            ->assertSet('error', 'Akaun dikunci sementara. Cuba lagi selepas 30 minit.');
        $this->assertGuest();
    }

    public function test_rejected_user_cannot_log_in_and_is_logged_out_if_session_exists(): void
    {
        $this->makeUser('student', ['status' => 'ditolak', 'telefon' => '0123456789', 'password' => 'secret1']);

        Livewire::test(Login::class)
            ->set('telefon', '0123456789')->set('password', 'secret1')->call('login')
            ->assertSet('error', 'Akaun ditolak. Sila hubungi admin.');
        $this->assertGuest();

        $u = $this->makeUser('student', ['status' => 'ditolak']);
        $this->actingAs($u)->get('/utama')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_logout(): void
    {
        $this->actingAs($this->makeUser('student'))->post('/keluar')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_approved_middleware_blocks_pending_users(): void
    {
        Route::middleware(['web', 'auth', 'approved'])->get('/_approved-only', fn () => 'ok');

        $this->actingAs($this->makeUser('student', ['status' => 'menunggu']))->get('/_approved-only')->assertRedirect(route('dashboard'));
        $this->actingAs($this->makeUser('student'))->get('/_approved-only')->assertOk();
    }

    public function test_email_banner_shows_only_without_email(): void
    {
        $this->actingAs($this->makeUser('student', ['email' => null]))->get('/utama')->assertSee('Sila tambah e-mel');
        $this->actingAs($this->makeUser('student', ['email' => 'a@example.com']))->get('/utama')->assertDontSee('Sila tambah e-mel');
    }

    public function test_forgot_password_sends_link_only_when_email_exists(): void
    {
        Notification::fake();
        $with = $this->makeUser('student', ['telefon' => '0123456789', 'email' => 'a@example.com']);
        $this->makeUser('student', ['telefon' => '0187654321', 'email' => null]);

        Livewire::test(ForgotPassword::class)->set('telefon', '0123456789')->call('send')->assertSet('sent', true);
        Notification::assertSentTo($with, ResetPasswordNotification::class);

        Notification::fake();
        Livewire::test(ForgotPassword::class)->set('telefon', '0187654321')->call('send')->assertSet('sent', true);
        Livewire::test(ForgotPassword::class)->set('telefon', '0999999999')->call('send')->assertSet('sent', true);
        Notification::assertNothingSent();
    }

    public function test_reset_password_valid_and_invalid_token(): void
    {
        $u = $this->makeUser('student', ['email' => 'a@example.com', 'password' => 'oldpass1']);
        $token = Password::broker()->createToken($u);

        Livewire::test(ResetPassword::class, ['token' => 'bad'])
            ->set('email', 'a@example.com')->set('password', 'newpass1')->set('password_confirmation', 'newpass1')
            ->call('resetPassword')
            ->assertSet('error', 'Pautan tidak sah atau telah tamat tempoh.');

        Livewire::test(ResetPassword::class, ['token' => $token])
            ->set('email', 'a@example.com')->set('password', 'newpass1')->set('password_confirmation', 'newpass1')
            ->call('resetPassword')
            ->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('newpass1', $u->fresh()->password));
    }

    public function test_temporary_password_forces_change(): void
    {
        $u = $this->makeUser('student', ['must_change_password' => true, 'password' => 'temp1234']);

        $this->actingAs($u)->get('/utama')->assertRedirect(route('password.change'));
        $this->actingAs($u)->get('/tukar-kata-laluan')->assertOk();

        Livewire::test(ChangePassword::class)
            ->set('current', 'wrong')->set('password', 'newpass1')->set('password_confirmation', 'newpass1')
            ->call('save')->assertHasErrors(['current']);

        Livewire::test(ChangePassword::class)
            ->set('current', 'temp1234')->set('password', 'newpass1')->set('password_confirmation', 'newpass1')
            ->call('save')->assertRedirect(route('dashboard'));

        $this->assertFalse($u->fresh()->must_change_password);
    }

    public function test_profile_adds_email_and_optional_ic(): void
    {
        $u = $this->makeUser('student', ['email' => null]);
        $this->actingAs($u);

        Livewire::test(Profile::class)->set('email', 'new@example.com')->set('ic', '051003-06-0229')->call('save')->assertSet('saved', true);

        $u->refresh();
        $this->assertSame('new@example.com', $u->email);
        $this->assertSame('051003060229', $u->ic);

        Livewire::test(Profile::class)->set('ic', '123')->call('save')->assertHasErrors(['ic']);
    }

    public function test_profile_rejects_phone_or_ic_used_by_someone_else(): void
    {
        $this->makeUser('student', ['telefon' => '0187654321', 'ic' => '051003060229']);
        $u = $this->makeUser('student', ['telefon' => '0123456789']);
        $this->actingAs($u);

        Livewire::test(Profile::class)->set('telefon', '0187654321')->call('save')->assertHasErrors(['telefon']);
        Livewire::test(Profile::class)->set('ic', '051003060229')->call('save')->assertHasErrors(['ic']);
    }
}