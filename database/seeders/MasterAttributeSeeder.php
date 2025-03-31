<?php

namespace Database\Seeders;

use App\Models\MasterAttribute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterAttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Color','slug'=>'color','created_by'=>1,'created_at'=>date('Y-m-d H:i:s')],
            ['name' => 'Size','slug'=>'size','created_by'=>1,'created_at'=>date('Y-m-d H:i:s')],
            ['name' => 'Material','slug'=>'material','created_by'=>1,'created_at'=>date('Y-m-d H:i:s')],
            ['name' => 'Storage','slug'=>'storage','created_by'=>1,'created_at'=>date('Y-m-d H:i:s')],
            ['name' => 'Memory','slug'=>'memory','created_by'=>1,'created_at'=>date('Y-m-d H:i:s')],
        ];

        MasterAttribute::insert($roles);
    }
}
