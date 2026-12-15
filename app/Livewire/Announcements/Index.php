<?php

namespace App\Livewire\Announcements;

use App\Models\Announcement;
use App\Models\User;
use App\Services\Notifier;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public const AUDIENCES = ['all' => 'Semua', 'students' => 'Pelajar', 'teachers' => 'Guru', 'staff' => 'Kakitangan'];

    public bool $showForm = false;
    public ?int $editingId = null;
    public string $title = '';
    public string $content = '';
    public string $audience = 'all';
    public string $priority = 'normal';
    public string $status = 'draf';

    private function admin(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['admin']), 403);
    }

    public function create(): void
    {
        $this->admin();
        $this->reset(['editingId', 'title', 'content']);
        $this->audience = 'all';
        $this->priority = 'normal';
        $this->status = 'draf';
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $this->admin();
        $a = Announcement::findOrFail($id);
        $this->editingId = $a->id;
        $this->title = $a->title;
        $this->content = $a->content;
        $this->audience = $a->audience;
        $this->priority = $a->priority;
        $this->status = $a->status;
        $this->showForm = true;
    }

    public function cancel(): void
    {
        $this->showForm = false;
    }

    public function save(): void
    {
        $this->admin();
        $d = $this->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string|max:5000',
            'audience' => 'required|in:'.implode(',', array_keys(self::AUDIENCES)),
            'priority' => 'required|in:normal,penting',
            'status' => 'required|in:draf,diterbitkan',
        ], ['title.required' => __('Sila masukkan tajuk.'), 'content.required' => __('Sila masukkan kandungan.')]);

        $a = $this->editingId ? Announcement::findOrFail($this->editingId) : new Announcement(['created_by' => Auth::id()]);
        $firstPublish = $d['status'] === 'diterbitkan' && ! $a->published_at;
        $a->fill($d);
        if ($firstPublish) {
            $a->published_at = now();
        }
        $a->save();

        if ($firstPublish) {
            $roles = match ($a->audience) {
                'students' => ['student'],
                'teachers' => ['teacher'],
                'staff' => ['admin', 'pic', 'ib', 'teacher'],
                default => ['student', 'teacher', 'admin', 'pic', 'ib'],
            };
            Notifier::many(User::where('status', 'aktif')->whereIn('role', $roles)->where('id', '!=', Auth::id())->pluck('id'), __('Pengumuman baharu'), $a->title, route('announcements'));
        }

        $this->showForm = false;
        session()->flash('status', __('Pengumuman disimpan.'));
    }

    public function delete(int $id): void
    {
        $this->admin();
        Announcement::findOrFail($id)->delete();
        session()->flash('status', __('Pengumuman dipadam.'));
    }

    public function render()
    {
        $user = Auth::user();

        return view('livewire.announcements.index', [
            'items' => Announcement::visibleTo($user)->with('author')->orderByDesc('priority')->orderByDesc('id')->get(),
            'isAdmin' => $user->hasAnyRole(['admin']),
            'audiences' => self::AUDIENCES,
        ]);
    }
}