<?php

namespace Database\Seeders;

use App\Models\Holiday;
use Illuminate\Database\Seeder;

class HolidaySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['holiday_name' => 'Tahun Baru Masehi', 'holiday_date' => now()->startOfYear()->toDateString(), 'description' => '1 Januari'],
            ['holiday_name' => 'Hari Kemerdekaan RI', 'holiday_date' => now()->setMonth(8)->setDay(17)->toDateString(), 'description' => '17 Agustus'],
            ['holiday_name' => 'Hari Raya Natal', 'holiday_date' => now()->setMonth(12)->setDay(25)->toDateString(), 'description' => '25 Desember'],
        ];
        foreach ($rows as $r) {
            Holiday::firstOrCreate(['holiday_date' => $r['holiday_date']], $r);
        }
    }
}