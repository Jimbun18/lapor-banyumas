<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
        ['key' => 'site_name', 'value' => 'Lapor Banyumas'],
        ['key' => 'site_logo', 'value' => 'logo.png'],
        ['key' => 'primary_color', 'value' => '#2563eb'], // Biru
        ['key' => 'hero_text', 'value' => 'Suarakan Aspirasi Anda untuk Banyumas Lebih Baik'],
        ['key' => 'about_us', 'value' => 'Website ini adalah sarana pengaduan masyarakat...'],
    ];

    foreach ($settings as $setting) {
        \App\Models\Setting::create($setting);
    }
    }
}
