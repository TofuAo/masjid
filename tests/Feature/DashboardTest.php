<?php

namespace Tests\Feature;

use App\Livewire\Dashboard;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\Result;
use App\Services\FeeStatus;
use App\Services\GradeService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\AppTestCase;

class DashboardTest extends AppTestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function fakeQuran(): void
    {
        Http::fake(['api.alquran.cloud/*' => Http::response(['data' => [
            ['text' => 'ARABIC-TEXT', 'edition' => ['identifier' => 'quran-uthmani'], 'surah' => ['number' => 1, 'name' => 'S', 'englishName' => 'Al-Faatiha'], 'numberInSurah' => 2],
            ['text' => 'Terjemahan Melayu', 'edition' => ['identifier' => 'ms.basmeih']],
            ['text' => 'English translation', 'edition' => ['identifier' => 'en.sahih']],
        ]])]);
    }

    public function test_pending_user_sees_waiting_screen_without_quran_card(): void
    {
        $this->actingAs($this->makeUser('teacher', ['status' => 'menunggu']));

        Livewire::test(Dashboard::class)->assertSee('menunggu kelulusan admin')->assertDontSee('Tindakan Pantas');
    }

    public function test_daily_quran_card_shows_verse_or_offline_message(): void
    {
        $this->actingAs($this->makeUser('student'));

        Livewire::test(Dashboard::class)->assertSee('Ayat tidak dapat dimuatkan');

        $this->fakeQuran();
        Livewire::test(Dashboard::class)->assertSee('ARABIC-TEXT')->assertSee('Terjemahan Melayu')->assertSee('Al-Faatiha (1:2)');
    }

    public function test_admin_dashboard_statistics_and_pending_notice(): void
    {
        $this->makeUser('student');
        $this->makeUser('student', ['status' => 'menunggu']);
        $this->makeUser('teacher');
        $this->makeClass();
        $this->actingAs($this->makeUser('admin'));

        Livewire::test(Dashboard::class)
            ->assertSee('Jumlah Pelajar')->assertSee('Jumlah Guru')->assertSee('Jumlah Kelas')
            ->assertSee('1 pendaftaran baru menunggu kelulusan.');
    }

    public function test_teacher_dashboard_flags_class_needing_attendance_today(): void
    {
        $days = ['Isnin', 'Selasa', 'Rabu', 'Khamis', 'Jumaat', 'Sabtu', 'Ahad'];
        $teacher = $this->makeUser('teacher');
        $this->makeClass($teacher, ['nama_kelas' => 'ASAS Iqra A', 'sessions' => [$days[now()->dayOfWeekIso - 1]]]);

        $this->actingAs($teacher);
        Livewire::test(Dashboard::class)
            ->assertSee('Kelas Saya')->assertSee('Tugas Tertunggak')
            ->assertSee('0/1');
    }

    public function test_student_dashboard_shows_attendance_fee_and_only_released_results(): void
    {
        $guru = $this->makeUser('teacher');
        $kelas = $this->makeClass($guru, ['nama_kelas' => 'TALAQQI Syafie']);
        $student = $this->makeUser('student');
        $this->enroll($student, $kelas);

        $month = now()->format('Y-m');
        foreach (['01' => 'Hadir', '02' => 'Hadir', '03' => 'Hadir', '04' => 'Tidak Hadir'] as $day => $status) {
            Attendance::create(['student_id' => $student->id, 'kelas_id' => $kelas->id, 'tarikh' => "{$month}-{$day}", 'status' => $status]);
        }
        Fee::create(['student_id' => $student->id, 'jumlah' => 150, 'tarikh' => now()->toDateString(), 'bulan' => 'Disember', 'tahun' => 2026]);

        $released = Exam::create(['kelas_id' => $kelas->id, 'subject' => 'Tajwid', 'tarikh_exam' => '2026-09-12', 'released' => true]);
        $hidden = Exam::create(['kelas_id' => $kelas->id, 'subject' => 'Qiraat', 'tarikh_exam' => '2026-09-15', 'released' => false]);
        Result::create(['student_id' => $student->id, 'exam_id' => $released->id, 'markah' => 96, 'gred' => 'A+', 'status' => 'lulus']);
        Result::create(['student_id' => $student->id, 'exam_id' => $hidden->id, 'markah' => 30, 'gred' => 'F', 'status' => 'gagal']);

        $this->actingAs($student);
        Livewire::test(Dashboard::class)
            ->assertSee('75%')
            ->assertSee('RM150.00')
            ->assertSee('Kehadiran Bulan Ini')
            ->assertSee('TALAQQI Syafie')
            ->assertSee('A+');
    }

    public function test_sidebar_matches_role_and_marks_unbuilt_pages(): void
    {
        $this->actingAs($this->makeUser('admin'))->get('/utama')
            ->assertOk()->assertSee('Pentadbiran')->assertSee('Kelulusan Pendaftaran')->assertSee('Akan datang');

        $this->actingAs($this->makeUser('student'))->get('/utama')
            ->assertOk()->assertSee('Akaun Saya')->assertDontSee('Pentadbiran')->assertDontSee('Kelulusan Pendaftaran');
    }

    public function test_language_switch_to_english(): void
    {
        $this->get('/log-masuk')->assertSee('Log Masuk');
        $this->withSession(['locale' => 'en'])->get('/log-masuk')->assertSee('Log In')->assertSee('Forgot password');
        $this->get('/bahasa/en')->assertRedirect(route('login'));
        $this->get('/bahasa/xx')->assertNotFound();

        $this->withSession(['locale' => 'en'])->actingAs($this->makeUser('admin'))->get('/utama')
            ->assertSee('Administration')->assertSee('Quick Actions');
    }

    public function test_fee_is_overdue_only_after_the_15th(): void
    {
        $fee = new Fee(['status' => 'Belum Bayar', 'bulan' => 'Disember', 'tahun' => 2026, 'tarikh' => '2026-12-01']);

        Carbon::setTestNow('2026-12-15 12:00:00');
        $this->assertSame('Menunggu bayaran', FeeStatus::label($fee)[0]);

        Carbon::setTestNow('2026-12-16 08:00:00');
        $this->assertSame('Tunggak', FeeStatus::label($fee)[0]);

        $fee->status = 'terbayar';
        $this->assertSame('Terbayar', FeeStatus::label($fee)[0]);
    }

    public function test_grade_scale_is_the_original_default(): void
    {
        $this->assertSame('A+', GradeService::gradeFor(95));
        $this->assertSame('A', GradeService::gradeFor(92));
        $this->assertSame('B+', GradeService::gradeFor(80));
        $this->assertSame('C-', GradeService::gradeFor(55));
        $this->assertSame('F', GradeService::gradeFor(49));
        $this->assertSame('lulus', GradeService::statusFor('C-'));
        $this->assertSame('gagal', GradeService::statusFor('D'));
    }
}