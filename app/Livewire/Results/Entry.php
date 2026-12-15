<?php

namespace App\Livewire\Results;

use App\Models\Exam;
use App\Models\Result;
use App\Models\Student;
use App\Models\User;
use App\Services\GradeService;
use App\Support\Menu;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Entry extends Component
{
    public int $examId;
    /** @var array<int, string> student user id => marks */
    public array $marks = [];
    public ?string $error = null;
    public ?string $saved = null;

    public function mount(int $id): void
    {
        $exam = Exam::findOrFail($id);
        $me = Auth::user();
        if (Menu::roleOf($me) === 'teacher') {
            abort_unless(in_array($exam->kelas_id, $me->classIds()), 403);
        }

        $this->examId = $exam->id;
        $existing = Result::where('exam_id', $exam->id)->pluck('markah', 'student_id');
        foreach ($this->students($exam) as $s) {
            $this->marks[$s->user_id] = isset($existing[$s->user_id]) ? (string) $existing[$s->user_id] : '';
        }
    }

    private function students(Exam $exam)
    {
        return Student::with('user')->where('kelas_id', $exam->kelas_id)->get()
            ->filter(fn ($s) => $s->user && in_array($s->user->status, ['aktif', 'cuti', 'tamat'], true))
            ->sortBy(fn ($s) => $s->user->nama)->values();
    }

    public function save(): void
    {
        $this->error = $this->saved = null;
        $exam = Exam::findOrFail($this->examId);
        $me = Auth::user();

        if (Menu::roleOf($me) === 'teacher' && $exam->released) {
            $this->error = __('Keputusan telah dilepaskan. Hubungi admin untuk pindaan.');
            return;
        }

        $allowed = $this->students($exam)->pluck('user_id')->all();
        foreach ($this->marks as $studentId => $value) {
            $value = trim((string) $value);
            if (! in_array((int) $studentId, $allowed, true)) {
                $this->error = __('Data markah tidak sah.');
                return;
            }
            if ($value !== '' && (! ctype_digit($value) || (int) $value > 100)) {
                $this->error = __('Markah mesti nombor bulat antara 0 dan 100.');
                return;
            }
        }

        $n = 0;
        foreach ($this->marks as $studentId => $value) {
            $value = trim((string) $value);
            if ($value === '') {
                Result::where('exam_id', $exam->id)->where('student_id', $studentId)->delete();
                continue;
            }
            $gred = GradeService::gradeFor((int) $value);
            Result::updateOrCreate(
                ['exam_id' => $exam->id, 'student_id' => (int) $studentId],
                ['markah' => (int) $value, 'gred' => $gred, 'status' => GradeService::statusFor($gred)],
            );
            $n++;
        }

        $this->saved = __('Markah disimpan untuk :n pelajar.', ['n' => $n]);
    }

    public function render()
    {
        $exam = Exam::with('kelas')->findOrFail($this->examId);

        return view('livewire.results.entry', [
            'exam' => $exam,
            'students' => $this->students($exam),
            'preview' => collect($this->marks)->map(fn ($v) => ctype_digit(trim((string) $v)) && (int) $v <= 100 ? GradeService::gradeFor((int) $v) : '-'),
        ]);
    }
}