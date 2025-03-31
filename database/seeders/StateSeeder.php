<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = database_path('dump_data/states.json');

        // Read and decode the JSON file
        $states = json_decode(File::get($jsonPath), true);
        $states = array_map(function ($state) {
            return array_merge($state, [
                'created_by' => 1,
                'created_at' => date('Y-m-d h:i:s'),
            ]);
        }, $states);

        DB::table('states')->insert($states);
    }
}
