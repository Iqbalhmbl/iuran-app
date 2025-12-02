<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dues = [
            [
                'name' => 'Iuran Bulanan',
                'amount' => 50000,
                'description' => 'Iuran wajib bulanan untuk pemeliharaan gereja',
                'active' => true,
            ],
            [
                'name' => 'Iuran Pembangunan',
                'amount' => 100000,
                'description' => 'Iuran khusus untuk dana pembangunan gereja',
                'active' => true,
            ],
            [
                'name' => 'Iuran Tahunan',
                'amount' => 500000,
                'description' => 'Iuran tahunan untuk operasional gereja',
                'active' => true,
            ],
            [
                'name' => 'Iuran Sosial',
                'amount' => 25000,
                'description' => 'Iuran untuk kegiatan sosial dan kemasyarakatan',
                'active' => true,
            ],
        ];

        foreach ($dues as $due) {
            DB::table('dues')->insertOrIgnore($due);
        }
    }
}
