<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\hash;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('projects')->insert([
            ['owner_id' => 1, 'name' => 'Website Redesign', 'description' => 'Corporate site redesign', 'created_at' => now(), 'updated_at' => now()],
            ['owner_id' => 2, 'name' => 'Mobile App', 'description' => 'New mobile product', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
