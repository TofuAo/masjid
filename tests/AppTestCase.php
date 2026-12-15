<?php

namespace Tests;

use App\Models\Kelas;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

abstract class AppTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests(); // no real internet calls in tests
    }

    protected function makeUser(string $role = 'student', array $attrs = []): User
    {
        $user = User::factory()->create(['role' => $role] + $attrs);

        if ($role === 'student') {
            Student::create(['user_id' => $user->id, 'tarikh_daftar' => now()->toDateString()]);
        }
        if ($role === 'teacher') {
            Teacher::create(['user_id' => $user->id, 'kepakaran' => []]);
        }

        return $user;
    }

    protected function makeClass(?User $guru = null, array $attrs = []): Kelas
    {
        return Kelas::create($attrs + [
            'nama_kelas' => 'Al-Quran Asas',
            'yuran' => 150,
            'guru_id' => $guru?->id,
            'kapasiti' => 20,
            'status' => 'aktif',
        ]);
    }

    protected function enroll(User $student, Kelas $kelas): void
    {
        Student::where('user_id', $student->id)->update(['kelas_id' => $kelas->id]);
    }
}