<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // Ambil semua setting dan jadikan array [key => value]
        // Contoh: ['site_name' => 'Lapor Banyumas', 'primary_color' => '#0000FF']
        $settings = Setting::pluck('value', 'key')->toArray();
        
        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        // 1. Validasi Input (WAJIB DITAMBAHKAN DI SINI)
        // Jika tidak ditulis di sini, data tidak akan tersimpan!
        $data = $request->validate([
            'site_name' => 'required|string|max:255',
            'hero_text' => 'nullable|string',
            'primary_color' => 'required|string',
            
            // Tambahan kolom baru (PENTING!)
            'about_us' => 'nullable|string',
            'how_to'  => 'nullable|string',
            'faq'     => 'nullable|string',
        ]);

        // 2. Simpan Data Loop
        foreach ($data as $key => $value) {
            // Gunakan updateOrCreate agar kalau belum ada dibuatkan, kalau ada diupdate
            // Pastikan $value tidak null, jika null ganti string kosong
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? ''] 
            );
        }

        return back()->with('success', 'Pengaturan website berhasil diperbarui!');
    }
}