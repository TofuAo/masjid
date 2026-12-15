<?php

namespace App\Livewire\Classes;

use App\Models\Kelas;
use App\Models\User;
use App\Support\Menu;
use App\Support\Options;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Form extends Component
{
    public ?int $kelasId = null;
    public string $nama_kelas = '';
    public string $level = '';
    public string $guru_id = '';
    public string $jadual = '';
    public array $sessions = [];
    public string $yuran = '0';
    public string $kapasiti = '20';
    public string $status = 'aktif';
    public ?string $error = null;

    public function mount(?int $id = null): void
    {
        if ($id === null) {
            abort_unless(Auth::user()->hasAnyRole(['admin']), 403);
            return;
        }

        $k = Kelas::findOrFail($id);
        $me = Auth::user();
        if (Menu::roleOf($me) === 'teacher') {
            abort_unless($k->guru_id === $me->id, 403);
        }

        $this->kelasId = $k->id;
        $this->nama_kelas = $k->nama_kelas;
        $this->level = (string) $k->level;
        $this->guru_id = (string) ($k->guru_id ?? '');
        $this->jadual = (string) $k->jadual;
        $this->sessions = $k->sessions ?? [];
        $this->yuran = (string) (float) $k->yuran;
        $this->kapasiti = (string) $k->kapasiti;
        $this->status = $k->status;
    }

    private function canEdit(): bool
    {
        return Auth::user()->hasAnyRole(['admin']);
    }

    public function save()
    {
        abort_unless($this->canEdit(), 403);

        $d = $this->validate([
            'nama_kelas' => 'required|string|max:100',
            'level' => 'nullable|string|max:100',
            'guru_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'teacher')],
            'jadual' => 'nullable|string|max:255',
            'sessions' => 'nullable|array',
            'sessions.*' => Rule::in(Options::DAYS),
            'yuran' => 'required|numeric|min:0',
            'kapasiti' => 'required|integer|min:1',
            'status' => ['required', Rule::in(array_keys(Options::CLASS_STATUS))],
        ], [
            'nama_kelas.required' => __('Sila masukkan nama kelas.'),
            'yuran.required' => __('Sila masukkan yuran.'),
            'kapasiti.min' => __('Kapasiti mesti sekurang-kurangnya 1.'),
        ]);

        if ($this->kelasId) {
            $current = Kelas::withCount('students')->findOrFail($this->kelasId)->students_count;
            if ((int) $d['kapasiti'] < $current) {
                $this->addError('kapasiti', __('Kapasiti tidak boleh kurang daripada bilangan pelajar semasa (:n).', ['n' => $current]));
                return;
            }
        }

        $fields = [
            'nama_kelas' => $d['nama_kelas'],
            'level' => $d['level'] !== '' ? $d['level'] : null,
            'guru_id' => $d['guru_id'] !== '' ? (int) $d['guru_id'] : null,
            'jadual' => $d['jadual'] !== '' ? $d['jadual'] : null,
            'sessions' => array_values($d['sessions'] ?? []),
            'yuran' => $d['yuran'],
            'kapasiti' => (int) $d['kapasiti'],
            'status' => $d['status'],
        ];

        $this->kelasId ? Kelas::findOrFail($this->kelasId)->update($fields) : Kelas::create($fields);

        session()->flash('status', $this->kelasId ? __('Kelas dikemas kini.') : __('Kelas berjaya ditambah.'));

        return $this->redirect(route('classes'));
    }

    public function delete()
    {
        abort_unless($this->canEdit() && $this->kelasId, 403);

        $k = Kelas::withCount('students')->findOrFail($this->kelasId);
        if ($k->students_count > 0) {
            $this->error = __('Kelas ini masih mempunyai pelajar. Pindahkan pelajar dahulu.');
            return;
        }
        $k->delete();
        session()->flash('status', __('Kelas telah dipadam.'));

        return $this->redirect(route('classes'));
    }

    public function render()
    {
        return view('livewire.classes.form', [
            'editable' => $this->canEdit(),
            'teachers' => User::where('role', 'teacher')->where('status', 'aktif')->orderBy('nama')->get(),
            'days' => Options::DAYS,
            'statuses' => Options::CLASS_STATUS,
            'studentCount' => $this->kelasId ? Kelas::withCount('students')->find($this->kelasId)?->students_count : 0,
        ]);
    }
}