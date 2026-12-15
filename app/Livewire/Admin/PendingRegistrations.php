<?php

namespace App\Livewire\Admin;

use App\Models\Kelas;
use App\Models\Student;
use App\Models\User;
use App\Services\Notifier;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PendingRegistrations extends Component
{
    /** @var array<int, int|string|null> user id => chosen class id (students only) */
    public array $kelas = [];
    public ?string $error = null;

    private function pending()
    {
        return User::whereIn('role', ['student', 'teacher'])->where('status', 'menunggu');
    }

    public function approve(int $id): void
    {
        $this->error = null;
        $user = $this->pending()->findOrFail($id);

        $kelasId = $user->role === 'student' ? ($this->kelas[$id] ?? null) : null;
        if ($kelasId) {
            $k = Kelas::findOrFail($kelasId);
            if (Student::where('kelas_id', $k->id)->count() >= $k->kapasiti) {
                $this->error = __('Kelas :nama sudah penuh.', ['nama' => $k->nama_kelas]);
                return;
            }
            Student::updateOrCreate(['user_id' => $user->id], ['kelas_id' => $k->id]);
        }

        $user->update(['status' => 'aktif']);
        Notifier::send($user, __('Akaun anda telah diluluskan'), null, route('dashboard'));
    }

    public function reject(int $id): void
    {
        $this->error = null;
        $user = $this->pending()->findOrFail($id);
        $user->update(['status' => 'ditolak']);
        Notifier::send($user, __('Permohonan anda ditolak'));
    }

    public function render()
    {
        return view('livewire.admin.pending-registrations', [
            'rows' => $this->pending()->orderBy('created_at')->get(),
            'classes' => Kelas::where('status', '!=', 'tidak_aktif')->orderBy('nama_kelas')->get(),
        ]);
    }
}