<?php

namespace Tests\Feature;

use App\Livewire\Reports\Index as ReportIndex;
use App\Livewire\Resit\Index as ResitIndex;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\Result;
use App\Models\ResitApplication;
use App\Models\UserNotification;
use Livewire\Livewire;
use Tests\AppTestCase;

class ReportsResitTest extends AppTestCase
{
    private function classWithData(string $name = 'Kelas A', $teacher = null): array
    {
        $kelas = $this->makeClass($teacher, ['nama_kelas' => $name]);
        $s1 = $this->makeUser('student');
        $s2 = $this->makeUser('student');
        $this->enroll($s1, $kelas);
        $this->enroll($s2, $kelas);

        $today = now()->toDateString();
        Attendance::create(['student_id' => $s1->id, 'kelas_id' => $kelas->id, 'tarikh' => $today, 'status' => 'Hadir']);
        Attendance::create(['student_id' => $s2->id, 'kelas_id' => $kelas->id, 'tarikh' => $today, 'status' => 'Tidak Hadir']);
        Fee::create(['student_id' => $s1->id, 'jumlah' => 100, 'tarikh' => $today, 'bulan' => 'Disember', 'tahun' => 2026, 'status' => 'terbayar']);
        Fee::create(['student_id' => $s2->id, 'jumlah' => 100, 'tarikh' => $today, 'bulan' => 'Januari', 'tahun' => 2020, 'status' => 'Belum Bayar']);

        return [$kelas, $s1, $s2];
    }

    // ---------- reports ----------

    public function test_report_summarises_attendance_and_fees_per_class(): void
    {
        $this->classWithData('Kelas A');
        $this->actingAs($this->makeUser('admin'));

        Livewire::test(ReportIndex::class)
            ->assertSee('Kelas A')->assertSee('50%')->assertSee('RM100 / RM200')->assertSee('50% tunggak')
            ->assertSee('Jumlah kutipan');
    }

    public function test_teacher_sees_only_own_classes_and_no_payment_figures(): void
    {
        $teacher = $this->makeUser('teacher');
        $this->classWithData('Kelas Saya', $teacher);
        $this->classWithData('Kelas Orang', $this->makeUser('teacher'));

        $this->actingAs($teacher);
        Livewire::test(ReportIndex::class)->assertSee('Kelas Saya')->assertDontSee('Kelas Orang')->assertDontSee('Jumlah kutipan')->assertSee('Kadar kehadiran');
    }

    public function test_csv_download_has_excel_marker_and_blocks_formula_injection(): void
    {
        $this->classWithData('=HYPERLINK(1)');
        $q = '?from='.now()->startOfMonth()->toDateString().'&to='.now()->endOfMonth()->toDateString();

        $res = $this->actingAs($this->makeUser('admin'))->get('/laporan/csv'.$q)->assertOk();
        $body = $res->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $body);
        $this->assertStringContainsString('Kadar (%)', $body);
        $this->assertStringContainsString("'=HYPERLINK(1)", $body);

        $this->actingAs($this->makeUser('student'))->get('/laporan/csv'.$q)->assertForbidden();
        $this->actingAs($this->makeUser('admin'))->get('/laporan/csv')->assertStatus(302); // missing dates
    }

    // ---------- retakes ----------

    private function failedResult(bool $released = true, ?\Illuminate\Support\Carbon $releasedAt = null): array
    {
        $student = $this->makeUser('student');
        $exam = Exam::create(['kelas_id' => $this->makeClass()->id, 'subject' => 'Qiraat', 'tarikh_exam' => '2026-09-15', 'released' => $released, 'released_at' => $releasedAt ?? ($released ? now() : null)]);
        $result = Result::create(['student_id' => $student->id, 'exam_id' => $exam->id, 'markah' => 38, 'gred' => 'F', 'status' => 'gagal']);

        return [$student, $result];
    }

    public function test_student_applies_for_a_retake_once_and_admins_are_told(): void
    {
        $admin = $this->makeUser('admin');
        [$student, $result] = $this->failedResult();

        $this->actingAs($student);
        $c = Livewire::test(ResitIndex::class)->call('apply', $result->id)->assertSet('message', 'Permohonan ulangan dihantar.');
        $this->assertSame(1, ResitApplication::count());
        $this->assertSame(1, UserNotification::where('user_id', $admin->id)->count());

        $c->call('apply', $result->id)->assertSet('error', 'Permohonan ulangan sudah dibuat.');
        $this->assertSame(1, ResitApplication::count());
    }

    public function test_retake_is_refused_for_passes_unreleased_late_or_foreign_results(): void
    {
        [$student, $result] = $this->failedResult();
        $this->actingAs($student);

        $result->update(['status' => 'lulus']);
        Livewire::test(ResitIndex::class)->call('apply', $result->id)->assertSet('error', 'Keputusan ini tidak layak untuk ulangan.');
        $result->update(['status' => 'gagal']);

        $result->exam->update(['released' => false]);
        Livewire::test(ResitIndex::class)->call('apply', $result->id)->assertSet('error', 'Keputusan ini tidak layak untuk ulangan.');

        $result->exam->update(['released' => true, 'released_at' => now()->subDays(40)]);
        Livewire::test(ResitIndex::class)->call('apply', $result->id)->assertSet('error', 'Tarikh akhir permohonan ulangan telah tamat.');

        $this->actingAs($this->makeUser('student'));
        Livewire::test(ResitIndex::class)->call('apply', $result->id)->assertSet('error', 'Keputusan ini tidak layak untuk ulangan.');
        $this->assertSame(0, ResitApplication::count());
    }

    public function test_only_admin_decides_and_the_student_is_notified(): void
    {
        [$student, $result] = $this->failedResult();
        $app = ResitApplication::create(['result_id' => $result->id, 'student_id' => $student->id, 'deadline' => now()->addDays(5)->toDateString()]);

        $this->actingAs($this->makeUser('pic'));
        Livewire::test(ResitIndex::class)->call('decide', $app->id, 'diluluskan')->assertForbidden();

        $this->actingAs($this->makeUser('admin'));
        Livewire::test(ResitIndex::class)->call('decide', $app->id, 'diluluskan')->assertSet('message', 'Permohonan diluluskan.');

        $this->assertSame('diluluskan', $app->fresh()->status);
        $this->assertSame('Permohonan ulangan diluluskan', UserNotification::where('user_id', $student->id)->value('title'));
    }
}