<?php

namespace App\Helpers;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class GeoHelper
{
    /**
     * Get nearby users by latitude and longitude
     *
     * @param float $lat      Your current latitude
     * @param float $lng      Your current longitude
     * @param float $radius   Radius in km
     * @param array $filters  Optional filters like ['role' => 'taker', 'is_online' => true]
     * @return \Illuminate\Support\Collection
     */
    public static function nearbyUsers($lat, $lng, $radius = 10, $filters = [])
    {
        $query = User::select(
            '*',
            DB::raw("(6371 * acos(
                cos(radians($lat))
                * cos(radians(lat))
                * cos(radians(`long`) - radians($lng))
                + sin(radians($lat))
                * sin(radians(lat))
            )) AS distance")
        );

        // Apply filters
        foreach ($filters as $key => $value) {
            $query->where($key, $value);
        }

        return $query
            ->having('distance', '<=', $radius)
            ->orderBy('distance', 'asc')
            ->get();
    }
}
