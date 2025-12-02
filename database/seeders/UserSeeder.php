<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Wilayah;
use App\Models\Lingkungan;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get sample wilayah and lingkungan
        $wilayah1 = Wilayah::where('kode', 'W1')->first();
        $wilayah2 = Wilayah::where('kode', 'W2')->first();
        
        $lingkungan1 = Lingkungan::where('kode', 'W1L1')->first();
        $lingkungan2 = Lingkungan::where('kode', 'W1L2')->first();
        $lingkungan3 = Lingkungan::where('kode', 'W2L1')->first();

        // Admin User
        User::updateOrCreate(
            ['email' => 'admin@gereja.com'],
            [
                'name' => 'Administrator',
                'phone' => '081234567890',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'wilayah_id' => $wilayah1->id,
                'lingkungan_id' => $lingkungan1->id,
                'is_active' => true,
            ]
        );

        // Bendahara Users (2 bendahara untuk lingkungan berbeda)
        User::updateOrCreate(
            ['email' => 'bendahara1@gereja.com'],
            [
                'name' => 'Bendahara Lingkungan St. Petrus',
                'phone' => '081234567891',
                'password' => Hash::make('bendahara123'),
                'role' => 'bendahara',
                'wilayah_id' => $wilayah1->id,
                'lingkungan_id' => $lingkungan1->id,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'bendahara2@gereja.com'],
            [
                'name' => 'Bendahara Lingkungan St. Paulus',
                'phone' => '081234567892',
                'password' => Hash::make('bendahara123'),
                'role' => 'bendahara',
                'wilayah_id' => $wilayah1->id,
                'lingkungan_id' => $lingkungan2->id,
                'is_active' => true,
            ]
        );

        // Umat Users (5 sample umat)
        $umatData = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@gereja.com',
                'phone' => '081234567893',
                'wilayah_id' => $wilayah1->id,
                'lingkungan_id' => $lingkungan1->id,
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@gereja.com',
                'phone' => '081234567894',
                'wilayah_id' => $wilayah1->id,
                'lingkungan_id' => $lingkungan1->id,
            ],
            [
                'name' => 'Ahmad Wijaya',
                'email' => 'ahmad@gereja.com',
                'phone' => '081234567895',
                'wilayah_id' => $wilayah1->id,
                'lingkungan_id' => $lingkungan2->id,
            ],
            [
                'name' => 'Maria Magdalena',
                'email' => 'maria@gereja.com',
                'phone' => '081234567896',
                'wilayah_id' => $wilayah1->id,
                'lingkungan_id' => $lingkungan2->id,
            ],
            [
                'name' => 'Yohanes Paulus',
                'email' => 'yohanes@gereja.com',
                'phone' => '081234567897',
                'wilayah_id' => $wilayah2->id,
                'lingkungan_id' => $lingkungan3->id,
            ],
        ];

        foreach ($umatData as $umat) {
            User::updateOrCreate(
                ['email' => $umat['email']],
                [
                    'name' => $umat['name'],
                    'phone' => $umat['phone'],
                    'password' => Hash::make('umat123'),
                    'role' => 'umat',
                    'wilayah_id' => $umat['wilayah_id'],
                    'lingkungan_id' => $umat['lingkungan_id'],
                    'is_active' => true,
                ]
            );
        }
    }
}
