<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['setting_key' => 'company_name', 'setting_value' => 'PT Celebes Karya Mandiri', 'description' => 'Nama perusahaan'],
            ['setting_key' => 'company_city', 'setting_value' => 'Makassar', 'description' => 'Kota perusahaan'],
            ['setting_key' => 'app_timezone', 'setting_value' => 'Asia/Makassar', 'description' => 'Zona waktu aplikasi (WITA)'],
            ['setting_key' => 'default_allowed_radius_meters', 'setting_value' => '100', 'description' => 'Radius geofence default (meter)'],
            ['setting_key' => 'default_max_gps_accuracy_meters', 'setting_value' => '50', 'description' => 'Akurasi GPS maksimum default (meter)'],
            ['setting_key' => 'default_late_tolerance_minutes', 'setting_value' => '10', 'description' => 'Toleransi keterlambatan default (menit)'],
            ['setting_key' => 'annual_leave_balance', 'setting_value' => '12', 'description' => 'Jatah cuti tahunan default'],
        ];
        foreach ($rows as $r) {
            Setting::firstOrCreate(['setting_key' => $r['setting_key']], $r);
        }
    }
}