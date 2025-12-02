<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['admin', 'umat', 'bendahara'];

        $rows = array_map(function ($name) {
            return ['name' => $name];
        }, $roles);

        // insert ignoring duplicates
        DB::table('roles')->insertOrIgnore($rows);
    }
}
