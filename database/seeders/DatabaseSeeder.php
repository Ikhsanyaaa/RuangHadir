<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DepartmentSeeder::class,
            PositionSeeder::class,
            WorkLocationSeeder::class,
            ShiftSeeder::class,
            HolidaySeeder::class,
            SettingSeeder::class,
            UserSeeder::class,
        ]);
    }
}