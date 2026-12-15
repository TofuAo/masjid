<?php

namespace App\Livewire\Fees;

use App\Models\Fee;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Receipt extends Component
{
    public int $feeId;

    public function mount(int $id): void
    {
        $fee = Fee::findOrFail($id);
        $me = Auth::user();
        abort_unless($fee->student_id === $me->id || $me->hasAnyRole(['admin', 'pic', 'ib']), 403);
        abort_unless(in_array($fee->status, ['terbayar', 'Bayar'], true), 404);

        $this->feeId = $fee->id;
    }

    public function render()
    {
        return view('livewire.fees.receipt', ['fee' => Fee::with('student.student.kelas')->findOrFail($this->feeId)]);
    }
}