<?php

namespace App\Helpers;

use App\Models\Office;

class Haversine
{
    /**
     * Hitung jarak antara dua titik koordinat (latitude & longitude)
     * Menggunakan rumus Haversine.
     *
     * @param float $lat1
     * @param float $lon1
     * @param float $lat2
     * @param float $lon2
     * @param string $unit ('km' atau 'mi')
     * @return float
     */
    /**
     * Hitung jarak antara dua titik koordinat (latitude & longitude) dalam meter.
     *
     * @param float $lat1
     * @param float $lon1
     * @param float $lat2
     * @param float $lon2
     * @return float
     */
    public static function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        // Konversi derajat ke radian
        $lat1 = deg2rad($lat1);
        $lon1 = deg2rad($lon1);
        $lat2 = deg2rad($lat2);
        $lon2 = deg2rad($lon2);

        // Radius bumi dalam meter
        $radius = 6371000;

        // Rumus Haversine
        $dlat = $lat2 - $lat1;
        $dlon = $lon2 - $lon1;

        $a = sin($dlat / 2) * sin($dlat / 2) +
             cos($lat1) * cos($lat2) *
             sin($dlon / 2) * sin($dlon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        $distance = $radius * $c;

        return $distance;
    }

    /**
     * Hitung jarak dari titik tertentu ke office pertama (dalam meter).
     *
     * @param float $lat
     * @param float $lon
     * @return array|null
     */
    public static function distanceToFirstOffice($lat, $lon)
    {
        $office = Office::first();
        if (!$office) {
            return null;
        }

        $distance = self::calculateDistance(
            $lat,
            $lon,
            $office->latitude,
            $office->longitude
        );

        return [
            'office' => $office,
            'distance' => $distance
        ];
    }
}
