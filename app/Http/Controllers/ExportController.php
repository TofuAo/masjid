<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\StaffCheckin;
use App\Services\ReportService;
use App\Support\Menu;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    /** Stops spreadsheet programs from running text that starts with = + - @ as a formula. */
    private static function safe(mixed $v): mixed
    {
        return is_string($v) && $v !== '' && in_array($v[0], ['=', '+', '-', '@'], true) ? "'".$v : $v;
    }

    private function csv(string $name, array $header, iterable $rows)
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 marker so Excel shows Malay letters correctly
            fputcsv($out, $header);
            foreach ($rows as $row) {
                fputcsv($out, array_map(fn ($v) => self::safe($v), $row));
            }
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function report(Request $request)
    {
        $d = $request->validate([
            'from' => 'required|date_format:Y-m-d',
            'to' => 'required|date_format:Y-m-d',
            'kelas' => 'nullable|integer',
        ]);

        $user = $request->user();
        $classes = Menu::roleOf($user) === 'teacher' ? Kelas::whereIn('id', $user->classIds()) : Kelas::query();
        $ids = $classes->pluck('id')->all();
        if (! empty($d['kelas']) && in_array((int) $d['kelas'], $ids, true)) {
            $ids = [(int) $d['kelas']];
        }

        $att = $user->hasAnyRole(['admin', 'pic', 'teacher']);
        $pay = $user->hasAnyRole(['admin', 'pic', 'ib']);
        $report = ReportService::build($d['from'], $d['to'], $ids);

        $header = array_merge(['Kelas', 'Pelajar'], $att ? ['Hadir', 'Rekod', 'Kadar (%)'] : [], $pay ? ['Dibayar (RM)', 'Dijangka (RM)', 'Tunggak (%)'] : []);
        $rows = array_map(fn ($r) => array_merge(
            [$r['kelas'], $r['students']],
            $att ? [$r['present'], $r['records'], $r['rate'] ?? ''] : [],
            $pay ? [number_format($r['paid'], 2, '.', ''), number_format($r['billed'], 2, '.', ''), $r['unpaidPct']] : [],
        ), $report['rows']);

        return $this->csv("laporan-{$d['from']}-{$d['to']}.csv", $header, $rows);
    }

    public function checkin(Request $request)
    {
        $d = $request->validate(['from' => 'nullable|date_format:Y-m-d', 'to' => 'nullable|date_format:Y-m-d']);
        $q = StaffCheckin::with('user')->orderByDesc('check_in_at');
        if (! empty($d['from'])) {
            $q->whereDate('check_in_at', '>=', $d['from']);
        }
        if (! empty($d['to'])) {
            $q->whereDate('check_in_at', '<=', $d['to']);
        }

        $rows = $q->get()->map(fn ($c) => [
            $c->user?->nama, $c->check_in_at?->format('d/m/Y'), $c->check_in_at?->format('H:i'),
            $c->check_out_at?->format('H:i') ?? '', $c->check_in_distance, $c->status,
        ]);

        return $this->csv('daftar-masuk.csv', ['Staf', 'Tarikh', 'Masuk', 'Keluar', 'Jarak masuk (m)', 'Status'], $rows);
    }
}