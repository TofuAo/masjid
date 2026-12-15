<?php

namespace App\Livewire\Reports;

use App\Models\Kelas;
use App\Services\ReportService;
use App\Support\Menu;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $from = '';
    public string $to = '';
    public string $kelas = '';

    public function mount(): void
    {
        $this->from = now()->startOfMonth()->toDateString();
        $this->to = now()->endOfMonth()->toDateString();
    }

    private function validDate(string $d): bool
    {
        return (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) && checkdate((int) substr($d, 5, 2), (int) substr($d, 8, 2), (int) substr($d, 0, 4));
    }

    public function render()
    {
        $user = Auth::user();
        $isTeacher = Menu::roleOf($user) === 'teacher';
        $classes = $isTeacher ? Kelas::whereIn('id', $user->classIds())->orderBy('nama_kelas')->get() : Kelas::orderBy('nama_kelas')->get();

        $from = $this->validDate($this->from) ? $this->from : now()->startOfMonth()->toDateString();
        $to = $this->validDate($this->to) ? $this->to : now()->endOfMonth()->toDateString();
        $ids = $classes->pluck('id')->all();
        if ($this->kelas !== '' && in_array((int) $this->kelas, $ids, true)) {
            $ids = [(int) $this->kelas];
        }

        return view('livewire.reports.index', [
            'report' => ReportService::build($from, $to, $ids),
            'classes' => $classes,
            'showAttendance' => $user->hasAnyRole(['admin', 'pic', 'teacher']),
            'showPayments' => $user->hasAnyRole(['admin', 'pic', 'ib']),
            'query' => http_build_query(['from' => $from, 'to' => $to, 'kelas' => $this->kelas]),
        ]);
    }
}