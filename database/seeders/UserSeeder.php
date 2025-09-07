<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
DB::table('users')->insert([
    [
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Escritor',
        'email' => 'escritor@example.com',
        'password' => Hash::make('escritor123'),
        'role' => 'escritor',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Visitante',
        'email' => 'visitante@example.com',
        'password' => Hash::make('visitante123'),
        'role' => 'visitante',
        'created_at' => now(),
        'updated_at' => now(),
    ],
]);

    }
}
