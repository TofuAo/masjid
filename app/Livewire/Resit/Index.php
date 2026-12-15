<?php

namespace App\Livewire\Resit;

use App\Models\Result;
use App\Models\ResitApplication;
use App\Models\Setting;
use App\Models\User;
use App\Services\Notifier;
use App\Support\Menu;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public const DEADLINE_DAYS = 14;

    public ?string $message = null;
    public ?string $error = null;

    public static function deadlineFor($exam): string
    {
        $base = $exam->released_at ?? Carbon::parse($exam->tarikh_exam)->addDays(16);

        return $base->copy()->addDays(self::DEADLINE_DAYS)->toDateString();
    }

    public function apply(int $resultId): void
    {
        $this->message = $this->error = null;
        $user = Auth::user();

        $result = Result::with(['exam', 'resit'])->where('student_id', $user->id)->find($resultId);
        if (! $result || $result->status !== 'gagal' || ! $result->exam?->released) {
            $this->error = __('Keputusan ini tidak layak untuk ulangan.');
            return;
        }
        if ($result->resit) {
            $this->error = __('Permohonan ulangan sudah dibuat.');
            return;
        }
        $deadline = self::deadlineFor($result->exam);
        if (now()->toDateString() > $deadline) {
            $this->error = __('Tarikh akhir permohonan ulangan telah tamat.');
            return;
        }

        ResitApplication::create([
            'result_id' => $result->id,
            'student_id' => $user->id,
            'deadline' => $deadline,
            'fee_amount' => (float) Setting::getValue('resit_fee', 0),
        ]);
        Notifier::many(User::where('role', 'admin')->where('status', 'aktif')->pluck('id'), __('Permohonan ulangan baharu'), $user->nama.' - '.$result->exam->subject, route('resit'));

        $this->message = __('Permohonan ulangan dihantar.');
    }

    public function decide(int $id, string $status): void
    {
        abort_unless(Auth::user()->hasAnyRole(['admin']) && in_array($status, ['diluluskan', 'ditolak'], true), 403);

        $app = ResitApplication::with('result.exam')->where('status', 'dimohon')->findOrFail($id);
        $app->update(['status' => $status, 'decided_by' => Auth::id(), 'decided_at' => now()]);
        Notifier::send($app->student_id, $status === 'diluluskan' ? __('Permohonan ulangan diluluskan') : __('Permohonan ulangan ditolak'), $app->result?->exam?->subject, route('resit'));

        $this->message = $status === 'diluluskan' ? __('Permohonan diluluskan.') : __('Permohonan ditolak.');
    }

    public function render()
    {
        $user = Auth::user();

        if (Menu::roleOf($user) === 'student') {
            $results = Result::with(['exam.kelas', 'resit'])->where('student_id', $user->id)->where('status', 'gagal')
                ->whereHas('exam', fn ($q) => $q->where('released', true))->orderByDesc('id')->get();

            return view('livewire.resit.student', ['results' => $results, 'fee' => (float) Setting::getValue('resit_fee', 0)]);
        }

        return view('livewire.resit.admin', [
            'apps' => ResitApplication::with(['student', 'result.exam.kelas'])->orderByRaw("status = 'dimohon' desc")->orderByDesc('id')->get(),
            'canDecide' => $user->hasAnyRole(['admin']),
        ]);
    }
}