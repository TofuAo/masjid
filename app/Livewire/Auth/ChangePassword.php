<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ChangePassword extends Component
{
    public string $current = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function save()
    {
        $this->validate([
            'current' => 'required|string',
            'password' => 'required|string|min:6|confirmed|different:current',
        ], [
            'current.required' => 'Sila masukkan kata laluan semasa.',
            'password.min' => 'Kata laluan baharu sekurang-kurangnya 6 aksara.',
            'password.confirmed' => 'Pengesahan kata laluan tidak sama.',
            'password.different' => 'Kata laluan baharu mesti berbeza.',
        ]);

        $user = Auth::user();
        if (! $user->password || ! Hash::check($this->current, $user->password)) {
            $this->addError('current', 'Kata laluan semasa salah.');
            return;
        }

        $user->update(['password' => $this->password, 'must_change_password' => false]);
        session()->flash('status', 'Kata laluan telah ditukar.');

        return $this->redirect(route('dashboard'));
    }

    public function render()
    {
        return view('livewire.auth.change-password');
    }
}