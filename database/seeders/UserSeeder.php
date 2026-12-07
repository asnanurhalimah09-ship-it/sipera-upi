<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun pengelola ruangan (admin)
        User::create([
            'name' => 'Admin SIPERA',
            'email' => 'admin@sipera.test',
            'password' => 'password', // otomatis di-hash oleh cast 'hashed' pada Model User
            'role' => 'admin',
        ]);
        
        // Akun peminjam (user biasa)
        User::create([
            'name' => 'Budi Peminjam',
            'email' => 'user@sipera.test',
            'password' => 'password',
            'role' => 'user',
        ]);
    }
}