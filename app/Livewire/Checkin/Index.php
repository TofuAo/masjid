<?php

namespace App\Livewire\Checkin;

use App\Models\StaffCheckin;
use App\Models\User;
use App\Services\Geo;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $from = '';
    public string $to = '';
    public string $staff = '';
    public ?string $message = null;
    public ?string $error = null;

    public function mount(): void
    {
        $this->from = now()->subDays(30)->toDateString();
        $this->to = now()->toDateString();
    }

    private function today(): ?StaffCheckin
    {
        return StaffCheckin::where('user_id', Auth::id())->whereDate('check_in_at', now()->toDateString())->orderByDesc('id')->first();
    }

    public function checkIn(float $lat, float $lng, ?float $accuracy = null): void
    {
        $this->message = $this->error = null;

        $active = $this->today();
        if ($active && $active->status === 'checked_in') {
            $this->error = __('Anda sudah daftar masuk hari ini. Sila daftar keluar dahulu.');
            return;
        }
        if ($active) {
            $this->error = __('Anda sudah selesai daftar masuk dan keluar hari ini.');
            return;
        }

        $check = Geo::check($lat, $lng, $accuracy);
        if (! $check['ok']) {
            $this->error = $check['message'];
            return;
        }

        StaffCheckin::create([
            'user_id' => Auth::id(), 'check_in_at' => now(), 'check_in_lat' => $lat, 'check_in_lng' => $lng,
            'check_in_distance' => $check['distance'], 'status' => 'checked_in',
        ]);
        $this->message = __('Daftar masuk berjaya.');
    }

    public function checkOut(float $lat, float $lng, ?float $accuracy = null): void
    {
        $this->message = $this->error = null;

        $active = $this->today();
        if (! $active || $active->status !== 'checked_in') {
            $this->error = __('Tiada daftar masuk aktif untuk hari ini.');
            return;
        }

        $check = Geo::check($lat, $lng, $accuracy);
        if (! $check['ok']) {
            $this->error = $check['message'];
            return;
        }

        $active->update([
            'check_out_at' => now(), 'check_out_lat' => $lat, 'check_out_lng' => $lng,
            'check_out_distance' => $check['distance'], 'status' => 'checked_out',
        ]);
        $this->message = __('Daftar keluar berjaya.');
    }

    public function render()
    {
        $user = Auth::user();
        $isAdmin = $user->hasAnyRole(['admin']);

        $q = StaffCheckin::with('user')->orderByDesc('check_in_at');
        if (! $isAdmin) {
            $q->where('user_id', $user->id);
        } elseif ($this->staff !== '') {
            $q->where('user_id', $this->staff);
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->from)) {
            $q->whereDate('check_in_at', '>=', $this->from);
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->to)) {
            $q->whereDate('check_in_at', '<=', $this->to);
        }

        return view('livewire.checkin.index', [
            'today' => $this->today(),
            'rows' => $q->limit(200)->get(),
            'isAdmin' => $isAdmin,
            'staffList' => $isAdmin ? User::whereIn('role', ['teacher', 'pic', 'admin'])->orderBy('nama')->get() : collect(),
            'configured' => \App\Models\Setting::getValue('checkin') !== null,
        ]);
    }
}