<?php

namespace App\Livewire\Results;

use App\Models\Exam;
use App\Models\Result;
use App\Models\Student;
use App\Services\Notifier;
use App\Support\Menu;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Exams extends Component
{
    public ?string $message = null;

    public function toggleRelease(int $id): void
    {
        abort_unless(Auth::user()->hasAnyRole(['admin']), 403);

        $exam = Exam::findOrFail($id);
        $exam->update(['released' => ! $exam->released, 'released_at' => $exam->released ? null : now()]);

        if ($exam->released) {
            Notifier::many(Student::where('kelas_id', $exam->kelas_id)->pluck('user_id'), __('Keputusan dilepaskan'), $exam->subject, route('results'));
        }
        $this->message = $exam->released ? __('Keputusan dilepaskan kepada pelajar.') : __('Keputusan disembunyikan semula.');
    }

    public function render()
    {
        $user = Auth::user();
        $query = Exam::with('kelas')->orderByDesc('tarikh_exam');
        if (Menu::roleOf($user) === 'teacher') {
            $query->whereIn('kelas_id', $user->classIds());
        }

        $exams = $query->get();
        $entered = Result::whereIn('exam_id', $exams->pluck('id'))->selectRaw('exam_id, count(*) as n')->groupBy('exam_id')->pluck('n', 'exam_id');
        $expected = Student::whereIn('kelas_id', $exams->pluck('kelas_id'))->selectRaw('kelas_id, count(*) as n')->groupBy('kelas_id')->pluck('n', 'kelas_id');

        return view('livewire.results.exams', [
            'exams' => $exams,
            'entered' => $entered,
            'expected' => $expected,
            'isAdmin' => $user->hasAnyRole(['admin']),
            'canEnter' => $user->hasAnyRole(['admin', 'teacher']),
        ]);
    }
}