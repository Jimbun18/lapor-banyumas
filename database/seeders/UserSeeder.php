<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Buat Akun Admin
        User::create([
            'name' => 'Admin Banyumas',
            'username' => 'admin',
            'phone' => '081234567890',
            'email' => 'admin@banyumas.go.id',
            'role' => 'admin', // Pastikan kolom role ini ada di tabel users
            'password' => Hash::make('password'), // Password default
        ]);
    }
}