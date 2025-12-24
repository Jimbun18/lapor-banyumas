<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Admin - Kelola Laporan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="p-6 text-gray-900 overflow-x-auto">

    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.export') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
            <svg class="fill-current w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M13 8V2H7v6H2l8 8 8-8h-5zM0 18h20v2H0v-2z"/></svg>
            <span>Download Rekap Excel</span>
        </a>
    </div>

    <table class="w-full text-left border-collapse">
        ```
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-800 text-white">
                                <th class="p-3">Tgl</th>
                                <th class="p-3">Pelapor</th>
                                <th class="p-3">Judul & Lokasi</th>
                                <th class="p-3">Bukti Foto</th>
                                <th class="p-3">Status Saat Ini</th>
                                <th class="p-3">Ubah Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($complaints as $item)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 align-top">{{ $item->created_at->format('d/m/y') }}</td>
                                <td class="p-3 align-top">
                                    <div class="font-bold">{{ $item->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->user->email }}</div>
                                </td>
                                <td class="p-3 align-top w-1/3">
                                    <div class="font-bold">{{ $item->title }}</div>
                                    <div class="text-sm text-gray-600 mb-1">Lokasi: {{ $item->location }}</div>
                                    <div class="text-sm italic text-gray-500">"{{ Str::limit($item->description, 50) }}"</div>
                                </td>
                                <td class="p-3 align-top">
                                    @if($item->image)
                                        <a href="{{ asset('uploads/'.$item->image) }}" target="_blank">
                                            <img src="{{ asset('uploads/'.$item->image) }}" class="h-16 w-16 object-cover rounded border hover:scale-150 transition">
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">Tidak ada foto</span>
                                    @endif
                                </td>
                                <td class="p-3 align-top">
                                    @php
                                        $colors = [
                                            'pending' => 'bg-yellow-200 text-yellow-800',
                                            'process' => 'bg-blue-200 text-blue-800',
                                            'finished' => 'bg-green-200 text-green-800',
                                            'rejected' => 'bg-red-200 text-red-800',
                                        ];
                                    @endphp
                                    <span class="px-2 py-1 rounded text-xs font-bold {{ $colors[$item->status] }}">
                                        {{ strtoupper($item->status) }}
                                    </span>
                                </td>
                                <td class="p-3 align-top">
                                    <form action="{{ route('admin.update-status', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="text-sm border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500">
                                            <option value="pending" {{ $item->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="process" {{ $item->status == 'process' ? 'selected' : '' }}>Sedang Proses</option>
                                            <option value="finished" {{ $item->status == 'finished' ? 'selected' : '' }}>Selesai</option>
                                            <option value="rejected" {{ $item->status == 'rejected' ? 'selected' : '' }}>Tolak</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>