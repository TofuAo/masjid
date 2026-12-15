<?php

namespace App\Support;

class Months
{
    public const NAMES = ['Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun', 'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember'];

    public static function current(): string
    {
        return self::NAMES[now()->month - 1];
    }
}