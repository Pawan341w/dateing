<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\GeoHelper;


class NearByController extends Controller
{
    public function index(Request $request)
    {

$myLat = 28.6139;
$myLng = 77.2090;
$radius = 10;

$nearbyUsers = GeoHelper::nearbyUsers($myLat, $myLng, $radius, [
    'role' => 'taker',
    'is_online' => true
]);

    }
}
