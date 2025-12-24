<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    // Membuat Kategori ID 1 (Wajib ada karena Controller mengarah ke sini)
    \App\Models\Category::create([
        'name' => 'Infrastruktur',
        'description' => 'Jalan rusak, jembatan putus, lampu jalan mati, dll.'
    ]);

    // Kategori tambahan lainnya
    \App\Models\Category::create([
        'name' => 'Pelayanan Publik',
        'description' => 'Layanan KTP, Kartu Keluarga, izin usaha, dll.'
    ]);

    \App\Models\Category::create([
        'name' => 'Keamanan & Ketertiban',
        'description' => 'Gangguan keamanan, perjudian, miras, dll.'
    ]);
}
}
