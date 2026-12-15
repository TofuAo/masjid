<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Profile extends Component
{
    public string $email = '';
    public string $telefon = '';
    public string $ic = '';
    public string $alamat = '';
    public string $umur = '';
    public bool $saved = false;

    public function mount(): void
    {
        $user = Auth::user();
        $this->email = (string) $user->email;
        $this->telefon = (string) $user->telefon;
        $this->ic = (string) $user->ic;
        $this->alamat = (string) $user->alamat;
        $this->umur = (string) $user->umur;
    }

    public function save(): void
    {
        $user = Auth::user();
        $this->saved = false;
        $this->email = trim($this->email);
        $this->ic = preg_replace('/\D/', '', $this->ic);

        $d = $this->validate([
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'telefon' => ['required', 'string', 'max:20', function ($attr, $value, $fail) use ($user) {
                $hash = User::phoneHash($value);
                if (! $hash) {
                    $fail(__('Nombor telefon tidak sah.'));
                } elseif (User::where('telefon_hash', $hash)->where('id', '!=', $user->id)->exists()) {
                    $fail(__('Nombor telefon ini sudah digunakan oleh pengguna lain.'));
                }
            }],
            'ic' => ['nullable', 'digits:12', Rule::unique('users', 'ic')->ignore($user->id)],
            'alamat' => 'nullable|string|max:500',
            'umur' => 'nullable|integer|between:1,150',
        ], [
            'email.email' => __('Format e-mel tidak sah.'),
            'email.unique' => __('E-mel ini sudah digunakan.'),
            'telefon.required' => __('Nombor telefon diperlukan kerana ia digunakan untuk log masuk.'),
            'ic.digits' => __('Nombor IC mesti 12 digit.'),
            'ic.unique' => __('Nombor IC ini sudah didaftarkan.'),
        ]);

        $user->update([
            'email' => $d['email'] !== '' ? $d['email'] : null,
            'telefon' => $d['telefon'],
            'ic' => $d['ic'] !== '' ? $d['ic'] : null,
            'alamat' => $d['alamat'] !== '' ? $d['alamat'] : null,
            'umur' => $d['umur'] !== '' ? (int) $d['umur'] : null,
        ]);

        $this->saved = true;
    }

    public function render()
    {
        return view('livewire.profile', ['user' => Auth::user()]);
    }
}