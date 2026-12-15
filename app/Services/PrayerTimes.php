<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/** Today's prayer times from JAKIM e-solat. */
class PrayerTimes
{
    public const DEFAULT_ZONE = 'PHG02'; // Kuantan, Pekan, Rompin, Muadzam Shah

    public const NAMES = ['Imsak' => 'imsak', 'Subuh' => 'fajr', 'Syuruk' => 'syuruk', 'Zohor' => 'dhuhr', 'Asar' => 'asr', 'Maghrib' => 'maghrib', 'Isyak' => 'isha'];

    public static function zone(): string
    {
        $zone = Setting::getValue('solat_zone');

        return is_string($zone) && preg_match('/^[A-Z]{3}\d{2}$/', $zone) ? $zone : self::DEFAULT_ZONE;
    }

    public static function today(): ?array
    {
        $zone = self::zone();

        return Cache::remember("solat-{$zone}-".now()->toDateString(), 21600, function () use ($zone) {
            try {
                $res = Http::timeout(8)->get('https://www.e-solat.gov.my/index.php', [
                    'r' => 'esolatApi/TakwimSolat', 'period' => 'today', 'zone' => $zone,
                ]);
                $row = $res->json('prayerTime.0');
                if (! $res->ok() || ! is_array($row)) {
                    return null;
                }

                $times = [];
                foreach (self::NAMES as $label => $key) {
                    if (! empty($row[$key])) {
                        $times[$label] = substr($row[$key], 0, 5);
                    }
                }

                return $times ? ['zone' => $zone, 'date' => $row['date'] ?? null, 'hijri' => $row['hijri'] ?? null, 'times' => $times] : null;
            } catch (\Throwable) {
                return null;
            }
        });
    }

    /** Name of the next prayer (Subuh, Zohor, Asar, Maghrib, Isyak) after $now, or null after Isyak. */
    public static function next(array $times, ?Carbon $now = null): ?string
    {
        $now ??= now();
        foreach (['Subuh', 'Zohor', 'Asar', 'Maghrib', 'Isyak'] as $name) {
            if (isset($times[$name]) && Carbon::createFromFormat('H:i', $times[$name], $now->getTimezone())->setDateFrom($now)->gt($now)) {
                return $name;
            }
        }

        return null;
    }
}