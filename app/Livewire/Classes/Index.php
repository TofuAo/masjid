<?php

namespace App\Livewire\Classes;

use App\Models\Kelas;
use App\Support\Menu;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $search = '';
    public string $status = '';

    public function render()
    {
        $user = Auth::user();
        $query = Kelas::query()->with('guru')->withCount('students')->orderBy('nama_kelas');

        if (Menu::roleOf($user) === 'teacher') {
            $query->where('guru_id', $user->id);
        }
        if ($this->status !== '') {
            $query->where('status', $this->status);
        }
        if ($this->search !== '') {
            $query->where('nama_kelas', 'like', '%'.$this->search.'%');
        }

        return view('livewire.classes.index', ['rows' => $query->get(), 'canCreate' => $user->hasAnyRole(['admin'])]);
    }
}