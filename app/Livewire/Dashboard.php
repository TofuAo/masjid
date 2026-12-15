<?php

namespace App\Livewire;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\Kelas;
use App\Models\Result;
use App\Models\Student;
use App\Models\User;
use App\Services\FeeStatus;
use App\Services\QuranQuote;
use App\Support\Menu;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    private const DAYS = ['Isnin', 'Selasa', 'Rabu', 'Khamis', 'Jumaat', 'Sabtu', 'Ahad'];

    public ?int $ayahNumber = null;

    public function newAyah(): void
    {
        $this->ayahNumber = random_int(1, QuranQuote::TOTAL_AYAH);
    }

    public function render()
    {
        $user = Auth::user();
        $role = $user->isPending() ? 'pending' : Menu::roleOf($user);

        $data = match ($role) {
            'admin' => $this->adminData(),
            'teacher' => $this->teacherData($user),
            'student' => $this->studentData($user),
            'pic' => ['pending' => User::whereIn('role', ['student', 'teacher'])->where('status', 'menunggu')->count()],
            'ib' => ['waiting' => Fee::where('status', 'pending')->count()],
            default => [],
        };

        $quote = null;
        if ($role !== 'pending') {
            $quote = $this->ayahNumber ? QuranQuote::get($this->ayahNumber) : QuranQuote::daily();
        }

        return view('livewire.dashboard', [
            'user' => $user,
            'role' => $role,
            'd' => $data,
            'quote' => $quote,
            'actions' => $this->quickActions($role),
            'announcements' => $role === 'pending' ? collect() : Announcement::visibleTo($user)->where('status', 'diterbitkan')->orderByDesc('published_at')->limit(3)->get(),
        ]);
    }

    private function percent(int $part, int $total): ?int
    {
        return $total > 0 ? (int) round($part / $total * 100) : null;
    }

    /** @return array<int, array{label:string,route:string,icon:string,colour:string}> */
    private function quickActions(string $role): array
    {
        $a = fn (string $label, string $route, string $icon, string $colour) => ['label' => $label, 'route' => $route, 'icon' => $icon, 'colour' => $colour];

        return match ($role) {
            'admin' => [
                $a('Daftar Pelajar', 'students', 'user-plus', 'bg-blue-500 hover:bg-blue-600'),
                $a('Daftar Guru', 'teachers', 'cap', 'bg-green-500 hover:bg-green-600'),
                $a('Urus Kelas', 'classes', 'calendar', 'bg-purple-500 hover:bg-purple-600'),
                $a('Kehadiran', 'attendance', 'check', 'bg-yellow-500 hover:bg-yellow-600'),
                $a('Yuran', 'fees', 'card', 'bg-red-500 hover:bg-red-600'),
                $a('Keputusan', 'results', 'doc', 'bg-indigo-500 hover:bg-indigo-600'),
                $a('Laporan', 'reports', 'chart', 'bg-teal-500 hover:bg-teal-600'),
                $a('Tetapan', 'settings', 'sliders', 'bg-gray-500 hover:bg-gray-600'),
            ],
            'teacher' => [
                $a('Tandakan Kehadiran', 'attendance', 'check', 'bg-green-500 hover:bg-green-600'),
                $a('Masukkan Keputusan', 'results', 'doc', 'bg-blue-500 hover:bg-blue-600'),
                $a('Pelajar Saya', 'students', 'users', 'bg-purple-500 hover:bg-purple-600'),
                $a('Jadual Kelas', 'classes', 'calendar', 'bg-indigo-500 hover:bg-indigo-600'),
                $a('Laporan Kelas', 'reports', 'chart', 'bg-teal-500 hover:bg-teal-600'),
                $a('Notifikasi', 'notifications', 'bell', 'bg-yellow-500 hover:bg-yellow-600'),
            ],
            'student' => [
                $a('Kehadiran Saya', 'attendance', 'check', 'bg-blue-500 hover:bg-blue-600'),
                $a('Keputusan Saya', 'results', 'doc', 'bg-green-500 hover:bg-green-600'),
                $a('Bayar Yuran', 'fees', 'card', 'bg-red-500 hover:bg-red-600'),
                $a('Jadual Kelas', 'classes', 'calendar', 'bg-purple-500 hover:bg-purple-600'),
                $a('Pengumuman', 'announcements', 'bell', 'bg-yellow-500 hover:bg-yellow-600'),
                $a('Profil Saya', 'profile', 'user', 'bg-indigo-500 hover:bg-indigo-600'),
            ],
            'pic' => [
                $a('Permohonan Pending', 'registrations', 'clock', 'bg-orange-500 hover:bg-orange-600'),
                $a('Luluskan Permohonan', 'pic.approvals', 'check', 'bg-green-500 hover:bg-green-600'),
                $a('Pelajar', 'students', 'users', 'bg-purple-500 hover:bg-purple-600'),
                $a('Guru', 'teachers', 'cap', 'bg-teal-500 hover:bg-teal-600'),
                $a('Laporan', 'reports', 'chart', 'bg-indigo-500 hover:bg-indigo-600'),
            ],
            'ib' => [
                $a('Sahkan Pembayaran', 'ib.dashboard', 'check', 'bg-green-500 hover:bg-green-600'),
                $a('Pending Pengesahan', 'ib.dashboard', 'clock', 'bg-yellow-500 hover:bg-yellow-600'),
                $a('Laporan Yuran', 'ib.dashboard', 'doc', 'bg-blue-500 hover:bg-blue-600'),
                $a('Statistik Kutipan', 'ib.dashboard', 'chart', 'bg-purple-500 hover:bg-purple-600'),
                $a('Notifikasi', 'notifications', 'bell', 'bg-red-500 hover:bg-red-600'),
            ],
            default => [],
        };
    }

    private function adminData(): array
    {
        $today = Attendance::where('tarikh', now()->toDateString())->get();

        return [
            'totalStudents' => User::where('role', 'student')->where('status', '!=', 'menunggu')->count(),
            'activeStudents' => User::where('role', 'student')->where('status', 'aktif')->count(),
            'totalTeachers' => User::where('role', 'teacher')->where('status', '!=', 'menunggu')->count(),
            'activeTeachers' => User::where('role', 'teacher')->where('status', 'aktif')->count(),
            'totalClasses' => Kelas::count(),
            'todayAttendance' => $this->percent($today->where('status', 'Hadir')->count(), $today->count()),
            'pending' => User::whereIn('role', ['student', 'teacher'])->where('status', 'menunggu')->count(),
            'recent' => User::whereIn('role', ['student', 'teacher'])->orderByDesc('id')->limit(5)->get()
                ->map(fn (User $u) => ['text' => ($u->role === 'teacher' ? __('Guru') : __('Pelajar')).': '.$u->nama, 'date' => $u->created_at?->format('d/m/Y'), 'status' => $u->status])->all(),
        ];
    }

    private function studentData(User $user): array
    {
        $kelas = Student::with('kelas.guru')->where('user_id', $user->id)->first()?->kelas;
        $month = Attendance::with('kelas')->where('student_id', $user->id)
            ->where('tarikh', 'like', now()->format('Y-m').'-%')->orderByDesc('tarikh')->get();

        $hadir = $month->whereIn('status', ['Hadir', 'Lewat'])->count();
        $result = Result::with('exam')->where('student_id', $user->id)
            ->whereHas('exam', fn ($q) => $q->where('released', true))->orderByDesc('id')->first();

        $unpaid = Fee::where('student_id', $user->id)->whereIn('status', ['Belum Bayar', 'tunggak', 'pending'])->orderBy('id')->get();
        $next = $unpaid->first();

        return [
            'kelas' => $kelas,
            'month' => $month,
            'total' => $month->count(),
            'hadir' => $month->where('status', 'Hadir')->count(),
            'tidakHadir' => $month->where('status', 'Tidak Hadir')->count(),
            'rate' => $month->count() ? round($hadir / $month->count() * 100, 1) : 0.0,
            'grade' => $result?->gred,
            'feeBalance' => (float) $unpaid->sum('jumlah'),
            'nextFee' => $next,
            'nextFeeLabel' => $next ? FeeStatus::label($next) : null,
            'recent' => $month->take(5)->map(fn ($a) => ['text' => __('Kehadiran').': '.($a->kelas?->nama_kelas ?? '-'), 'date' => date('d/m/Y', strtotime($a->tarikh)), 'status' => $a->status])->all(),
        ];
    }

    private function teacherData(User $user): array
    {
        $classes = Kelas::where('guru_id', $user->id)->withCount('students')->orderBy('nama_kelas')->get();
        $ids = $classes->pluck('id')->all();
        $today = now()->toDateString();
        $dayName = self::DAYS[now()->dayOfWeekIso - 1];

        $todays = [];
        $needs = [];
        foreach ($classes as $k) {
            if (in_array($dayName, $k->sessions ?? [], true)) {
                $todays[] = $k;
                if (! Attendance::where('kelas_id', $k->id)->where('tarikh', $today)->exists()) {
                    $needs[] = $k;
                }
            }
        }

        $todayRows = $ids ? Attendance::whereIn('kelas_id', $ids)->where('tarikh', $today)->get() : collect();

        $unfinished = 0;
        if ($ids) {
            foreach (Exam::whereIn('kelas_id', $ids)->where('released', false)->where('tarikh_exam', '<=', $today)->get() as $exam) {
                if (Result::where('exam_id', $exam->id)->count() < Student::where('kelas_id', $exam->kelas_id)->count()) {
                    $unfinished++;
                }
            }
        }

        return [
            'myClasses' => $classes->count(),
            'students' => $classes->sum('students_count'),
            'classAttendance' => $this->percent($todayRows->where('status', 'Hadir')->count(), $todayRows->count()),
            'pendingTasks' => count($needs) + $unfinished,
            'todayClasses' => count($todays),
            'recordedToday' => count($todays) - count($needs),
            'recent' => $ids ? Attendance::with(['student', 'kelas'])->whereIn('kelas_id', $ids)->orderByDesc('id')->limit(5)->get()
                ->map(fn ($a) => ['text' => ($a->student?->nama ?? '-').' - '.($a->kelas?->nama_kelas ?? '-'), 'date' => date('d/m/Y', strtotime($a->tarikh)), 'status' => $a->status])->all() : [],
        ];
    }
}