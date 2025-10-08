<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use Illuminate\Http\Request;

class GeneralSettingController extends Controller
{
    // 🔹 Get all general settings
    public function index()
    {
        $settings = GeneralSetting::all();

        // Optional: convert JSON arrays back to PHP arrays
        $settings->transform(function ($item) {
            if ($item->type === 'array' && $item->value) {
                $item->value = json_decode($item->value, true);
            }
            return $item;
        });

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    // 🔹 Get single setting by key
    public function show($key)
    {
        $setting = GeneralSetting::where('key', $key)->first();

        if (!$setting) {
            return response()->json([
                'success' => false,
                'message' => 'Setting not found'
            ], 404);
        }

        // Decode array type if needed
        if ($setting->type === 'array' && $setting->value) {
            $setting->value = json_decode($setting->value, true);
        }

        return response()->json([
            'success' => true,
            'data' => $setting
        ]);
    }
}
