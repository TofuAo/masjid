<?php

namespace App\Services;

use App\Models\Setting;

class GradeService
{
    /** Default scale, same as the original app. Admin can change it in Tetapan. */
    public const DEFAULT_RANGES = [
        ['gred' => 'A+', 'min' => 95, 'max' => 100],
        ['gred' => 'A',  'min' => 90, 'max' => 94],
        ['gred' => 'A-', 'min' => 85, 'max' => 89],
        ['gred' => 'B+', 'min' => 80, 'max' => 84],
        ['gred' => 'B',  'min' => 75, 'max' => 79],
        ['gred' => 'B-', 'min' => 70, 'max' => 74],
        ['gred' => 'C+', 'min' => 65, 'max' => 69],
        ['gred' => 'C',  'min' => 60, 'max' => 64],
        ['gred' => 'C-', 'min' => 55, 'max' => 59],
        ['gred' => 'D',  'min' => 50, 'max' => 54],
        ['gred' => 'F',  'min' => 0,  'max' => 49],
    ];

    public static function ranges(): array
    {
        return Setting::getValue('grade_ranges', self::DEFAULT_RANGES);
    }

    public static function gradeFor(int $marks): string
    {
        foreach (self::ranges() as $range) {
            if ($marks >= $range['min'] && $marks <= $range['max']) {
                return $range['gred'];
            }
        }

        return 'F';
    }

    public static function statusFor(string $gred): string
    {
        return in_array($gred, ['D', 'E', 'F'], true) ? 'gagal' : 'lulus';
    }
}