<?php

namespace App\Livewire\Attendance;

use App\Models\Attendance;
use App\Models\Kelas;
use App\Models\Student;
use App\Support\Menu;
use App\Support\Options;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public const EDIT_WINDOW_DAYS = 7;

    // staff
    public string $kelasId = '';
    public string $tarikh = '';
    /** @var array<int, array{status: string, catatan: string}> student user id => entry */
    public array $rows = [];
    public ?string $error = null;
    public ?string $saved = null;

    // student
    public string $bulan = '';

    public function mount(): void
    {
        $this->tarikh = now()->toDateString();
        $this->bulan = now()->format('Y-m');
    }

    private function role(): string
    {
        return Menu::roleOf(Auth::user());
    }

    private function myClasses()
    {
        $user = Auth::user();

        return $this->role() === 'teacher'
            ? Kelas::where('guru_id', $user->id)->orderBy('nama_kelas')->get()
            : Kelas::where('status', '!=', 'tidak_aktif')->orderBy('nama_kelas')->get();
    }

    public function updatedKelasId(): void
    {
        $this->loadRows();
    }

    public function updatedTarikh(): void
    {
        $this->loadRows();
    }

    private function loadRows(): void
    {
        $this->rows = [];
        $this->error = null;
        $this->saved = null;

        if ($this->kelasId === '' || ! $this->myClasses()->contains('id', (int) $this->kelasId)) {
            return;
        }

        $existing = Attendance::where('kelas_id', $this->kelasId)->where('tarikh', $this->tarikh)->get()->keyBy('student_id');
        $students = Student::with('user')->where('kelas_id', $this->kelasId)->get()
            ->filter(fn ($s) => $s->user && in_array($s->user->status, ['aktif', 'cuti'], true))
            ->sortBy(fn ($s) => $s->user->nama);

        foreach ($students as $s) {
            $row = $existing->get($s->user_id);
            $this->rows[$s->user_id] = ['status' => $row->status ?? 'Hadir', 'catatan' => (string) ($row->catatan ?? '')];
        }
    }

    public function markAll(string $status = 'Hadir'): void
    {
        if (! in_array($status, Options::ATTENDANCE, true)) {
            return;
        }
        foreach ($this->rows as $id => $row) {
            $this->rows[$id]['status'] = $status;
        }
    }

    public function save(): void
    {
        $this->error = null;
        $this->saved = null;
        $user = Auth::user();

        if (! in_array($this->role(), ['admin', 'teacher'], true)) {
            abort(403);
        }
        if ($this->kelasId === '' || ! $this->myClasses()->contains('id', (int) $this->kelasId)) {
            $this->error = __('Sila pilih kelas anda.');
            return;
        }

        $date = rescue(fn () => Carbon::createFromFormat('Y-m-d', $this->tarikh), null, false);
        if (! $date || $date->format('Y-m-d') !== $this->tarikh) {
            $this->error = __('Tarikh tidak sah.');
            return;
        }
        if ($date->isFuture() && ! $date->isToday()) {
            $this->error = __('Tarikh tidak boleh pada masa hadapan.');
            return;
        }
        if ($this->role() === 'teacher' && $date->lt(now()->subDays(self::EDIT_WINDOW_DAYS)->startOfDay())) {
            $this->error = __('Guru hanya boleh mengemas kini kehadiran sehingga :n hari lepas.', ['n' => self::EDIT_WINDOW_DAYS]);
            return;
        }

        $allowed = Student::where('kelas_id', $this->kelasId)->pluck('user_id')->all();
        foreach ($this->rows as $studentId => $row) {
            if (! in_array((int) $studentId, $allowed, true) || ! in_array($row['status'], Options::ATTENDANCE, true)) {
                $this->error = __('Data kehadiran tidak sah.');
                return;
            }
        }

        foreach ($this->rows as $studentId => $row) {
            Attendance::updateOrCreate(
                ['student_id' => (int) $studentId, 'kelas_id' => (int) $this->kelasId, 'tarikh' => $this->tarikh],
                ['status' => $row['status'], 'catatan' => trim($row['catatan']) !== '' ? trim($row['catatan']) : null],
            );
        }

        $this->saved = __('Kehadiran disimpan untuk :n pelajar.', ['n' => count($this->rows)]);
    }

    public function render()
    {
        $user = Auth::user();
        $role = $this->role();

        if ($role === 'student') {
            $records = Attendance::with('kelas')->where('student_id', $user->id)
                ->where('tarikh', 'like', $this->bulan.'-%')->orderByDesc('tarikh')->get();
            $present = $records->whereIn('status', ['Hadir', 'Lewat'])->count();

            $months = [];
            for ($i = 0; $i < 12; $i++) {
                $m = now()->startOfMonth()->subMonths($i);
                $months[$m->format('Y-m')] = $m->format('m/Y');
            }

            return view('livewire.attendance.student', [
                'records' => $records,
                'months' => $months,
                'rate' => $records->count() ? round($present / $records->count() * 100, 1) : 0.0,
                'counts' => collect(Options::ATTENDANCE)->mapWithKeys(fn ($s) => [$s => $records->where('status', $s)->count()]),
            ]);
        }

        $canSave = in_array($role, ['admin', 'teacher'], true);
        if ($this->kelasId !== '' && $this->rows === [] && $this->myClasses()->contains('id', (int) $this->kelasId)) {
            $this->loadRows();
        }

        $names = \App\Models\User::whereIn('id', array_keys($this->rows))->pluck('nama', 'id');

        return view('livewire.attendance.take', [
            'classes' => $this->myClasses(),
            'canSave' => $canSave,
            'names' => $names,
            'statuses' => Options::ATTENDANCE,
            'summary' => collect(Options::ATTENDANCE)->mapWithKeys(fn ($s) => [$s => collect($this->rows)->where('status', $s)->count()]),
        ]);
    }
}