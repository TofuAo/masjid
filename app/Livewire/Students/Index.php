<?php

namespace App\Livewire\Students;

use App\Models\Kelas;
use App\Models\User;
use App\Support\Menu;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = 'aktif';
    public string $kelas = '';

    public function updating(string $name): void
    {
        if (in_array($name, ['search', 'status', 'kelas'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'kelas']);
        $this->status = 'aktif';
        $this->resetPage();
    }

    public function render()
    {
        $user = Auth::user();
        $isTeacher = Menu::roleOf($user) === 'teacher';

        $query = User::query()->where('role', 'student')->with('student.kelas')->orderBy('nama');

        if ($isTeacher) {
            $query->whereHas('student', fn ($s) => $s->whereIn('kelas_id', $user->classIds()));
        }
        if ($this->status !== '') {
            $query->where('status', $this->status);
        }
        if ($this->kelas !== '') {
            $query->whereHas('student', fn ($s) => $s->where('kelas_id', $this->kelas));
        }
        if ($this->search !== '') {
            $s = $this->search;
            $hash = User::phoneHash($s);
            $query->where(function ($w) use ($s, $hash) {
                $w->where('nama', 'like', "%{$s}%")->orWhere('ic', 'like', "%{$s}%");
                if ($hash && strlen(preg_replace('/\D/', '', $s)) >= 8) {
                    $w->orWhere('telefon_hash', $hash);
                }
            });
        }

        $classes = $isTeacher ? Kelas::whereIn('id', $user->classIds())->orderBy('nama_kelas')->get() : Kelas::orderBy('nama_kelas')->get();

        return view('livewire.students.index', [
            'rows' => $query->paginate(15),
            'classes' => $classes,
            'canCreate' => $user->hasAnyRole(['admin']),
        ]);
    }
}