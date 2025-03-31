<?php

namespace Database\Seeders;

use App\Models\OrderStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'status_name' => 'Awaiting Payment',
                'status_code' => 'APT',
                'created_at' => date('Y-m-d h:i:s'),
            ],
            [
                'status_name' => 'Failed',
                'status_code' => 'FLD',
                'created_at' => date('Y-m-d h:i:s'),
            ],
            [
                'status_name' => 'Confirm',
                'status_code' => 'CNF',
                'created_at' => date('Y-m-d h:i:s'),
            ],
            [
                'status_name' => 'Cancelled',
                'status_code' => 'OCL',
                'created_at' => date('Y-m-d h:i:s'),
            ],
            [
                'status_name' => 'Shipped',
                'status_code' => 'SHP',
                'created_at' => date('Y-m-d h:i:s'),
            ],
            [
                'status_name' => 'Out for Delivery',
                'status_code' => 'OFD',
                'created_at' => date('Y-m-d h:i:s'),
            ],
            [
                'status_name' => 'Delivered',
                'status_code' => 'ODL',
                'created_at' => date('Y-m-d h:i:s'),
            ]
        ];

        OrderStatus::insert($data);
    }
}
