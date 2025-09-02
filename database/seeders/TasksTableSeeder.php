<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\hash;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TasksTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('tasks')->insert([
            ['project_id' => 1, 'title' => 'Create wireframes', 'details' => 'UX team to produce wireframes', 'status' => 'todo', 'priority' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['project_id' => 1, 'title' => 'Setup hosting', 'details' => 'Provision server', 'status' => 'in_progress', 'priority' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['project_id' => 2, 'title' => 'API design', 'details' => 'Define endpoints', 'status' => 'todo', 'priority' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
