<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WilayahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wilayahs = [
            ['nama' => 'Wilayah I', 'kode' => 'W1'],
            ['nama' => 'Wilayah II', 'kode' => 'W2'],
            ['nama' => 'Wilayah III', 'kode' => 'W3'],
            ['nama' => 'Wilayah IV', 'kode' => 'W4'],
        ];

        foreach ($wilayahs as $wilayah) {
            DB::table('wilayah')->insertOrIgnore($wilayah);
        }
    }
}
