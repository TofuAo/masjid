<?php

namespace App\Livewire\Teachers;

use App\Models\Teacher;
use App\Models\User;
use App\Support\Options;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Form extends Component
{
    public ?int $userId = null;
    public string $nama = '';
    public string $ic = '';
    public string $umur = '';
    public string $telefon = '';
    public string $email = '';
    public string $alamat = '';
    public array $kepakaran = [];
    public string $status = 'aktif';
    public string $password = '';

    public function mount(?int $id = null): void
    {
        if ($id === null) {
            abort_unless(Auth::user()->hasAnyRole(['admin']), 403);
            return;
        }

        $u = User::where('role', 'teacher')->with('teacher')->findOrFail($id);
        $this->userId = $u->id;
        $this->nama = $u->nama;
        $this->ic = (string) $u->ic;
        $this->umur = (string) $u->umur;
        $this->telefon = (string) $u->telefon;
        $this->email = (string) $u->email;
        $this->alamat = (string) $u->alamat;
        $this->kepakaran = $u->teacher?->kepakaran ?? [];
        $this->status = $u->status;
    }

    private function canEdit(): bool
    {
        return Auth::user()->hasAnyRole(['admin']);
    }

    public function save()
    {
        abort_unless($this->canEdit(), 403);
        $this->ic = preg_replace('/\D/', '', $this->ic);
        $this->email = trim($this->email);

        $d = $this->validate([
            'nama' => 'required|string|min:2|max:100',
            'ic' => ['nullable', 'digits:12', Rule::unique('users', 'ic')->ignore($this->userId)],
            'umur' => 'nullable|integer|between:1,150',
            'telefon' => ['required', 'string', 'max:20', function ($attr, $value, $fail) {
                $hash = User::phoneHash($value);
                if (! $hash) {
                    $fail(__('Nombor telefon tidak sah.'));
                } elseif (User::where('telefon_hash', $hash)->when($this->userId, fn ($q) => $q->where('id', '!=', $this->userId))->exists()) {
                    $fail(__('Nombor telefon ini sudah digunakan oleh pengguna lain.'));
                }
            }],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->userId)],
            'alamat' => 'nullable|string|max:500',
            'kepakaran' => 'required|array|min:1',
            'kepakaran.*' => Rule::in(Options::SPECIALTIES),
            'status' => ['required', Rule::in(array_keys(Options::USER_STATUS))],
            'password' => [$this->userId ? 'nullable' : 'required', 'string', 'min:5'],
        ], [
            'nama.required' => __('Sila masukkan nama.'),
            'ic.digits' => __('Nombor IC mesti 12 digit.'),
            'ic.unique' => __('Nombor IC ini sudah didaftarkan.'),
            'telefon.required' => __('Sila masukkan nombor telefon.'),
            'email.unique' => __('E-mel ini sudah digunakan.'),
            'kepakaran.required' => __('Sila pilih sekurang-kurangnya satu kepakaran.'),
            'kepakaran.min' => __('Sila pilih sekurang-kurangnya satu kepakaran.'),
            'password.required' => __('Sila masukkan kata laluan.'),
            'password.min' => __('Kata laluan mestilah sekurang-kurangnya 5 aksara.'),
        ]);

        DB::transaction(function () use ($d) {
            $fields = [
                'nama' => $d['nama'],
                'ic' => $d['ic'] !== '' ? $d['ic'] : null,
                'umur' => $d['umur'] !== '' ? (int) $d['umur'] : null,
                'telefon' => $d['telefon'],
                'email' => $d['email'] !== '' ? $d['email'] : null,
                'alamat' => $d['alamat'] !== '' ? $d['alamat'] : null,
                'status' => $d['status'],
            ];
            if ($d['password'] !== '') {
                $fields['password'] = $d['password'];
            }

            $user = $this->userId ? tap(User::findOrFail($this->userId))->update($fields) : User::create($fields + ['role' => 'teacher']);
            Teacher::updateOrCreate(['user_id' => $user->id], ['kepakaran' => array_values($d['kepakaran'])]);
        });

        session()->flash('status', $this->userId ? __('Maklumat guru dikemas kini.') : __('Guru berjaya ditambah.'));

        return $this->redirect(route('teachers'));
    }

    public function render()
    {
        return view('livewire.teachers.form', [
            'editable' => $this->canEdit(),
            'specialties' => Options::SPECIALTIES,
            'statuses' => Options::USER_STATUS,
        ]);
    }
}