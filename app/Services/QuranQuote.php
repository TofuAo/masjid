<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/** Daily ayah from the public alquran.cloud API. Returns null when offline. */
class QuranQuote
{
    public const TOTAL_AYAH = 6236;

    public static function dailyNumber(): int
    {
        return (crc32(now()->format('Y-m-d')) % self::TOTAL_AYAH) + 1;
    }

    public static function get(int $number): ?array
    {
        $number = max(1, min(self::TOTAL_AYAH, $number));

        return Cache::remember("quran-ayah-{$number}", 86400, function () use ($number) {
            try {
                $res = Http::timeout(5)->get("https://api.alquran.cloud/v1/ayah/{$number}/editions/quran-uthmani,ms.basmeih,en.sahih");
                if (! $res->ok()) {
                    return null;
                }

                $out = ['number' => $number, 'arabic' => null, 'ms' => null, 'en' => null, 'surah' => null, 'surahEn' => null, 'surahNo' => null, 'ayah' => null];
                foreach ((array) $res->json('data') as $e) {
                    $id = $e['edition']['identifier'] ?? '';
                    if ($id === 'quran-uthmani') {
                        $out['arabic'] = $e['text'] ?? null;
                        $out['surah'] = $e['surah']['name'] ?? null;
                        $out['surahEn'] = $e['surah']['englishName'] ?? null;
                        $out['surahNo'] = $e['surah']['number'] ?? null;
                        $out['ayah'] = $e['numberInSurah'] ?? null;
                    } elseif ($id === 'ms.basmeih') {
                        $out['ms'] = $e['text'] ?? null;
                    } elseif ($id === 'en.sahih') {
                        $out['en'] = $e['text'] ?? null;
                    }
                }

                return $out['arabic'] ? $out : null;
            } catch (\Throwable) {
                return null;
            }
        });
    }

    public static function daily(): ?array
    {
        return self::get(self::dailyNumber());
    }
}