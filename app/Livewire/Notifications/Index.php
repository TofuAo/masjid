<?php

namespace App\Livewire\Notifications;

use App\Models\UserNotification;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public function open(int $id)
    {
        $n = UserNotification::where('user_id', Auth::id())->find($id);
        abort_unless($n, 404);
        $n->update(['read_at' => $n->read_at ?? now()]);

        if ($n->link && str_starts_with($n->link, url('/'))) {
            return $this->redirect($n->link);
        }
    }

    public function markAll(): void
    {
        UserNotification::where('user_id', Auth::id())->whereNull('read_at')->update(['read_at' => now()]);
    }

    public function render()
    {
        return view('livewire.notifications.index', [
            'items' => UserNotification::where('user_id', Auth::id())->orderByDesc('id')->limit(50)->get(),
        ]);
    }
}