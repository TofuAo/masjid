<?php

namespace App\Livewire\Students;

use App\Models\Kelas;
use App\Models\Student;
use App\Models\User;
use App\Support\Menu;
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
    public string $alamat = '';
    public string $kelas_id = '';
    public string $tarikh_daftar = '';
    public string $email = '';
    public string $status = 'aktif';
    public string $password = '';

    public function mount(?int $id = null): void
    {
        $this->tarikh_daftar = now()->toDateString();
        if ($id === null) {
            abort_unless(Auth::user()->hasAnyRole(['admin']), 403);
            return;
        }

        $u = User::where('role', 'student')->with('student')->findOrFail($id);
        $me = Auth::user();
        if (Menu::roleOf($me) === 'teacher') {
            abort_unless(in_array($u->student?->kelas_id, $me->classIds()), 403);
        }

        $this->userId = $u->id;
        $this->nama = $u->nama;
        $this->ic = (string) $u->ic;
        $this->umur = (string) $u->umur;
        $this->telefon = (string) $u->telefon;
        $this->alamat = (string) $u->alamat;
        $this->kelas_id = (string) ($u->student?->kelas_id ?? '');
        $this->tarikh_daftar = (string) ($u->student?->tarikh_daftar ?? '');
        $this->email = (string) $u->email;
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
            'umur' => 'required|integer|between:1,150',
            'telefon' => ['required', 'string', 'max:20', function ($attr, $value, $fail) {
                $hash = User::phoneHash($value);
                if (! $hash) {
                    $fail(__('Nombor telefon tidak sah.'));
                } elseif (User::where('telefon_hash', $hash)->when($this->userId, fn ($q) => $q->where('id', '!=', $this->userId))->exists()) {
                    $fail(__('Nombor telefon ini sudah digunakan oleh pengguna lain.'));
                }
            }],
            'alamat' => 'nullable|string|max:500',
            'kelas_id' => 'nullable|exists:classes,id',
            'tarikh_daftar' => 'required|date_format:Y-m-d',
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->userId)],
            'status' => ['required', Rule::in(array_keys(Options::STUDENT_STATUS))],
            'password' => [$this->userId ? 'nullable' : 'required', 'string', 'min:5'],
        ], [
            'nama.required' => __('Sila masukkan nama.'),
            'ic.digits' => __('Nombor IC mesti 12 digit.'),
            'ic.unique' => __('Nombor IC ini sudah didaftarkan.'),
            'umur.required' => __('Sila masukkan umur.'),
            'telefon.required' => __('Sila masukkan nombor telefon.'),
            'email.unique' => __('E-mel ini sudah digunakan.'),
            'password.required' => __('Sila masukkan kata laluan.'),
            'password.min' => __('Kata laluan mestilah sekurang-kurangnya 5 aksara.'),
        ]);

        if ($d['kelas_id'] !== '') {
            $k = Kelas::find($d['kelas_id']);
            $taken = Student::where('kelas_id', $k->id)->when($this->userId, fn ($q) => $q->where('user_id', '!=', $this->userId))->count();
            if ($taken >= $k->kapasiti) {
                $this->addError('kelas_id', __('Kelas :nama sudah penuh.', ['nama' => $k->nama_kelas]));
                return;
            }
        }

        DB::transaction(function () use ($d) {
            $fields = [
                'nama' => $d['nama'],
                'ic' => $d['ic'] !== '' ? $d['ic'] : null,
                'umur' => (int) $d['umur'],
                'telefon' => $d['telefon'],
                'alamat' => $d['alamat'] !== '' ? $d['alamat'] : null,
                'email' => $d['email'] !== '' ? $d['email'] : null,
                'status' => $d['status'],
            ];
            if ($d['password'] !== '') {
                $fields['password'] = $d['password'];
            }

            $user = $this->userId ? tap(User::findOrFail($this->userId))->update($fields) : User::create($fields + ['role' => 'student']);

            Student::updateOrCreate(['user_id' => $user->id], [
                'kelas_id' => $d['kelas_id'] !== '' ? (int) $d['kelas_id'] : null,
                'tarikh_daftar' => $d['tarikh_daftar'],
            ]);
        });

        session()->flash('status', $this->userId ? __('Maklumat pelajar dikemas kini.') : __('Pelajar berjaya ditambah.'));

        return $this->redirect(route('students'));
    }

    public function delete()
    {
        abort_unless($this->canEdit() && $this->userId, 403);
        User::where('role', 'student')->findOrFail($this->userId)->delete();
        session()->flash('status', __('Pelajar telah dipadam.'));

        return $this->redirect(route('students'));
    }

    public function render()
    {
        return view('livewire.students.form', [
            'classes' => Kelas::orderBy('nama_kelas')->get(),
            'editable' => $this->canEdit(),
            'statuses' => Options::STUDENT_STATUS,
        ]);
    }
}