<?php

namespace Tests\Feature;

use App\Livewire\Admin\PendingRegistrations;
use App\Livewire\Admin\Users;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\TeacherRegister;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\AppTestCase;

class RegistrationTest extends AppTestCase
{
    public function test_student_registers_with_phone_only_identity_and_waits_for_approval(): void
    {
        Livewire::test(Register::class)
            ->set('nama', 'Ahmad Zulkifli')->set('telefon', '012-345 6789')->set('umur', '30')
            ->set('password', 'secret1')->set('password_confirmation', 'secret1')
            ->call('register')
            ->assertRedirect(route('dashboard'));

        $u = User::where('telefon_hash', User::phoneHash('0123456789'))->first();
        $this->assertNotNull($u);
        $this->assertSame('student', $u->role);
        $this->assertSame('menunggu', $u->status);
        $this->assertNull($u->ic);
        $this->assertDatabaseHas('students', ['user_id' => $u->id]);
        $this->assertAuthenticatedAs($u);
    }

    public function test_registration_rejects_duplicate_phone_and_short_password(): void
    {
        $this->makeUser('student', ['telefon' => '0123456789']);

        Livewire::test(Register::class)
            ->set('nama', 'Siti Aminah')->set('telefon', '+60123456789')
            ->set('password', 'secret1')->set('password_confirmation', 'secret1')
            ->call('register')->assertHasErrors(['telefon']);

        Livewire::test(Register::class)
            ->set('nama', 'Siti Aminah')->set('telefon', '0187654321')
            ->set('password', '1234')->set('password_confirmation', '1234')
            ->call('register')->assertHasErrors(['password']);
    }

    public function test_teacher_registers_with_specialties(): void
    {
        Livewire::test(TeacherRegister::class)
            ->set('nama', 'Ustaz Salman bin Idris')->set('telefon', '0125550101')
            ->set('kepakaran', ['Al-Quran', 'Tajwid', 'Fiqh'])
            ->set('password', 'secret1')->set('password_confirmation', 'secret1')
            ->call('register')
            ->assertRedirect(route('dashboard'));

        $u = User::where('role', 'teacher')->first();
        $this->assertSame('menunggu', $u->status);
        $this->assertSame(['Al-Quran', 'Tajwid', 'Fiqh'], Teacher::where('user_id', $u->id)->first()->kepakaran);
    }

    public function test_teacher_registration_needs_a_specialty(): void
    {
        Livewire::test(TeacherRegister::class)
            ->set('nama', 'Ustaz Salman')->set('telefon', '0125550101')
            ->set('password', 'secret1')->set('password_confirmation', 'secret1')
            ->call('register')->assertHasErrors(['kepakaran']);
    }

    public function test_admin_approves_student_with_class_and_teacher_without(): void
    {
        $admin = $this->makeUser('admin');
        $kelas = $this->makeClass(null, ['kapasiti' => 5]);
        $s = $this->makeUser('student', ['status' => 'menunggu']);
        $t = $this->makeUser('teacher', ['status' => 'menunggu']);

        $this->actingAs($admin);
        Livewire::test(PendingRegistrations::class)
            ->set("kelas.{$s->id}", $kelas->id)
            ->call('approve', $s->id)
            ->call('approve', $t->id);

        $this->assertSame('aktif', $s->fresh()->status);
        $this->assertSame('aktif', $t->fresh()->status);
        $this->assertSame($kelas->id, (int) Student::where('user_id', $s->id)->value('kelas_id'));
    }

    public function test_full_class_blocks_approval(): void
    {
        $admin = $this->makeUser('admin');
        $kelas = $this->makeClass(null, ['kapasiti' => 1]);
        $this->enroll($this->makeUser('student'), $kelas);
        $s = $this->makeUser('student', ['status' => 'menunggu']);

        $this->actingAs($admin);
        Livewire::test(PendingRegistrations::class)
            ->set("kelas.{$s->id}", $kelas->id)
            ->call('approve', $s->id)
            ->assertSet('error', "Kelas {$kelas->nama_kelas} sudah penuh.");

        $this->assertSame('menunggu', $s->fresh()->status);
    }

    public function test_admin_rejects_registration(): void
    {
        $admin = $this->makeUser('admin');
        $s = $this->makeUser('student', ['status' => 'menunggu']);

        $this->actingAs($admin);
        Livewire::test(PendingRegistrations::class)->call('reject', $s->id);

        $this->assertSame('ditolak', $s->fresh()->status);
    }

    public function test_admin_pages_need_admin_role(): void
    {
        $this->get('/pendaftaran')->assertRedirect('/log-masuk');

        $student = $this->makeUser('student');
        $this->actingAs($student)->get('/pendaftaran')->assertForbidden();
        $this->actingAs($student)->get('/semua-pengguna')->assertForbidden();

        $admin = $this->makeUser('admin');
        $this->actingAs($admin)->get('/pendaftaran')->assertOk();
        $this->actingAs($admin)->get('/semua-pengguna')->assertOk();
    }

    public function test_admin_sets_temporary_password(): void
    {
        $admin = $this->makeUser('admin');
        $target = $this->makeUser('student', ['email' => null, 'nama' => 'Tanpa Emel', 'password' => 'oldpass1']);

        $this->actingAs($admin);
        $c = Livewire::test(Users::class)->assertSee('tiada e-mel')->call('resetPassword', $target->id);
        $temp = $c->get('tempPassword');

        $target->refresh();
        $this->assertTrue(Hash::check($temp, $target->password));
        $this->assertTrue($target->must_change_password);
    }
}