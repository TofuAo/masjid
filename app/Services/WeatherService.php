<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/** Free weather from Open-Meteo (no key). */
class WeatherService
{
    public const DEFAULT_LAT = 3.8077;
    public const DEFAULT_LNG = 103.3260;

    public static function describe(int $code): string
    {
        return match (true) {
            $code === 0 => 'Cerah',
            in_array($code, [1, 2], true) => 'Sebahagian berawan',
            $code === 3 => 'Mendung',
            in_array($code, [45, 48], true) => 'Berkabus',
            $code >= 51 && $code <= 57 => 'Hujan renyai',
            $code >= 61 && $code <= 67 => 'Hujan',
            $code >= 80 && $code <= 82 => 'Hujan lebat sekejap',
            $code >= 95 => 'Ribut petir',
            default => 'Tidak diketahui',
        };
    }

    public static function get(): ?array
    {
        $loc = Setting::getValue('checkin');
        $lat = is_array($loc) && ($loc['lat'] ?? '') !== '' ? (float) $loc['lat'] : self::DEFAULT_LAT;
        $lng = is_array($loc) && ($loc['lng'] ?? '') !== '' ? (float) $loc['lng'] : self::DEFAULT_LNG;

        return Cache::remember('weather-'.round($lat, 2).'-'.round($lng, 2), 1800, function () use ($lat, $lng) {
            try {
                $res = Http::timeout(8)->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
                    'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max',
                    'timezone' => 'Asia/Kuala_Lumpur',
                    'forecast_days' => 5,
                ]);
                $cur = $res->json('current');
                if (! $res->ok() || ! is_array($cur)) {
                    return null;
                }

                $days = [];
                foreach ((array) $res->json('daily.time') as $i => $date) {
                    $days[] = [
                        'date' => $date,
                        'text' => self::describe((int) $res->json("daily.weather_code.$i")),
                        'max' => $res->json("daily.temperature_2m_max.$i"),
                        'min' => $res->json("daily.temperature_2m_min.$i"),
                        'rain' => $res->json("daily.precipitation_probability_max.$i"),
                    ];
                }

                return [
                    'temp' => $cur['temperature_2m'] ?? null,
                    'humidity' => $cur['relative_humidity_2m'] ?? null,
                    'wind' => $cur['wind_speed_10m'] ?? null,
                    'text' => self::describe((int) ($cur['weather_code'] ?? -1)),
                    'days' => $days,
                ];
            } catch (\Throwable) {
                return null;
            }
        });
    }
}