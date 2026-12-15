<?php

namespace App\Livewire\Teachers;

use App\Models\Kelas;
use App\Models\User;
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

    public function updating(string $name): void
    {
        if (in_array($name, ['search', 'status'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $query = User::query()->where('role', 'teacher')->with('teacher')->orderBy('nama');

        if ($this->status !== '') {
            $query->where('status', $this->status);
        }
        if ($this->search !== '') {
            $s = $this->search;
            $hash = User::phoneHash($s);
            $query->where(function ($w) use ($s, $hash) {
                $w->where('nama', 'like', "%{$s}%");
                if ($hash && strlen(preg_replace('/\D/', '', $s)) >= 8) {
                    $w->orWhere('telefon_hash', $hash);
                }
            });
        }

        $rows = $query->paginate(15);
        $counts = Kelas::whereIn('guru_id', $rows->pluck('id'))->selectRaw('guru_id, count(*) as n')->groupBy('guru_id')->pluck('n', 'guru_id');

        return view('livewire.teachers.index', [
            'rows' => $rows,
            'counts' => $counts,
            'canCreate' => Auth::user()->hasAnyRole(['admin']),
        ]);
    }
}