<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use App\Models\Setting;
use App\Models\Complaint;
use Illuminate\Http\Request;
use App\Models\Comment;

class PublicController extends Controller
{
    public function index()
    {
        // Mengambil setting jika tabel setting ada, jika error database belum siap, pakai default array kosong
        try {
            $settings = Setting::pluck('value', 'key')->toArray();
        } catch (\Exception $e) {
            $settings = [];
        }

        $stats = [
            'total' => Complaint::count(),
            'proses' => Complaint::where('status', 'process')->count(),
            'selesai' => Complaint::where('status', 'finished')->count(),
        ];

        return view('welcome', compact('settings', 'stats'));
    }

    public function laporan(Request $request)
{
    // Ambil input pencarian
    $search = $request->input('search');

    // Query Laporan: Ambil yang statusnya BUKAN 'pending' (hanya yang sudah diproses/selesai/ditolak)
    // Dan urutkan dari yang terbaru
    $complaints = Complaint::with('user', 'category')
        ->where('status', '!=', 'pending') // Hanya tampilkan yang sudah direspon admin (Opsional, sesuai kebijakan)
        ->when($search, function ($query, $search) {
            return $query->where('title', 'like', "%{$search}%")
                         ->orWhere('description', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(6); // Tampilkan 6 per halaman

    return view('public.laporan', compact('complaints'));
}
public function tentang()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('public.tentang', compact('settings'));
    }

    public function cara()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('public.cara', compact('settings'));
    }

    public function faq()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('public.faq', compact('settings'));
    }
    public function show($id)
{
    // Ambil laporan berdasarkan ID, sertakan user, kategori, dan komentar+user yg komen
    $complaint = Complaint::with(['user', 'category', 'comments.user'])->findOrFail($id);

    return view('public.detail', compact('complaint'));
}

public function storeComment(Request $request, $id)
{
    $request->validate(['content' => 'required']);

    Comment::create([
        'complaint_id' => $id,
        'user_id' => auth()->id(), // Ambil ID user yang sedang login
        'content' => $request->content,
    ]);

    return back()->with('success', 'Komentar terkirim!');
}
}