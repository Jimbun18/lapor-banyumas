<x-public-layout>
    <div class="max-w-7xl mx-auto py-12 px-4">
        <h1 class="text-3xl font-bold text-blue-600 mb-6">Tentang Website</h1>
        <div class="bg-white p-8 rounded shadow text-gray-700 leading-relaxed whitespace-pre-line">
            {{ $settings['about_us'] ?? 'Belum ada informasi.' }}
        </div>
    </div>
</x-public-layout>