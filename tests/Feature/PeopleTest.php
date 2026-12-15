<?php

namespace Tests\Feature;

use App\Livewire\Classes\Form as ClassForm;
use App\Livewire\Classes\Index as ClassIndex;
use App\Livewire\Students\Form as StudentForm;
use App\Livewire\Students\Index as StudentIndex;
use App\Livewire\Teachers\Form as TeacherForm;
use App\Livewire\Teachers\Index as TeacherIndex;
use App\Models\Kelas;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\AppTestCase;

class PeopleTest extends AppTestCase
{
    // ---------- students ----------

    public function test_student_list_defaults_to_active_and_searches_by_name_and_phone(): void
    {
        $this->makeUser('student', ['nama' => 'Ahmad Zulkifli', 'telefon' => '0123456789']);
        $this->makeUser('student', ['nama' => 'Siti Aminah', 'telefon' => '0187654321']);
        $this->makeUser('student', ['nama' => 'Cuti Orang', 'status' => 'cuti']);
        $this->actingAs($this->makeUser('admin'));

        Livewire::test(StudentIndex::class)
            ->assertSee('Ahmad Zulkifli')->assertSee('Siti Aminah')->assertDontSee('Cuti Orang')
            ->set('search', 'Siti')->assertSee('Siti Aminah')->assertDontSee('Ahmad Zulkifli')
            ->set('search', '012-345 6789')->assertSee('Ahmad Zulkifli')->assertDontSee('Siti Aminah')
            ->set('search', '')->set('status', 'cuti')->assertSee('Cuti Orang');
    }

    public function test_teacher_sees_only_students_in_own_classes(): void
    {
        $t1 = $this->makeUser('teacher');
        $t2 = $this->makeUser('teacher');
        $mine = $this->makeUser('student', ['nama' => 'Murid Saya']);
        $theirs = $this->makeUser('student', ['nama' => 'Murid Orang']);
        $this->enroll($mine, $this->makeClass($t1));
        $this->enroll($theirs, $this->makeClass($t2, ['nama_kelas' => 'Kelas B']));

        $this->actingAs($t1);
        Livewire::test(StudentIndex::class)->assertSee('Murid Saya')->assertDontSee('Murid Orang');
        Livewire::test(StudentForm::class, ['id' => $theirs->id])->assertForbidden();
        Livewire::test(StudentForm::class, ['id' => $mine->id])->assertOk()->call('save')->assertForbidden();
    }

    public function test_only_admin_can_open_the_add_student_page(): void
    {
        $this->actingAs($this->makeUser('pic'))->get('/pelajar/baru')->assertForbidden();
        $this->actingAs($this->makeUser('student'))->get('/pelajar')->assertForbidden();
        $this->actingAs($this->makeUser('admin'))->get('/pelajar/baru')->assertOk();
        $this->actingAs($this->makeUser('pic'))->get('/pelajar')->assertOk();
    }

    public function test_admin_adds_a_student_who_can_then_log_in_by_phone(): void
    {
        $this->actingAs($this->makeUser('admin'));
        $kelas = $this->makeClass();

        Livewire::test(StudentForm::class)
            ->set('nama', 'Fatimah binti Rashid')->set('umur', '30')->set('telefon', '013-2345670')
            ->set('kelas_id', (string) $kelas->id)->set('password', 'secret1')
            ->call('save')->assertRedirect(route('students'));

        $u = User::where('telefon_hash', User::phoneHash('0132345670'))->first();
        $this->assertNotNull($u);
        $this->assertSame('student', $u->role);
        $this->assertSame('aktif', $u->status);
        $this->assertTrue(Hash::check('secret1', $u->password));
        $this->assertSame($kelas->id, (int) Student::where('user_id', $u->id)->value('kelas_id'));
    }

    public function test_adding_a_student_needs_unique_phone_and_a_password(): void
    {
        $this->makeUser('student', ['telefon' => '0132345670']);
        $this->actingAs($this->makeUser('admin'));

        Livewire::test(StudentForm::class)
            ->set('nama', 'Dua Orang')->set('umur', '20')->set('telefon', '+60132345670')->set('password', 'secret1')
            ->call('save')->assertHasErrors(['telefon']);

        Livewire::test(StudentForm::class)
            ->set('nama', 'Dua Orang')->set('umur', '20')->set('telefon', '0187654321')
            ->call('save')->assertHasErrors(['password']);
    }

    public function test_full_class_blocks_adding_a_student(): void
    {
        $kelas = $this->makeClass(null, ['kapasiti' => 1]);
        $this->enroll($this->makeUser('student'), $kelas);
        $this->actingAs($this->makeUser('admin'));

        Livewire::test(StudentForm::class)
            ->set('nama', 'Murid Baru')->set('umur', '20')->set('telefon', '0187654321')->set('password', 'secret1')
            ->set('kelas_id', (string) $kelas->id)
            ->call('save')->assertHasErrors(['kelas_id']);

        $this->assertDatabaseMissing('users', ['nama' => 'Murid Baru']);
    }

    public function test_admin_edits_status_and_deletes_a_student(): void
    {
        $u = $this->makeUser('student', ['nama' => 'Murid Lama']);
        $this->actingAs($this->makeUser('admin'));

        Livewire::test(StudentForm::class, ['id' => $u->id])
            ->assertSet('nama', 'Murid Lama')
            ->set('status', 'cuti')->call('save')->assertRedirect(route('students'));
        $this->assertSame('cuti', $u->fresh()->status);
        $this->assertTrue(Hash::check('password', $u->fresh()->password));

        Livewire::test(StudentForm::class, ['id' => $u->id])->call('delete')->assertRedirect(route('students'));
        $this->assertDatabaseMissing('users', ['id' => $u->id]);
        $this->assertDatabaseMissing('students', ['user_id' => $u->id]);
    }

    // ---------- teachers ----------

    public function test_admin_adds_a_teacher_with_specialties(): void
    {
        $this->actingAs($this->makeUser('admin'));

        Livewire::test(TeacherForm::class)
            ->set('nama', 'Ustaz Ahmad Fauzi')->set('telefon', '0125550101')
            ->set('kepakaran', ['Al-Quran', 'Tajwid'])->set('password', 'secret1')
            ->call('save')->assertRedirect(route('teachers'));

        $u = User::where('role', 'teacher')->first();
        $this->assertSame('aktif', $u->status);
        $this->assertSame(['Al-Quran', 'Tajwid'], Teacher::where('user_id', $u->id)->first()->kepakaran);

        Livewire::test(TeacherForm::class)
            ->set('nama', 'Tanpa Kepakaran')->set('telefon', '0187654321')->set('password', 'secret1')
            ->call('save')->assertHasErrors(['kepakaran']);
    }

    public function test_teacher_pages_are_for_admin_and_pic_only(): void
    {
        $t = $this->makeUser('teacher', ['nama' => 'Ustaz Lihat']);

        $this->actingAs($this->makeUser('teacher'))->get('/guru')->assertForbidden();
        $this->actingAs($this->makeUser('pic'))->get('/guru/baru')->assertForbidden();

        $this->actingAs($this->makeUser('pic'));
        Livewire::test(TeacherIndex::class)->assertSee('Ustaz Lihat');
        Livewire::test(TeacherForm::class, ['id' => $t->id])->call('save')->assertForbidden();
    }

    // ---------- classes ----------

    public function test_admin_adds_a_class_with_teacher_and_days(): void
    {
        $guru = $this->makeUser('teacher', ['nama' => 'Ustaz Ahmad Fauzi']);
        $this->actingAs($this->makeUser('admin'));

        Livewire::test(ClassForm::class)
            ->set('nama_kelas', 'TALAQQI Syafie')->set('guru_id', (string) $guru->id)
            ->set('sessions', ['Isnin', 'Rabu'])->set('yuran', '50')->set('kapasiti', '18')
            ->call('save')->assertRedirect(route('classes'));

        $k = Kelas::first();
        $this->assertSame($guru->id, $k->guru_id);
        $this->assertSame(['Isnin', 'Rabu'], $k->sessions);

        Livewire::test(ClassIndex::class)->assertSee('TALAQQI Syafie')->assertSee('Ustaz Ahmad Fauzi')->assertSee('0/18');
    }

    public function test_capacity_cannot_drop_below_current_students_and_class_with_students_cannot_be_deleted(): void
    {
        $kelas = $this->makeClass(null, ['kapasiti' => 5]);
        $this->enroll($this->makeUser('student'), $kelas);
        $this->enroll($this->makeUser('student'), $kelas);
        $this->actingAs($this->makeUser('admin'));

        Livewire::test(ClassForm::class, ['id' => $kelas->id])->set('kapasiti', '1')->call('save')->assertHasErrors(['kapasiti']);
        Livewire::test(ClassForm::class, ['id' => $kelas->id])->call('delete')->assertSet('error', 'Kelas ini masih mempunyai pelajar. Pindahkan pelajar dahulu.');
        $this->assertDatabaseHas('classes', ['id' => $kelas->id]);

        $empty = $this->makeClass(null, ['nama_kelas' => 'Kosong']);
        Livewire::test(ClassForm::class, ['id' => $empty->id])->call('delete')->assertRedirect(route('classes'));
        $this->assertDatabaseMissing('classes', ['id' => $empty->id]);
    }

    public function test_teacher_sees_only_own_classes(): void
    {
        $t1 = $this->makeUser('teacher');
        $t2 = $this->makeUser('teacher');
        $mine = $this->makeClass($t1, ['nama_kelas' => 'Kelas Saya']);
        $theirs = $this->makeClass($t2, ['nama_kelas' => 'Kelas Orang']);

        $this->actingAs($t1);
        Livewire::test(ClassIndex::class)->assertSee('Kelas Saya')->assertDontSee('Kelas Orang');
        Livewire::test(ClassForm::class, ['id' => $theirs->id])->assertForbidden();
        Livewire::test(ClassForm::class, ['id' => $mine->id])->call('save')->assertForbidden();
    }
}