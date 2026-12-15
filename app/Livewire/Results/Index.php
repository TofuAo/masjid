<?php

namespace App\Livewire\Results;

use App\Models\Exam;
use App\Models\Result;
use App\Services\GradeService;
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
    public string $examId = '';
    public string $tahun = '';
    public string $semester = '';
    public string $gred = '';

    public function updating(string $name): void
    {
        if (in_array($name, ['search', 'examId', 'tahun', 'semester', 'gred'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $user = Auth::user();
        $role = Menu::roleOf($user);

        if ($role === 'student') {
            $results = Result::with('exam.kelas')->where('student_id', $user->id)
                ->whereHas('exam', fn ($q) => $q->where('released', true))->get()
                ->sortByDesc(fn ($r) => $r->exam->tarikh_exam)->values();

            $groups = $results->groupBy(fn ($r) => $r->exam->semester || $r->exam->tahun
                ? trim(($r->exam->semester ? __('Semester').' '.$r->exam->semester.', ' : '').($r->exam->tahun ?? ''), ' ,')
                : __('Lain-lain'));

            return view('livewire.results.student', [
                'groups' => $groups,
                'total' => $results->count(),
                'pass' => $results->where('status', 'lulus')->count(),
                'avg' => $results->count() ? round($results->avg('markah'), 1) : 0,
            ]);
        }

        $query = Result::with(['student', 'exam.kelas'])->orderByDesc('id');
        if ($role === 'teacher') {
            $query->whereHas('exam', fn ($q) => $q->whereIn('kelas_id', $user->classIds()));
        }
        if ($this->search !== '') {
            $query->whereHas('student', fn ($u) => $u->where('nama', 'like', '%'.$this->search.'%'));
        }
        if ($this->examId !== '') {
            $query->where('exam_id', $this->examId);
        }
        if ($this->tahun !== '') {
            $query->whereHas('exam', fn ($q) => $q->where('tahun', $this->tahun));
        }
        if ($this->semester !== '') {
            $query->whereHas('exam', fn ($q) => $q->where('semester', $this->semester));
        }
        if ($this->gred !== '') {
            $query->where('gred', $this->gred);
        }

        $all = (clone $query)->withoutEagerLoads()->get(['id', 'markah', 'status']);

        $examQuery = Exam::with('kelas')->orderByDesc('tarikh_exam');
        if ($role === 'teacher') {
            $examQuery->whereIn('kelas_id', $user->classIds());
        }

        return view('livewire.results.admin', [
            'rows' => $query->paginate(15),
            'exams' => $examQuery->get(),
            'years' => Exam::whereNotNull('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun'),
            'grades' => collect(GradeService::ranges())->pluck('gred'),
            'stats' => [
                'total' => $all->count(),
                'pass' => $all->where('status', 'lulus')->count(),
                'fail' => $all->where('status', 'gagal')->count(),
                'avg' => $all->count() ? round($all->avg('markah'), 1) : 0,
            ],
            'isAdmin' => $user->hasAnyRole(['admin']),
        ]);
    }
}