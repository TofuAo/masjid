<?php

namespace App\Livewire\Auth;

use App\Services\LoginService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class Login extends Component
{
    public string $telefon = '';
    public string $password = '';
    public ?string $error = null;

    public function login()
    {
        $this->error = null;
        $this->validate(
            ['telefon' => 'required|string', 'password' => 'required|string'],
            ['telefon.required' => 'Sila masukkan nombor telefon.', 'password.required' => 'Sila masukkan kata laluan.']
        );

        $key = 'web-login:'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            $this->error = 'Terlalu banyak percubaan. Cuba lagi selepas 15 minit.';
            return;
        }
        RateLimiter::hit($key, 900);

        [$user, $error] = LoginService::attempt($this->telefon, $this->password);
        if (! $user) {
            $this->error = $error;
            return;
        }

        RateLimiter::clear($key);
        Auth::login($user);
        session()->regenerate();

        return $this->redirect(route('dashboard'));
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}