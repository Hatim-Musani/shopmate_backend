<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SMSTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'is_unicode' => false,
            'is_flash' => false,
            'template_type' => 'login_otp',
            'template_body' => 'Hi $otp is your OTP to login on ShopMate.Do not share this OTP with anyone.\nTeam ShopMate',
            'template_name' => 'Customer Verfication SMS',
        ];

        DB::table('sms_templates')->insert($data);
    }
}
