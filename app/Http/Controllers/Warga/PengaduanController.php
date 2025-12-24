<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Complaint; // <--- PASTIKAN ADA INI
use Illuminate\Support\Facades\Auth; // <--- TAMBAHKAN INI

class PengaduanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'location' => 'required',
            'description' => 'required',
            'image' => 'image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads'), $imageName);
        }

        // Gunakan Auth::id() agar Intelephense tidak error
        Complaint::create([
            'user_id' => Auth::id(), 
            'category_id' => 1, 
            'title' => $request->title,
            'location' => $request->location,
            'description' => $request->description,
            'image' => $imageName,
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Laporan berhasil terkirim!');
    }

    public function index()
{
    /** @var \App\Models\User $user */
    $user = Auth::user();
    
    // Sekarang VS Code tahu $user punya method complaints()
    $complaints = $user->complaints()->latest()->get();
    
    return view('dashboard', compact('complaints'));
}
}