<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesTableSeeder::class);
        $this->call(MasterAttributeSeeder::class);
        $this->call(StateSeeder::class);
        $this->call(CommonSettingSeeder::class);
        $this->call(SMSTemplateSeeder::class);
        $this->call(OrderStatusSeeder::class);
        User::create([
            'role_id' => 1,
            'first_name' => 'Super',
            'last_name' => 'Admin',
            'code' => 'SA0001',
            'mobile_no' => '',
            'email' => 'admin@admin.com',
            'password' => Hash::make('12345'),
        ]);
    }
}
