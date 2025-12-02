<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Wilayah;

class LingkunganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wilayah1 = Wilayah::where('kode', 'W1')->first();
        $wilayah2 = Wilayah::where('kode', 'W2')->first();
        $wilayah3 = Wilayah::where('kode', 'W3')->first();
        $wilayah4 = Wilayah::where('kode', 'W4')->first();

        $lingkungans = [
            // Wilayah I
            ['wilayah_id' => $wilayah1->id, 'nama' => 'Lingkungan St. Petrus', 'kode' => 'W1L1'],
            ['wilayah_id' => $wilayah1->id, 'nama' => 'Lingkungan St. Paulus', 'kode' => 'W1L2'],
            ['wilayah_id' => $wilayah1->id, 'nama' => 'Lingkungan St. Yohanes', 'kode' => 'W1L3'],
            
            // Wilayah II
            ['wilayah_id' => $wilayah2->id, 'nama' => 'Lingkungan St. Maria', 'kode' => 'W2L1'],
            ['wilayah_id' => $wilayah2->id, 'nama' => 'Lingkungan St. Yusuf', 'kode' => 'W2L2'],
            ['wilayah_id' => $wilayah2->id, 'nama' => 'Lingkungan St. Theresia', 'kode' => 'W2L3'],
            
            // Wilayah III
            ['wilayah_id' => $wilayah3->id, 'nama' => 'Lingkungan St. Fransiskus', 'kode' => 'W3L1'],
            ['wilayah_id' => $wilayah3->id, 'nama' => 'Lingkungan St. Antonius', 'kode' => 'W3L2'],
            
            // Wilayah IV
            ['wilayah_id' => $wilayah4->id, 'nama' => 'Lingkungan St. Mikael', 'kode' => 'W4L1'],
            ['wilayah_id' => $wilayah4->id, 'nama' => 'Lingkungan St. Gabriel', 'kode' => 'W4L2'],
        ];

        foreach ($lingkungans as $lingkungan) {
            DB::table('lingkungan')->insertOrIgnore($lingkungan);
        }
    }
}
