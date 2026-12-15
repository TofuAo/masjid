<?php

namespace App\Livewire\Results;

use App\Models\Exam;
use App\Models\Kelas;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ExamForm extends Component
{
    public ?int $examId = null;
    public string $kelas_id = '';
    public string $subject = '';
    public string $tarikh_exam = '';
    public string $semester = '';
    public string $tahun = '';
    public ?string $error = null;

    public function mount(?int $id = null): void
    {
        $this->tarikh_exam = now()->toDateString();
        $this->tahun = (string) now()->year;
        if ($id === null) {
            return;
        }

        $e = Exam::findOrFail($id);
        $this->examId = $e->id;
        $this->kelas_id = (string) $e->kelas_id;
        $this->subject = $e->subject;
        $this->tarikh_exam = $e->tarikh_exam;
        $this->semester = (string) ($e->semester ?? '');
        $this->tahun = (string) ($e->tahun ?? '');
    }

    public function save()
    {
        $d = $this->validate([
            'kelas_id' => 'required|exists:classes,id',
            'subject' => 'required|string|max:255',
            'tarikh_exam' => 'required|date_format:Y-m-d',
            'semester' => 'nullable|in:1,2',
            'tahun' => 'nullable|integer|between:2000,2100',
        ], [
            'kelas_id.required' => __('Sila pilih kelas.'),
            'subject.required' => __('Sila masukkan subjek.'),
        ]);

        $fields = [
            'kelas_id' => (int) $d['kelas_id'],
            'subject' => $d['subject'],
            'tarikh_exam' => $d['tarikh_exam'],
            'semester' => $d['semester'] !== '' ? (int) $d['semester'] : null,
            'tahun' => $d['tahun'] !== '' ? (int) $d['tahun'] : null,
        ];

        $this->examId ? Exam::findOrFail($this->examId)->update($fields) : Exam::create($fields);
        session()->flash('status', $this->examId ? __('Peperiksaan dikemas kini.') : __('Peperiksaan berjaya ditambah.'));

        return $this->redirect(route('exams'));
    }

    public function delete()
    {
        $exam = Exam::withCount('results')->findOrFail($this->examId);
        if ($exam->results_count > 0) {
            $this->error = __('Peperiksaan ini sudah mempunyai keputusan dan tidak boleh dipadam.');
            return;
        }
        $exam->delete();
        session()->flash('status', __('Peperiksaan telah dipadam.'));

        return $this->redirect(route('exams'));
    }

    public function render()
    {
        return view('livewire.results.exam-form', ['classes' => Kelas::orderBy('nama_kelas')->get()]);
    }
}