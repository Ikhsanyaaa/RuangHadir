<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['department_name' => 'Operasional', 'description' => 'Operasional harian perusahaan'],
            ['department_name' => 'Keuangan', 'description' => 'Akuntansi dan keuangan'],
            ['department_name' => 'Teknologi', 'description' => 'Pengembangan teknologi informasi'],
            ['department_name' => 'Logistik', 'description' => 'Pengadaan dan distribusi'],
            ['department_name' => 'Pemasaran', 'description' => 'Pemasaran dan penjualan'],
        ];
        foreach ($rows as $r) {
            Department::firstOrCreate(['department_name' => $r['department_name']], $r + ['is_active' => true]);
        }
    }
}