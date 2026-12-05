<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['position_name' => 'Staf Operasional', 'description' => 'Pelaksana operasional'],
            ['position_name' => 'Analis Keuangan', 'description' => 'Analis laporan keuangan'],
            ['position_name' => 'Developer', 'description' => 'Pengembang aplikasi'],
            ['position_name' => 'Staf Logistik', 'description' => 'Pengelola logistik'],
            ['position_name' => 'Staf Pemasaran', 'description' => 'Pelaksana pemasaran'],
            ['position_name' => 'Manajer HRD', 'description' => 'Kepala SDM'],
            ['position_name' => 'Supervisor', 'description' => 'Pengawas tim'],
        ];
        foreach ($rows as $r) {
            Position::firstOrCreate(['position_name' => $r['position_name']], $r + ['is_active' => true]);
        }
    }
}