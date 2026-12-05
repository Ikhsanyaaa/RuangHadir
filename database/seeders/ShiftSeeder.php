<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['shift_name' => 'Shift Pagi', 'start_time' => '08:00:00', 'end_time' => '17:00:00', 'late_tolerance_minutes' => 10, 'checkin_open_minutes' => 120, 'checkout_grace_minutes' => 60, 'is_overnight' => false, 'is_active' => true],
            ['shift_name' => 'Shift Siang', 'start_time' => '15:00:00', 'end_time' => '23:00:00', 'late_tolerance_minutes' => 10, 'checkin_open_minutes' => 120, 'checkout_grace_minutes' => 60, 'is_overnight' => false, 'is_active' => true],
            ['shift_name' => 'Shift Malam', 'start_time' => '23:00:00', 'end_time' => '07:00:00', 'late_tolerance_minutes' => 10, 'checkin_open_minutes' => 120, 'checkout_grace_minutes' => 90, 'is_overnight' => true, 'is_active' => true],
        ];
        foreach ($rows as $r) {
            Shift::firstOrCreate(['shift_name' => $r['shift_name']], $r);
        }
    }
}