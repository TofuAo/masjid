<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Users extends Component
{
    public string $search = '';
    public string $role = '';
    public ?int $tempForId = null;
    public ?string $tempPassword = null;

    /** Admin sets a temporary password. The user must change it at next login. */
    public function resetPassword(int $id): void
    {
        $user = User::findOrFail($id);
        $temp = Str::password(10, true, true, false);

        $user->update([
            'password' => $temp,
            'must_change_password' => true,
            'failed_login_attempts' => 0,
            'locked_until' => null,
        ]);

        $this->tempForId = $id;
        $this->tempPassword = $temp;
    }

    public function render()
    {
        $query = User::query()->orderBy('nama');

        if ($this->search !== '') {
            $s = $this->search;
            $query->where(fn ($w) => $w->where('nama', 'like', "%{$s}%")->orWhere('ic', 'like', "%{$s}%"));
        }
        if ($this->role !== '') {
            $query->where('role', $this->role);
        }

        return view('livewire.admin.users', ['users' => $query->limit(200)->get()]);
    }
}