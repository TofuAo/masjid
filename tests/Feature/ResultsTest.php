<?php

namespace Tests\Feature;

use App\Livewire\Results\Entry;
use App\Livewire\Results\ExamForm;
use App\Livewire\Results\Exams;
use App\Livewire\Results\Grades;
use App\Livewire\Results\Index as ResultIndex;
use App\Models\Exam;
use App\Models\Result;
use App\Services\GradeService;
use Livewire\Livewire;
use Tests\AppTestCase;

class ResultsTest extends AppTestCase
{
    private function exam(?\App\Models\User $teacher = null, array $over = []): Exam
    {
        return Exam::create($over + ['kelas_id' => $this->makeClass($teacher)->id, 'subject' => 'Tajwid', 'tarikh_exam' => '2026-09-12', 'semester' => 2, 'tahun' => 2026]);
    }

    public function test_admin_creates_an_exam_and_teachers_cannot(): void
    {
        $kelas = $this->makeClass();

        $this->actingAs($this->makeUser('teacher'))->get('/peperiksaan/baru')->assertForbidden();

        $this->actingAs($this->makeUser('admin'));
        Livewire::test(ExamForm::class)
            ->set('kelas_id', (string) $kelas->id)->set('subject', 'Fiqh Ibadah')->set('semester', '2')
            ->call('save')->assertRedirect(route('exams'));

        $e = Exam::first();
        $this->assertSame('Fiqh Ibadah', $e->subject);
        $this->assertSame(2, $e->semester);
        $this->assertFalse($e->released);
    }

    public function test_teacher_enters_marks_with_automatic_grades(): void
    {
        $teacher = $this->makeUser('teacher');
        $exam = $this->exam($teacher);
        $a = $this->makeUser('student');
        $b = $this->makeUser('student');
        $this->enroll($a, $exam->kelas);
        $this->enroll($b, $exam->kelas);

        $this->actingAs($teacher);
        Livewire::test(Entry::class, ['id' => $exam->id])
            ->set("marks.{$a->id}", '96')->set("marks.{$b->id}", '52')
            ->call('save')->assertSet('saved', 'Markah disimpan untuk 2 pelajar.');

        $ra = Result::where('student_id', $a->id)->first();
        $rb = Result::where('student_id', $b->id)->first();
        $this->assertSame(['A+', 'lulus'], [$ra->gred, $ra->status]);
        $this->assertSame(['D', 'gagal'], [$rb->gred, $rb->status]);
    }

    public function test_invalid_marks_are_rejected_and_blank_clears_a_mark(): void
    {
        $teacher = $this->makeUser('teacher');
        $exam = $this->exam($teacher);
        $a = $this->makeUser('student');
        $this->enroll($a, $exam->kelas);

        $this->actingAs($teacher);
        $c = Livewire::test(Entry::class, ['id' => $exam->id]);
        $c->set("marks.{$a->id}", '101')->call('save')->assertSet('error', 'Markah mesti nombor bulat antara 0 dan 100.');
        $c->set("marks.{$a->id}", 'abc')->call('save')->assertSet('error', 'Markah mesti nombor bulat antara 0 dan 100.');
        $this->assertSame(0, Result::count());

        $c->set("marks.{$a->id}", '80')->call('save');
        $this->assertSame(1, Result::count());
        $c->set("marks.{$a->id}", '')->call('save');
        $this->assertSame(0, Result::count());
    }

    public function test_teacher_cannot_enter_marks_for_another_teachers_exam_or_after_release(): void
    {
        $teacher = $this->makeUser('teacher');
        $theirs = $this->exam($this->makeUser('teacher'));
        $mine = $this->exam($teacher);
        $a = $this->makeUser('student');
        $this->enroll($a, $mine->kelas);

        $this->actingAs($teacher);
        Livewire::test(Entry::class, ['id' => $theirs->id])->assertForbidden();

        $mine->update(['released' => true]);
        Livewire::test(Entry::class, ['id' => $mine->id])->set("marks.{$a->id}", '70')->call('save')
            ->assertSet('error', 'Keputusan telah dilepaskan. Hubungi admin untuk pindaan.');
        $this->assertSame(0, Result::count());

        $this->actingAs($this->makeUser('admin'));
        Livewire::test(Entry::class, ['id' => $mine->id])->set("marks.{$a->id}", '70')->call('save')->assertSet('error', null);
        $this->assertSame(1, Result::count());
    }

    public function test_only_admin_can_release_and_withdraw_results(): void
    {
        $exam = $this->exam();

        $this->actingAs($this->makeUser('teacher'));
        Livewire::test(Exams::class)->call('toggleRelease', $exam->id)->assertForbidden();

        $this->actingAs($this->makeUser('admin'));
        Livewire::test(Exams::class)->call('toggleRelease', $exam->id)->assertSet('message', 'Keputusan dilepaskan kepada pelajar.');
        $this->assertTrue($exam->fresh()->released);
        Livewire::test(Exams::class)->call('toggleRelease', $exam->id)->assertSet('message', 'Keputusan disembunyikan semula.');
        $this->assertFalse($exam->fresh()->released);
    }

    public function test_student_sees_only_released_results_and_failed_ones_show_retake(): void
    {
        $student = $this->makeUser('student');
        $other = $this->makeUser('student');
        $shown = $this->exam(null, ['subject' => 'Tajwid', 'released' => true]);
        $hidden = $this->exam(null, ['subject' => 'Rahsia', 'released' => false]);
        $failed = $this->exam(null, ['subject' => 'Qiraat Asas', 'released' => true]);
        Result::create(['student_id' => $student->id, 'exam_id' => $shown->id, 'markah' => 92, 'gred' => 'A', 'status' => 'lulus']);
        Result::create(['student_id' => $student->id, 'exam_id' => $hidden->id, 'markah' => 80, 'gred' => 'B+', 'status' => 'lulus']);
        Result::create(['student_id' => $student->id, 'exam_id' => $failed->id, 'markah' => 38, 'gred' => 'F', 'status' => 'gagal']);
        Result::create(['student_id' => $other->id, 'exam_id' => $shown->id, 'markah' => 10, 'gred' => 'F', 'status' => 'gagal']);

        $this->actingAs($student);
        Livewire::test(ResultIndex::class)
            ->assertSee('Tajwid')->assertSee('Qiraat Asas')->assertSee('Ulangan tersedia')
            ->assertDontSee('Rahsia')
            ->assertSee('65%'); // average of 92 and 38
    }

    public function test_staff_list_filters_and_teacher_scope(): void
    {
        $teacher = $this->makeUser('teacher');
        $mine = $this->exam($teacher, ['subject' => 'Kelas Saya Exam']);
        $theirs = $this->exam($this->makeUser('teacher'), ['subject' => 'Kelas Orang Exam']);
        $s = $this->makeUser('student', ['nama' => 'Murid Satu']);
        $t = $this->makeUser('student', ['nama' => 'Murid Dua']);
        Result::create(['student_id' => $s->id, 'exam_id' => $mine->id, 'markah' => 96, 'gred' => 'A+', 'status' => 'lulus']);
        Result::create(['student_id' => $t->id, 'exam_id' => $theirs->id, 'markah' => 30, 'gred' => 'F', 'status' => 'gagal']);

        $this->actingAs($teacher);
        Livewire::test(ResultIndex::class)->assertSee('Murid Satu')->assertDontSee('Murid Dua');

        $this->actingAs($this->makeUser('admin'));
        Livewire::test(ResultIndex::class)->assertSee('Murid Satu')->assertSee('Murid Dua')
            ->set('gred', 'F')->assertSee('Murid Dua')->assertDontSee('Murid Satu');
    }

    public function test_admin_edits_grade_ranges_with_validation_and_can_recalculate(): void
    {
        $exam = $this->exam();
        $s = $this->makeUser('student');
        Result::create(['student_id' => $s->id, 'exam_id' => $exam->id, 'markah' => 60, 'gred' => 'C', 'status' => 'lulus']);

        $this->actingAs($this->makeUser('admin'));
        $c = Livewire::test(Grades::class)->assertSet('ranges.0.gred', 'A+');

        $c->set('ranges', [['gred' => 'A', 'min' => '50', 'max' => '100'], ['gred' => 'F', 'min' => '0', 'max' => '40']])
            ->call('save')->assertSet('error', 'Julat mesti bersambung tanpa jurang atau pertindihan, dari 0 hingga 100.');

        $c->set('ranges', [['gred' => 'A', 'min' => '50', 'max' => '100'], ['gred' => 'F', 'min' => '0', 'max' => '49']])
            ->call('save')->assertSet('saved', 'Julat gred disimpan.');
        $this->assertSame('A', GradeService::gradeFor(60));

        $c->call('recalculate');
        $this->assertSame('A', Result::first()->gred);

        $c->call('resetDefault');
        $this->assertSame('C', GradeService::gradeFor(60));
    }

    public function test_results_pages_access(): void
    {
        $this->actingAs($this->makeUser('student'))->get('/peperiksaan')->assertForbidden();
        $this->actingAs($this->makeUser('student'))->get('/keputusan/gred')->assertForbidden();
        $this->actingAs($this->makeUser('student'))->get('/keputusan')->assertOk();
        $this->actingAs($this->makeUser('teacher'))->get('/peperiksaan')->assertOk();
        $this->actingAs($this->makeUser('pic'))->get('/peperiksaan')->assertOk();
    }
}