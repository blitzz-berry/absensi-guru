<?php

namespace App\Helpers;

class LocationHelper
{
    /**
     * Menghitung jarak antara dua titik koordinat dalam meter
     * Menggunakan rumus haversine
     */
    public static function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371000; // Meter

        $lat1Rad = deg2rad($lat1);
        $lng1Rad = deg2rad($lng1);
        $lat2Rad = deg2rad($lat2);
        $lng2Rad = deg2rad($lng2);

        $deltaLat = $lat2Rad - $lat1Rad;
        $deltaLng = $lng2Rad - $lng1Rad;

        $a = sin($deltaLat / 2) * sin($deltaLat / 2) +
             cos($lat1Rad) * cos($lat2Rad) *
             sin($deltaLng / 2) * sin($deltaLng / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        $distance = $earthRadius * $c; // Meter
        
        return $distance;
    }
    
    /**
     * Memvalidasi apakah lokasi berada dalam radius sekolah
     */
    public static function isWithinRadius($userLat, $userLng, $schoolLat, $schoolLng, $radius)
    {
        $distance = self::calculateDistance($userLat, $userLng, $schoolLat, $schoolLng);
        return $distance <= $radius;
    }
}