<x-public-layout>
    <div class="bg-primary py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl font-extrabold text-white sm:text-4xl">
                Pantau Laporan Warga
            </h1>
            <p class="mt-4 text-xl text-blue-100">
                Transparansi tindak lanjut laporan masyarakat Banyumas
            </p>
            
            <div class="mt-8 flex justify-center">
                <form action="{{ route('laporan.publik') }}" method="GET" class="w-full max-w-2xl flex relative">
                    <input type="text" name="search" 
                           placeholder="Cari laporan (contoh: jalan rusak, banjir)..." 
                           class="w-full px-6 py-4 rounded-full text-gray-900 focus:outline-none focus:ring-4 focus:ring-blue-300 shadow-lg text-lg pl-12"
                           value="{{ request('search') }}">
                    
                    <div class="absolute top-5 left-4 text-gray-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>

                    <button type="submit" class="absolute right-2 top-2 bg-blue-600 text-white font-bold px-6 py-2 rounded-full hover:bg-blue-700 transition shadow-md">
                        Cari
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if($complaints->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($complaints as $item)
                        <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition duration-300 overflow-hidden border border-gray-100 flex flex-col h-full group">
                            
                            <a href="{{ route('laporan.show', $item->id) }}" class="block h-56 bg-gray-200 overflow-hidden relative">
                                @if($item->image)
                                    <img src="{{ asset('uploads/'.$item->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="flex items-center justify-center h-full text-gray-400 bg-gray-100">
                                        <svg class="w-16 h-16 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                                
                                <div class="absolute top-3 right-3">
                                    @php
                                        $statusStyles = match($item->status) {
                                            'pending' => 'bg-yellow-400 text-yellow-900',
                                            'process' => 'bg-blue-500 text-white',
                                            'finished' => 'bg-green-500 text-white',
                                            'rejected' => 'bg-red-500 text-white',
                                        };
                                        $statusLabel = match($item->status) {
                                            'pending' => 'Menunggu',
                                            'process' => 'Proses',
                                            'finished' => 'Selesai',
                                            'rejected' => 'Ditolak',
                                        };
                                    @endphp
                                    <span class="{{ $statusStyles }} text-xs font-bold px-3 py-1 rounded-full shadow-sm uppercase tracking-wider">
                                        {{ $statusLabel }}
                                    </span>
                                </div>

                                <div class="absolute bottom-3 left-3">
                                    <span class="bg-black/50 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full border border-white/20">
                                        {{ $item->category->name }}
                                    </span>
                                </div>
                            </a>

                            <div class="p-6 flex-grow flex flex-col">
                                <div class="text-xs text-gray-400 mb-2 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ $item->created_at->format('d M Y') }}
                                </div>

                                <a href="{{ route('laporan.show', $item->id) }}" class="block mb-3">
                                    <h3 class="font-bold text-xl text-gray-800 hover:text-blue-600 transition leading-snug">
                                        {{ Str::limit($item->title, 50) }}
                                    </h3>
                                </a>

                                <p class="text-gray-600 text-sm mb-4 line-clamp-3 flex-grow">
                                    {{ Str::limit($item->description, 100) }}
                                </p>
                                
                                <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                                    <div class="flex items-center gap-1">
                                        <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center font-bold text-gray-600">
                                            {{ substr($item->user->name, 0, 1) }}
                                        </div>
                                        <span>{{ substr($item->user->name, 0, 5) }}***</span>
                                    </div>
                                    <div class="flex items-center gap-1 text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        {{ Str::limit($item->location, 15) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-12 flex justify-center">
                    {{ $complaints->links() }}
                </div>
            @else
                <div class="text-center py-24 bg-white rounded-3xl shadow-sm border border-gray-100">
                    <div class="bg-gray-50 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">Belum ada laporan publik.</h3>
                    <p class="text-gray-500 mt-2">Jadilah yang pertama melapor!</p>
                </div>
            @endif
        </div>
    </div>
</x-public-layout>