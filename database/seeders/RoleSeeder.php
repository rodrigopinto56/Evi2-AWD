<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['Admin', 'Sales', 'Purchasing', 'Warehouse', 'Route'];

        foreach ($roles as $name) {
            DB::table('roles')->insertOrIgnore(['name' => $name]);
        }
    }
}
