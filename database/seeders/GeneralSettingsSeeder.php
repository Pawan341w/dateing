<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeneralSettingsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('general_settings')->insert([
            [
                'key' => 'site_name',
                'value' => 'My Awesome Site',
                'type' => 'text',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'site_logo',
                'value' => 'uploads/settings/logo.png',
                'type' => 'image',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'supported_languages',
                'value' => json_encode(['en', 'hi']),
                'type' => 'array',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
