<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed in order because of foreign key dependencies
        $this->call([
            \Database\Seeders\RolesTableSeeder::class,
            \Database\Seeders\WilayahSeeder::class,
            \Database\Seeders\LingkunganSeeder::class,
            \Database\Seeders\DueSeeder::class,
            \Database\Seeders\UserSeeder::class,
        ]);
    }
}
