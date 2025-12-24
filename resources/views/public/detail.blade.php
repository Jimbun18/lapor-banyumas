<x-public-layout>
    <div class="bg-primary py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white">
            <a href="{{ route('laporan.publik') }}" class="text-blue-100 hover:text-white mb-4 inline-flex items-center text-sm font-bold">
                &larr; Kembali ke Daftar Laporan
            </a>
            <h1 class="text-3xl md:text-4xl font-extrabold mt-2">Detail Pengaduan</h1>
            <p class="opacity-80 mt-2">Pantau perkembangan tindak lanjut laporan ini.</p>
        </div>
    </div>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 space-y-8">
                    
                    <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100">
                        @if($complaint->image)
                            <div class="relative h-96 w-full bg-gray-200">
                                <img src="{{ asset('uploads/'.$complaint->image) }}" class="w-full h-full object-cover">
                            </div>
                        @endif

                        <div class="p-8">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <span class="inline-block bg-blue-50 text-blue-600 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide border border-blue-100">
                                        {{ $complaint->category->name }}
                                    </span>
                                    <h2 class="text-2xl font-bold text-gray-900 mt-3 leading-tight">{{ $complaint->title }}</h2>
                                </div>
                                
                                @php
                                    $statusClass = match($complaint->status) {
                                        'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                        'process' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        'finished' => 'bg-green-100 text-green-800 border-green-200',
                                        'rejected' => 'bg-red-100 text-red-800 border-red-200',
                                    };
                                    $statusLabel = match($complaint->status) {
                                        'pending' => 'Menunggu Verifikasi',
                                        'process' => 'Sedang Ditindaklanjuti',
                                        'finished' => 'Selesai Dikerjakan',
                                        'rejected' => 'Laporan Ditolak',
                                    };
                                @endphp
                                <div class="{{ $statusClass }} px-4 py-2 rounded-lg font-bold text-sm border shadow-sm text-center">
                                    {{ $statusLabel }}
                                </div>
                            </div>

                            <div class="prose max-w-none text-gray-700 leading-relaxed">
                                <p class="text-lg">{{ $complaint->description }}</p>
                            </div>

                            <div class="mt-8 pt-6 border-t flex flex-col sm:flex-row sm:items-center text-sm text-gray-500 gap-4">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    Lokasi: <span class="font-semibold text-gray-700 ml-1">{{ $complaint->location }}</span>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    Dilaporkan: <span class="font-semibold text-gray-700 ml-1">{{ $complaint->created_at->format('d F Y, H:i') }} WIB</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white shadow-lg rounded-2xl border border-gray-100 p-8">
                        <h3 class="text-xl font-bold mb-6 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                            Diskusi & Tanggapan ({{ $complaint->comments->count() }})
                        </h3>

                        <div class="space-y-6 mb-8">
                            @forelse($complaint->comments as $comment)
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center font-bold text-gray-600 border">
                                            {{ substr($comment->user->name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div class="bg-gray-50 rounded-xl p-4 flex-grow border border-gray-100">
                                        <div class="flex justify-between items-center mb-2">
                                            <span class="font-bold text-gray-900">{{ $comment->user->name }}</span>
                                            <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-gray-700">{{ $comment->content }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-6 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                                    <p class="text-gray-500">Belum ada tanggapan. Jadilah yang pertama berkomentar!</p>
                                </div>
                            @endforelse
                        </div>

                        @auth
                            <form action="{{ route('laporan.comment', $complaint->id) }}" method="POST">
                                @csrf
                                <div class="relative">
                                    <textarea name="content" rows="3" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition p-4" placeholder="Tulis dukungan atau pertanyaan Anda di sini..." required></textarea>
                                    <button type="submit" class="absolute bottom-3 right-3 bg-primary text-white px-4 py-1.5 rounded-lg text-sm font-bold shadow hover:bg-primary-dark transition">
                                        Kirim
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 text-center">
                                <p class="text-blue-800 text-sm">
                                    Ingin ikut berdiskusi? 
                                    <a href="{{ route('login') }}" class="font-bold underline hover:text-blue-600">Masuk</a> atau 
                                    <a href="{{ route('register') }}" class="font-bold underline hover:text-blue-600">Daftar</a> terlebih dahulu.
                                </p>
                            </div>
                        @endauth
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white shadow-lg rounded-2xl border border-gray-100 p-6 sticky top-24">
                        <h4 class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-4">Informasi Pelapor</h4>
                        <div class="flex items-center gap-4 mb-6">
                            <div class="h-12 w-12 rounded-full bg-gradient-to-tr from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-xl shadow-md">
                                {{ substr($complaint->user->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="font-bold text-gray-900 text-lg">{{ $complaint->user->name }}</div>
                                <div class="text-sm text-gray-500">Warga Banyumas</div>
                            </div>
                        </div>
                        
                        <div class="border-t pt-4">
                            <p class="text-xs text-gray-400 mb-2">Bagikan laporan ini:</p>
                            <div class="flex gap-2">
                                <button class="flex-1 bg-blue-600 text-white text-xs font-bold py-2 rounded hover:bg-blue-700">Facebook</button>
                                <button class="flex-1 bg-green-500 text-white text-xs font-bold py-2 rounded hover:bg-green-600">WhatsApp</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-public-layout>