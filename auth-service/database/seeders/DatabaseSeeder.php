<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Membuat akun admin default untuk keperluan demo/testing.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@freelance.test'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('adminpass123'),
                'role' => 'admin',
            ]
        );
    }
}
