<?php

namespace App\Services;

use App\Models\Fee;

class FeeStatus
{
    public const OVERDUE_AFTER_DAY = 15;

    private const MONTHS = [
        'januari' => 1, 'februari' => 2, 'mac' => 3, 'april' => 4, 'mei' => 5, 'jun' => 6,
        'julai' => 7, 'ogos' => 8, 'september' => 9, 'oktober' => 10, 'november' => 11, 'disember' => 12,
        'january' => 1, 'february' => 2, 'march' => 3, 'may' => 5, 'june' => 6, 'july' => 7,
        'august' => 8, 'october' => 10, 'december' => 12,
    ];

    /** True when the fee is unpaid and today is past the 15th of its month. */
    public static function isOverdue(Fee $fee): bool
    {
        if ($fee->status === 'tunggak') {
            return true;
        }
        if ($fee->status !== 'Belum Bayar') {
            return false;
        }

        $month = self::MONTHS[mb_strtolower((string) $fee->bulan)] ?? null;
        $year = $fee->tahun;
        if (! $month || ! $year) {
            $date = $fee->tarikh ? date_create($fee->tarikh) : false;
            if (! $date) {
                return false;
            }
            $month = (int) $date->format('n');
            $year = (int) $date->format('Y');
        }

        $due = now()->setDate((int) $year, (int) $month, 1)->setTime(23, 59, 59)->addDays(self::OVERDUE_AFTER_DAY - 1);

        return now()->greaterThan($due);
    }

    /** Due date = the 15th of the fee month (d/m/Y), or null when the month is unknown. */
    public static function dueDate(Fee $fee): ?string
    {
        $month = self::MONTHS[mb_strtolower((string) $fee->bulan)] ?? null;
        if (! $month || ! $fee->tahun) {
            return null;
        }

        return sprintf('%02d/%02d/%04d', self::OVERDUE_AFTER_DAY, $month, $fee->tahun);
    }

    /** @return array{0: string, 1: string} [label, colour key] */
    public static function label(Fee $fee): array
    {
        if (in_array($fee->status, ['terbayar', 'Bayar'], true)) {
            return ['Terbayar', 'green'];
        }
        if (self::isOverdue($fee)) {
            return ['Tunggak', 'red'];
        }
        if ($fee->status === 'pending') {
            return ['Menunggu pengesahan', 'blue'];
        }

        return ['Menunggu bayaran', 'amber'];
    }
}