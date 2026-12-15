<?php

namespace App\Services;

use App\Models\Setting;

class Geo
{
    public const DEFAULT_RADIUS = 100;

    /** Haversine distance in metres. */
    public static function distance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = 6371000;
        $p1 = deg2rad($lat1);
        $p2 = deg2rad($lat2);
        $dp = deg2rad($lat2 - $lat1);
        $dl = deg2rad($lng2 - $lng1);
        $a = sin($dp / 2) ** 2 + cos($p1) * cos($p2) * sin($dl / 2) ** 2;

        return 2 * $r * atan2(sqrt($a), sqrt(1 - $a));
    }

    /** @return array{ok: bool, distance: ?int, message: string} */
    public static function check(float $lat, float $lng, ?float $accuracy = null): array
    {
        $loc = Setting::getValue('checkin');
        if (! is_array($loc) || ! isset($loc['lat'], $loc['lng']) || $loc['lat'] === '' || $loc['lng'] === '') {
            return ['ok' => false, 'distance' => null, 'message' => __('Lokasi masjid belum ditetapkan oleh admin.')];
        }

        $radius = (float) ($loc['radius'] ?? 0) ?: self::DEFAULT_RADIUS;
        // A weak GPS signal widens the allowed circle, but never by more than twice the radius.
        $buffer = min(max($accuracy ?? 0, 0), $radius * 2);
        $distance = (int) round(self::distance($lat, $lng, (float) $loc['lat'], (float) $loc['lng']));
        $ok = $distance <= $radius + $buffer;

        return [
            'ok' => $ok,
            'distance' => $distance,
            'message' => $ok
                ? __('Anda berada :d m dari masjid.', ['d' => $distance])
                : __('Anda terlalu jauh (:d m). Anda mesti berada dalam lingkungan :r m dari masjid.', ['d' => $distance, 'r' => (int) round($radius + $buffer)]),
        ];
    }
}