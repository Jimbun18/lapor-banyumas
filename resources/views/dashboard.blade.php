<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Warga') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6 flex justify-end">
                <a href="{{ route('pengaduan.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                    + Buat Pengaduan Baru
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Riwayat Laporan Saya</h3>
                    
                    @if($complaints->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-100 border-b">
                                        <th class="p-3">Tanggal</th>
                                        <th class="p-3">Judul</th>
                                        <th class="p-3">Lokasi</th>
                                        <th class="p-3">Status</th>
                                        <th class="p-3">Foto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($complaints as $item)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="p-3 text-sm">{{ $item->created_at->format('d M Y') }}</td>
                                        <td class="p-3 font-medium">{{ $item->title }}</td>
                                        <td class="p-3 text-sm text-gray-500">{{ $item->location }}</td>
                                        <td class="p-3">
                                            @php
                                                $statusColor = match($item->status) {
                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                    'process' => 'bg-blue-100 text-blue-800',
                                                    'finished' => 'bg-green-100 text-green-800',
                                                    'rejected' => 'bg-red-100 text-red-800',
                                                    default => 'bg-gray-100 text-gray-800',
                                                };
                                                $statusLabel = match($item->status) {
                                                    'pending' => 'Menunggu',
                                                    'process' => 'Sedang Proses',
                                                    'finished' => 'Selesai',
                                                    'rejected' => 'Ditolak',
                                                    default => '-',
                                                };
                                            @endphp
                                            <span class="px-2 py-1 rounded-full text-xs font-bold {{ $statusColor }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                        <td class="p-3">
                                            @if($item->image)
                                                <a href="{{ asset('uploads/'.$item->image) }}" target="_blank" class="text-blue-500 underline text-sm">Lihat Foto</a>
                                            @else
                                                <span class="text-gray-400 text-sm">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-10">
                            <p class="text-gray-500">Anda belum memiliki riwayat pengaduan.</p>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>