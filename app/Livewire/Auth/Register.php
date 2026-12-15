<?php

namespace App\Livewire\Auth;

use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class Register extends Component
{
    public string $nama = '';
    public string $telefon = '';
    public string $umur = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register()
    {
        $this->email = trim($this->email);

        $d = $this->validate([
            'nama' => 'required|string|min:2|max:100',
            'telefon' => ['required', 'string', 'max:20', function ($attr, $value, $fail) {
                $hash = User::phoneHash($value);
                if (! $hash) {
                    $fail(__('Nombor telefon tidak sah.'));
                } elseif (User::where('telefon_hash', $hash)->exists()) {
                    $fail(__('Nombor telefon ini sudah didaftarkan.'));
                }
            }],
            'umur' => 'nullable|integer|between:1,150',
            'email' => 'nullable|email|max:255|unique:users,email',
            'password' => 'required|string|min:5|confirmed',
        ], [
            'nama.required' => __('Sila masukkan nama.'),
            'telefon.required' => __('Sila masukkan nombor telefon.'),
            'umur.integer' => __('Umur mesti nombor.'),
            'email.unique' => __('E-mel ini sudah digunakan.'),
            'password.min' => __('Kata laluan mestilah sekurang-kurangnya 5 aksara.'),
            'password.confirmed' => __('Pengesahan kata laluan tidak sama.'),
        ]);

        $user = DB::transaction(function () use ($d) {
            $user = User::create([
                'nama' => $d['nama'],
                'telefon' => $d['telefon'],
                'umur' => $d['umur'] !== '' ? (int) $d['umur'] : null,
                'email' => $d['email'] !== '' ? $d['email'] : null,
                'password' => $d['password'],
                'role' => 'student',
                'status' => 'menunggu',
            ]);
            Student::create(['user_id' => $user->id, 'tarikh_daftar' => now()->toDateString()]);

            return $user;
        });

        Auth::login($user);
        session()->regenerate();

        return $this->redirect(route('dashboard'));
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}