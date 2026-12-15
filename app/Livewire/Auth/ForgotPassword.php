<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class ForgotPassword extends Component
{
    public string $telefon = '';
    public bool $sent = false;

    public function send(): void
    {
        $this->validate(['telefon' => 'required|string'], ['telefon.required' => 'Sila masukkan nombor telefon.']);

        $hash = User::phoneHash($this->telefon);
        if ($hash) {
            $user = User::where('telefon_hash', $hash)->whereNotNull('email')->first();
            if ($user) {
                Password::broker()->sendResetLink(['email' => $user->email]);
            }
        }

        // Same reply whether or not the account exists.
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}