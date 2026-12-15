<?php

namespace App\Livewire\Fees;

use App\Models\Fee;
use App\Models\Student;
use App\Services\FeeStatus;
use App\Services\PaymentService;
use App\Support\Menu;
use App\Support\Months;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;

    public const CARA = ['Tunai', 'Bank Transfer', 'QR / E-Wallet'];

    public string $search = '';
    public string $status = '';
    public string $bulan = '';

    public ?int $recordId = null;
    public string $cara = 'Tunai';
    public string $noResit = '';

    public string $genBulan = '';
    public string $genTahun = '';

    public ?string $message = null;
    public ?string $error = null;

    public function mount(): void
    {
        $this->genBulan = Months::current();
        $this->genTahun = (string) now()->year;
    }

    public function updating(string $name): void
    {
        if (in_array($name, ['search', 'status', 'bulan'], true)) {
            $this->resetPage();
        }
    }

    private function isAdmin(): bool
    {
        return Auth::user()->hasAnyRole(['admin']);
    }

    public function startRecord(int $id): void
    {
        abort_unless($this->isAdmin(), 403);
        $this->recordId = $id;
        $this->cara = 'Tunai';
        $this->noResit = '';
        $this->message = $this->error = null;
    }

    public function cancelRecord(): void
    {
        $this->recordId = null;
    }

    public function recordPayment(): void
    {
        abort_unless($this->isAdmin(), 403);
        $this->message = $this->error = null;

        $this->validate([
            'cara' => 'required|in:'.implode(',', self::CARA),
            'noResit' => 'nullable|string|max:50',
        ]);

        $fee = Fee::find($this->recordId);
        if (! $fee || in_array($fee->status, ['terbayar', 'Bayar'], true)) {
            $this->error = __('Yuran ini tidak boleh direkodkan.');
            return;
        }

        $fee->update([
            'status' => 'terbayar',
            'tarikh_bayar' => now()->toDateString(),
            'cara_bayar' => $this->cara,
            'no_resit' => trim($this->noResit) !== '' ? trim($this->noResit) : PaymentService::receiptNumber($fee),
        ]);

        $this->recordId = null;
        $this->message = __('Bayaran direkodkan.');
    }

    public function generate(): void
    {
        abort_unless($this->isAdmin(), 403);
        $this->message = $this->error = null;

        $this->validate([
            'genBulan' => 'required|in:'.implode(',', Months::NAMES),
            'genTahun' => 'required|integer|between:2000,2100',
        ]);

        $created = 0;
        $existing = 0;
        foreach (Student::with(['kelas', 'user'])->whereNotNull('kelas_id')->get() as $s) {
            $k = $s->kelas;
            if (! $s->user || $s->user->status !== 'aktif' || ! $k || $k->status === 'tidak_aktif' || (float) $k->yuran <= 0) {
                continue;
            }
            $fee = Fee::firstOrCreate(
                ['student_id' => $s->user_id, 'bulan' => $this->genBulan, 'tahun' => (int) $this->genTahun],
                ['jumlah' => $k->yuran, 'tarikh' => now()->toDateString(), 'status' => 'Belum Bayar'],
            );
            $fee->wasRecentlyCreated ? $created++ : $existing++;
        }

        $this->message = __('Yuran dijana: :n baharu, :m sedia ada.', ['n' => $created, 'm' => $existing]);
    }

    public function render()
    {
        $user = Auth::user();

        if (Menu::roleOf($user) === 'student') {
            $fees = Fee::where('student_id', $user->id)->orderByDesc('id')->paginate(10);
            $due = Fee::where('student_id', $user->id)->whereIn('status', ['Belum Bayar', 'pending', 'tunggak'])->sum('jumlah');

            return view('livewire.fees.student', ['fees' => $fees, 'due' => (float) $due]);
        }

        $base = Fee::query()->with('student.student.kelas')->orderByDesc('id');

        if ($this->bulan !== '') {
            $base->where('bulan', $this->bulan);
        }
        if ($this->search !== '') {
            $s = $this->search;
            $base->where(function ($w) use ($s) {
                $w->where('no_resit', 'like', "%{$s}%")
                    ->orWhereHas('student', fn ($u) => $u->where('nama', 'like', "%{$s}%"))
                    ->orWhereHas('student.student.kelas', fn ($k) => $k->where('nama_kelas', 'like', "%{$s}%"));
            });
        }
        if ($this->status === 'terbayar') {
            $base->whereIn('status', ['terbayar', 'Bayar']);
        } elseif ($this->status === 'belum') {
            $base->whereIn('status', ['Belum Bayar', 'pending']);
        } elseif ($this->status === 'tunggak') {
            $ids = Fee::where('status', 'Belum Bayar')->get()->filter(fn ($f) => FeeStatus::isOverdue($f))->pluck('id')->all();
            $base->whereIn('id', $ids);
        }

        $all = (clone $base)->withoutEagerLoads()->get();
        $paid = $all->filter(fn ($f) => in_array($f->status, ['terbayar', 'Bayar'], true));
        $overdue = $all->filter(fn ($f) => FeeStatus::isOverdue($f));

        return view('livewire.fees.admin', [
            'rows' => $base->paginate(15),
            'stats' => [
                'total' => $all->count(),
                'paid' => $paid->count(),
                'overdue' => $overdue->count(),
                'collected' => (float) $paid->sum('jumlah'),
                'overdueSum' => (float) $overdue->sum('jumlah'),
            ],
            'isAdmin' => $this->isAdmin(),
            'months' => Months::NAMES,
            'caraOptions' => self::CARA,
        ]);
    }
}