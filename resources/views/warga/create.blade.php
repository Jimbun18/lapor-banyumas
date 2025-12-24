<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Pengaduan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Buat Pengaduan Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 shadow-sm sm:rounded-lg">
                <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block font-bold text-gray-700 mb-2">Judul Laporan</label>
                        <input type="text" name="title" class="w-full border-gray-300 rounded-lg" placeholder="Contoh: Jalan berlubang di Jl. Sudirman" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold text-gray-700 mb-2">Kategori Pengaduan</label>
                        <select name="category_id" class="w-full border-gray-300 rounded-lg" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold text-gray-700 mb-2">Lokasi Kejadian</label>
                        <input type="text" name="location" class="w-full border-gray-300 rounded-lg" placeholder="Sebutkan kecamatan/desa" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold text-gray-700 mb-2">Deskripsi Lengkap</label>
                        <textarea name="description" rows="5" class="w-full border-gray-300 rounded-lg" placeholder="Ceritakan detail masalahnya..." required></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold text-gray-700 mb-2">Foto Bukti</label>
                        <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700 transition">
                            Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>