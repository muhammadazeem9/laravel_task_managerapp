<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\hash;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('users')->insert([
            ['name' => 'Admin', 'email' => 'admin@example.com', 'password' => Hash::make('password'), 'is_admin' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Alice', 'email' => 'alice@example.com', 'password' => Hash::make('password'), 'is_admin' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
