<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengaturan Website (CMS)
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label class="block font-bold text-gray-700 mb-2">Nama Website</label>
                        <input type="text" name="site_name" 
                               value="{{ $settings['site_name'] ?? 'Lapor Banyumas' }}" 
                               class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-sm text-gray-500 mt-1">Akan muncul di header dan footer.</p>
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold text-gray-700 mb-2">Teks Slogan (Halaman Depan)</label>
                        <textarea name="hero_text" rows="3"
                                  class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ $settings['hero_text'] ?? 'Sampaikan laporan Anda langsung kepada pemerintah daerah Banyumas' }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold text-gray-700 mb-2">Warna Utama Website</label>
                        <div class="flex items-center gap-4">
                            <input type="color" name="primary_color" 
                                   value="{{ $settings['primary_color'] ?? '#2563eb' }}" 
                                   class="h-10 w-20 p-1 border rounded cursor-pointer">
                            <span class="text-gray-500 text-sm">Klik kotak warna untuk mengganti.</span>
                        </div>
                    </div>
                    <hr class="my-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Konten Halaman Publik</h3>

                    <div class="mb-6">
                        <label class="block font-bold text-gray-700 mb-2">Tentang Website </label>
                        <textarea name="about_us" rows="5"
                                  class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ $settings['about_us'] ?? '' }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold text-gray-700 mb-2">Cara Melapor </label>
                        <textarea name="how_to" rows="5" placeholder="Contoh: 1. Daftar akun... 2. Klik Buat Pengaduan..."
                                  class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ $settings['how_to'] ?? '' }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold text-gray-700 mb-2">FAQ / Pertanyaan Umum </label>
                        <textarea name="faq" rows="5" placeholder="Tanya: ... Jawab: ..."
                                  class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ $settings['faq'] ?? '' }}</textarea>
                    </div>

                    <hr class="my-6">

                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold shadow hover:bg-blue-700 transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>