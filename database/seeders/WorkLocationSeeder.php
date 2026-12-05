<?php

namespace Database\Seeders;

use App\Models\WorkLocation;
use Illuminate\Database\Seeder;

class WorkLocationSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'location_name' => 'Kantor Pusat Makassar',
                'address' => 'Jl. Sam Ratulangi No. 48, Makassar',
                'latitude' => -5.147665,
                'longitude' => 119.415210,
                'allowed_radius_meters' => 100,
                'max_gps_accuracy_meters' => 50,
                'is_active' => true,
            ],
            [
                'location_name' => 'Kantor Cabang Losari',
                'address' => 'Jl. Penghibur No. 12, Makassar',
                'latitude' => -5.139800,
                'longitude' => 119.412300,
                'allowed_radius_meters' => 150,
                'max_gps_accuracy_meters' => 50,
                'is_active' => true,
            ],
        ];
        foreach ($rows as $r) {
            WorkLocation::firstOrCreate(['location_name' => $r['location_name']], $r);
        }
    }
}