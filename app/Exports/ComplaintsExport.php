<?php

namespace App\Exports;

use App\Models\Complaint;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ComplaintsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * Mengambil data dari database
    */
    public function collection()
    {
        return Complaint::with('user', 'category')->latest()->get();
    }

    /**
     * Mengatur Judul Kolom (Header) di Excel
     */
    public function headings(): array
    {
        return [
            'ID',
            'Tanggal Lapor',
            'Nama Pelapor',
            'Kategori',
            'Judul Laporan',
            'Isi Laporan',
            'Lokasi',
            'Status',
        ];
    }

    /**
     * Mengatur Data per Baris
     */
    public function map($complaint): array
    {
        return [
            $complaint->id,
            $complaint->created_at->format('d-m-Y'),
            $complaint->user->name,
            $complaint->category->name ?? '-', // Pakai ?? '-' jaga-jaga kalau kategori dihapus
            $complaint->title,
            $complaint->description,
            $complaint->location,
            ucfirst($complaint->status),
        ];
    }
}