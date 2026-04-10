<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            // role_id 1 = Admin (default admin)
            ['role_id' => 1, 'name' => 'Admin Principal',   'email' => 'admin@halcon.com',      'password' => Hash::make('password')],
            // role_id 2 = Sales
            ['role_id' => 2, 'name' => 'Carlos Ventas',     'email' => 'sales@halcon.com',       'password' => Hash::make('password')],
            // role_id 3 = Purchasing
            ['role_id' => 3, 'name' => 'Laura Compras',     'email' => 'purchasing@halcon.com',  'password' => Hash::make('password')],
            // role_id 4 = Warehouse
            ['role_id' => 4, 'name' => 'Pedro Almacen',     'email' => 'warehouse@halcon.com',   'password' => Hash::make('password')],
            // role_id 5 = Route
            ['role_id' => 5, 'name' => 'Miguel Ruta',       'email' => 'route@halcon.com',       'password' => Hash::make('password')],
            // Inactive user for testing
            ['role_id' => 2, 'name' => 'Ana Baja',          'email' => 'inactive@halcon.com',    'password' => Hash::make('password'), 'is_active' => 0],
        ];

        foreach ($users as $user) {
            DB::table('users')->insertOrIgnore(array_merge([
                'is_active'  => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ], $user));
        }
    }
}
