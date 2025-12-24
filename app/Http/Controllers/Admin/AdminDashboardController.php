<?php

namespace App\Http\Controllers\Admin;


use App\Exports\ComplaintsExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Ambil semua laporan + data user pengirimnya
        $complaints = Complaint::with('user')->latest()->get();
        return view('admin.dashboard', compact('complaints'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,process,finished,rejected'
        ]);

        $complaint = Complaint::findOrFail($id);
        
        $complaint->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui!');
    }
    public function export()
    {
        // Download file bernama 'laporan-pengaduan.xlsx'
        return Excel::download(new ComplaintsExport, 'laporan-pengaduan.xlsx');
    }
}