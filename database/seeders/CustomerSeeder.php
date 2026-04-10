<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'customer_number' => 'CUST-001',
                'name_or_company' => 'Distribuidora El Halcón SA de CV',
                'fiscal_name'     => 'Distribuidora El Halcón SA de CV',
                'rfc'             => 'DEH010101AAA',
                'fiscal_address'  => 'Av. Industrial 100, Col. Centro, Chihuahua, Chih.',
                'email'           => 'contacto@halcon.com',
            ],
            [
                'customer_number' => 'CUST-002',
                'name_or_company' => 'Constructora Torres del Norte',
                'fiscal_name'     => 'Constructora Torres del Norte SA',
                'rfc'             => 'CTN880215BBB',
                'fiscal_address'  => 'Blvd. Ortiz Mena 452, Chihuahua, Chih.',
                'email'           => 'compras@torresdelnorte.mx',
            ],
            [
                'customer_number' => 'CUST-003',
                'name_or_company' => 'Ferretería Los Pinos',
                'fiscal_name'     => 'Juan Carlos López Rodríguez',
                'rfc'             => 'LORJ750320CCC',
                'fiscal_address'  => 'Calle Pinos 88, Col. Las Granjas, Chihuahua',
                'email'           => 'ferreteria.pinos@gmail.com',
            ],
        ];

        foreach ($customers as $c) {
            DB::table('customers')->insertOrIgnore($c);
        }
    }
}
