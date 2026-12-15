<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class AuditLogPage extends Component
{
    use WithPagination;

    public string $search = '';
    public string $action = '';
    public string $from = '';
    public string $to = '';

    public function updating(string $name): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $q = AuditLog::with('user')->orderByDesc('id');
        if ($this->search !== '') {
            $q->where(fn ($w) => $w->where('summary', 'like', '%'.$this->search.'%')->orWhereHas('user', fn ($u) => $u->where('nama', 'like', '%'.$this->search.'%')));
        }
        if ($this->action !== '') {
            $q->where('action', $this->action);
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->from)) {
            $q->whereDate('created_at', '>=', $this->from);
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->to)) {
            $q->whereDate('created_at', '<=', $this->to);
        }

        return view('livewire.admin.audit-log', [
            'rows' => $q->paginate(25),
            'actions' => AuditLog::select('action')->distinct()->orderBy('action')->pluck('action'),
        ]);
    }
}