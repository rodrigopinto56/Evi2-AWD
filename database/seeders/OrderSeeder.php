<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $orders = [
            // Delivered order (oldest)
            [
                'invoice_number'    => 'FAC-2024-001',
                'customer_id'       => 1,
                'created_by_user_id'=> 2,
                'order_datetime'    => $now->copy()->subDays(20),
                'delivery_address'  => 'Av. Industrial 100, Chihuahua',
                'notes'             => 'Entrega urgente',
                'status'            => 'DELIVERED',
                'created_at'        => $now->copy()->subDays(20),
                'updated_at'        => $now->copy()->subDays(15),
            ],
            // In-route order
            [
                'invoice_number'    => 'FAC-2024-002',
                'customer_id'       => 2,
                'created_by_user_id'=> 2,
                'order_datetime'    => $now->copy()->subDays(5),
                'delivery_address'  => 'Blvd. Ortiz Mena 452, Chihuahua',
                'notes'             => null,
                'status'            => 'IN_ROUTE',
                'created_at'        => $now->copy()->subDays(5),
                'updated_at'        => $now->copy()->subDays(1),
            ],
            // In process
            [
                'invoice_number'    => 'FAC-2024-003',
                'customer_id'       => 3,
                'created_by_user_id'=> 2,
                'order_datetime'    => $now->copy()->subDays(2),
                'delivery_address'  => 'Calle Pinos 88, Chihuahua',
                'notes'             => 'Llamar antes de entregar',
                'status'            => 'IN_PROCESS',
                'created_at'        => $now->copy()->subDays(2),
                'updated_at'        => $now->copy()->subDay(),
            ],
            // New ordered
            [
                'invoice_number'    => 'FAC-2024-004',
                'customer_id'       => 1,
                'created_by_user_id'=> 2,
                'order_datetime'    => $now,
                'delivery_address'  => 'Av. Industrial 100, Chihuahua',
                'notes'             => 'Pedido nuevo',
                'status'            => 'ORDERED',
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            // Logically deleted (archived)
            [
                'invoice_number'    => 'FAC-2024-000',
                'customer_id'       => 2,
                'created_by_user_id'=> 2,
                'order_datetime'    => $now->copy()->subDays(30),
                'delivery_address'  => 'Cancelado',
                'notes'             => 'Pedido cancelado por cliente',
                'status'            => 'CANCELED',
                'deleted_at'        => $now->copy()->subDays(25),
                'created_at'        => $now->copy()->subDays(30),
                'updated_at'        => $now->copy()->subDays(25),
            ],
        ];

        foreach ($orders as $o) {
            DB::table('orders')->insertOrIgnore($o);
        }

        // Add evidence for the delivered order (id=1)
        DB::table('order_evidences')->insertOrIgnore([
            [
                'order_id'            => 1,
                'uploaded_by_user_id' => 5,
                'type'                => 'LOADED_UNIT',
                'photo_url'           => 'evidences/loaded_unit_fac2024001.jpg',
                'uploaded_at'         => $now->copy()->subDays(16),
            ],
            [
                'order_id'            => 1,
                'uploaded_by_user_id' => 5,
                'type'                => 'DELIVERY_EVIDENCE',
                'photo_url'           => 'evidences/delivery_fac2024001.jpg',
                'uploaded_at'         => $now->copy()->subDays(15),
            ],
        ]);

        // Status history for delivered order
        DB::table('order_status_histories')->insertOrIgnore([
            ['order_id'=>1,'changed_by_user_id'=>4,'old_status'=>'ORDERED',    'new_status'=>'IN_PROCESS','changed_at'=>$now->copy()->subDays(19)],
            ['order_id'=>1,'changed_by_user_id'=>5,'old_status'=>'IN_PROCESS', 'new_status'=>'IN_ROUTE',  'changed_at'=>$now->copy()->subDays(17)],
            ['order_id'=>1,'changed_by_user_id'=>5,'old_status'=>'IN_ROUTE',   'new_status'=>'DELIVERED', 'changed_at'=>$now->copy()->subDays(15)],
        ]);

        // Status history for in-route order
        DB::table('order_status_histories')->insertOrIgnore([
            ['order_id'=>2,'changed_by_user_id'=>4,'old_status'=>'ORDERED',   'new_status'=>'IN_PROCESS','changed_at'=>$now->copy()->subDays(4)],
            ['order_id'=>2,'changed_by_user_id'=>5,'old_status'=>'IN_PROCESS','new_status'=>'IN_ROUTE',  'changed_at'=>$now->copy()->subDays(1)],
        ]);
    }
}
