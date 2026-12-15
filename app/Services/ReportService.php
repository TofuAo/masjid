<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Fee;
use App\Models\Kelas;
use App\Models\Student;

class ReportService
{
    /**
     * Per-class summary of attendance and fees for a date range.
     *
     * @param  array<int>  $kelasIds
     * @return array{rows: array<int, array>, totals: array}
     */
    public static function build(string $from, string $to, array $kelasIds): array
    {
        $rows = [];
        $att = ['total' => 0, 'present' => 0];
        $collected = 0.0;
        $overdue = 0.0;

        foreach (Kelas::whereIn('id', $kelasIds)->orderBy('nama_kelas')->get() as $k) {
            $studentIds = Student::where('kelas_id', $k->id)->pluck('user_id');

            $records = Attendance::where('kelas_id', $k->id)->whereBetween('tarikh', [$from, $to])->get();
            $present = $records->whereIn('status', ['Hadir', 'Lewat'])->count();

            $fees = Fee::whereIn('student_id', $studentIds)->whereBetween('tarikh', [$from, $to])->get();
            $billed = (float) $fees->sum('jumlah');
            $paid = (float) $fees->filter(fn ($f) => in_array($f->status, ['terbayar', 'Bayar'], true))->sum('jumlah');
            $late = (float) $fees->filter(fn ($f) => FeeStatus::isOverdue($f))->sum('jumlah');

            $att['total'] += $records->count();
            $att['present'] += $present;
            $collected += $paid;
            $overdue += $late;

            $rows[] = [
                'kelas' => $k->nama_kelas,
                'students' => $studentIds->count(),
                'present' => $present,
                'records' => $records->count(),
                'rate' => $records->count() ? (int) round($present / $records->count() * 100) : null,
                'paid' => $paid,
                'billed' => $billed,
                'unpaidPct' => $billed > 0 ? (int) round(($billed - $paid) / $billed * 100) : 0,
            ];
        }

        return [
            'rows' => $rows,
            'totals' => [
                'rate' => $att['total'] ? (int) round($att['present'] / $att['total'] * 100) : null,
                'collected' => $collected,
                'overdue' => $overdue,
            ],
        ];
    }
}