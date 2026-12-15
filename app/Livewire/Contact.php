<?php

namespace App\Livewire;

use App\Models\ContactMessage;
use App\Models\Setting;
use App\Models\User;
use App\Services\Notifier;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Contact extends Component
{
    public string $subject = '';
    public string $message = '';
    public bool $sent = false;

    public function send(): void
    {
        $this->sent = false;
        $d = $this->validate([
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:3000',
        ], ['subject.required' => __('Sila masukkan tajuk.'), 'message.required' => __('Sila tulis mesej anda.')]);

        $user = Auth::user();
        ContactMessage::create(['user_id' => $user->id, 'subject' => $d['subject'], 'message' => $d['message']]);
        Notifier::many(User::where('role', 'admin')->where('status', 'aktif')->pluck('id'), __('Mesej baharu daripada :nama', ['nama' => $user->nama]), $d['subject'], route('contact'));

        $this->reset(['subject', 'message']);
        $this->sent = true;
    }

    public function markRead(int $id): void
    {
        abort_unless(Auth::user()->hasAnyRole(['admin']), 403);
        ContactMessage::findOrFail($id)->update(['read_at' => now()]);
    }

    public function render()
    {
        $isAdmin = Auth::user()->hasAnyRole(['admin']);

        return view('livewire.contact', [
            'isAdmin' => $isAdmin,
            'info' => Setting::getValue('masjid', []),
            'messages' => $isAdmin ? ContactMessage::with('user')->orderByRaw('read_at is null desc')->orderByDesc('id')->limit(100)->get() : collect(),
        ]);
    }
}