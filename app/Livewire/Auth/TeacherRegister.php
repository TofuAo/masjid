<?php

namespace App\Livewire\Auth;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class TeacherRegister extends Component
{
    public const SPECIALTIES = [
        'Al-Quran', 'Tajwid', 'Fardhu Ain', 'Hadith', 'Fiqh',
        'Seerah', 'Tafsir', 'Bahasa Arab', 'Akidah', 'Tasawwuf',
    ];

    public string $nama = '';
    public string $telefon = '';
    public string $email = '';
    public array $kepakaran = [];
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
            'email' => 'nullable|email|max:255|unique:users,email',
            'kepakaran' => 'required|array|min:1',
            'kepakaran.*' => 'in:'.implode(',', self::SPECIALTIES),
            'password' => 'required|string|min:5|confirmed',
        ], [
            'nama.required' => __('Sila masukkan nama.'),
            'telefon.required' => __('Sila masukkan nombor telefon.'),
            'email.unique' => __('E-mel ini sudah digunakan.'),
            'kepakaran.required' => __('Sila pilih sekurang-kurangnya satu kepakaran.'),
            'kepakaran.min' => __('Sila pilih sekurang-kurangnya satu kepakaran.'),
            'password.min' => __('Kata laluan mestilah sekurang-kurangnya 5 aksara.'),
            'password.confirmed' => __('Pengesahan kata laluan tidak sama.'),
        ]);

        $user = DB::transaction(function () use ($d) {
            $user = User::create([
                'nama' => $d['nama'],
                'telefon' => $d['telefon'],
                'email' => $d['email'] !== '' ? $d['email'] : null,
                'password' => $d['password'],
                'role' => 'teacher',
                'status' => 'menunggu',
            ]);
            Teacher::create(['user_id' => $user->id, 'kepakaran' => array_values($d['kepakaran'])]);

            return $user;
        });

        Auth::login($user);
        session()->regenerate();

        return $this->redirect(route('dashboard'));
    }

    public function render()
    {
        return view('livewire.auth.teacher-register', ['specialties' => self::SPECIALTIES]);
    }
}