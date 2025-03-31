<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommonSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'sms_url' => 'http://164.52.205.46:6005/api/v2/SendSMS',
            'sms_sender_id' => 'MSTORM',
            'sms_api_key' => 'm8eg71Z/gj6q1ULjOhmAi1tnUvFfzGSKWY/SXC9rCJI=',
            'sms_client_id' => '5634dbf0-62ac-4d6d-96b9-09f254b7a77e',
            'delivery_charges' => 40,
            'gst_per' => 18,
        ];

        DB::table('common_settings')->insert($data);
    }
}
