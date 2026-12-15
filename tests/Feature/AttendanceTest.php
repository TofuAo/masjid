<?php

namespace Tests\Feature;

use App\Livewire\Attendance\Index as AttendancePage;
use App\Models\Attendance;
use Livewire\Livewire;
use Tests\AppTestCase;

class AttendanceTest extends AppTestCase
{
    private function setup_class(): array
    {
        $teacher = $this->makeUser('teacher');
        $kelas = $this->makeClass($teacher);
        $a = $this->makeUser('student', ['nama' => 'Ahmad']);
        $b = $this->makeUser('student', ['nama' => 'Bilal']);
        $this->enroll($a, $kelas);
        $this->enroll($b, $kelas);

        return [$teacher, $kelas, $a, $b];
    }

    public function test_teacher_ticks_attendance_and_saving_again_updates_instead_of_duplicating(): void
    {
        [$teacher, $kelas, $a, $b] = $this->setup_class();
        $this->actingAs($teacher);

        $c = Livewire::test(AttendancePage::class)
            ->set('kelasId', (string) $kelas->id)
            ->assertSet("rows.{$a->id}.status", 'Hadir')
            ->assertSet("rows.{$b->id}.status", 'Hadir')
            ->set("rows.{$b->id}.status", 'Sakit')->set("rows.{$b->id}.catatan", 'Demam')
            ->call('save')
            ->assertSet('saved', 'Kehadiran disimpan untuk 2 pelajar.');

        $this->assertSame(2, Attendance::count());
        $this->assertSame('Sakit', Attendance::where('student_id', $b->id)->value('status'));

        $c->set("rows.{$b->id}.status", 'Hadir')->call('save');
        $this->assertSame(2, Attendance::count());
        $this->assertSame('Hadir', Attendance::where('student_id', $b->id)->value('status'));
    }

    public function test_reopening_a_date_shows_the_saved_values(): void
    {
        [$teacher, $kelas, $a, $b] = $this->setup_class();
        Attendance::create(['student_id' => $a->id, 'kelas_id' => $kelas->id, 'tarikh' => now()->toDateString(), 'status' => 'Lewat']);

        $this->actingAs($teacher);
        Livewire::test(AttendancePage::class)->set('kelasId', (string) $kelas->id)->assertSet("rows.{$a->id}.status", 'Lewat');
    }

    public function test_teacher_cannot_use_another_teachers_class(): void
    {
        [$teacher, $kelas] = $this->setup_class();
        $other = $this->makeClass($this->makeUser('teacher'), ['nama_kelas' => 'Kelas Orang']);

        $this->actingAs($teacher);
        Livewire::test(AttendancePage::class)
            ->set('kelasId', (string) $other->id)
            ->assertSet('rows', [])
            ->call('save')
            ->assertSet('error', 'Sila pilih kelas anda.');

        $this->assertSame(0, Attendance::count());
    }

    public function test_teacher_edit_window_is_seven_days_and_no_future_dates(): void
    {
        [$teacher, $kelas] = $this->setup_class();
        $this->actingAs($teacher);

        $c = Livewire::test(AttendancePage::class)->set('kelasId', (string) $kelas->id);

        $c->set('tarikh', now()->subDays(8)->toDateString())->call('save')
            ->assertSet('error', 'Guru hanya boleh mengemas kini kehadiran sehingga 7 hari lepas.');
        $this->assertSame(0, Attendance::count());

        $c->set('tarikh', now()->addDay()->toDateString())->call('save')
            ->assertSet('error', 'Tarikh tidak boleh pada masa hadapan.');

        $c->set('tarikh', now()->subDays(7)->toDateString())->call('save')->assertSet('error', null);
        $this->assertSame(2, Attendance::count());
    }

    public function test_admin_can_edit_old_dates_but_pic_cannot_save(): void
    {
        [$teacher, $kelas] = $this->setup_class();

        $this->actingAs($this->makeUser('admin'));
        Livewire::test(AttendancePage::class)->set('kelasId', (string) $kelas->id)
            ->set('tarikh', now()->subDays(40)->toDateString())->call('save')->assertSet('error', null);
        $this->assertSame(2, Attendance::count());

        $this->actingAs($this->makeUser('pic'));
        Livewire::test(AttendancePage::class)->set('kelasId', (string) $kelas->id)->call('save')->assertForbidden();
    }

    public function test_student_sees_own_records_and_rate(): void
    {
        [$teacher, $kelas, $a, $b] = $this->setup_class();
        $month = now()->format('Y-m');
        foreach (['01' => 'Hadir', '02' => 'Hadir', '03' => 'Lewat', '04' => 'Tidak Hadir'] as $day => $status) {
            Attendance::create(['student_id' => $a->id, 'kelas_id' => $kelas->id, 'tarikh' => "{$month}-{$day}", 'status' => $status]);
        }
        Attendance::create(['student_id' => $b->id, 'kelas_id' => $kelas->id, 'tarikh' => "{$month}-01", 'status' => 'Sakit']);

        $this->actingAs($a);
        Livewire::test(AttendancePage::class)
            ->assertSee('Kehadiran Saya')
            ->assertSee('75%')
            ->assertViewHas('records', fn ($r) => $r->count() === 4);
    }

    public function test_attendance_page_needs_an_approved_account(): void
    {
        $this->actingAs($this->makeUser('student', ['status' => 'menunggu']))->get('/kehadiran')->assertRedirect(route('dashboard'));
        $this->actingAs($this->makeUser('student'))->get('/kehadiran')->assertOk();
    }
}