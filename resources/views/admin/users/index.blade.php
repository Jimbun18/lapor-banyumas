<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Pengguna (Warga)
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 border-b">
                            <th class="p-3">Nama & Username</th>
                            <th class="p-3">Email & No HP</th>
                            <th class="p-3">Bergabung</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">
                                <div class="font-bold">{{ $user->name }}</div>
                                <div class="text-xs text-gray-500">@ {{ $user->username }}</div>
                            </td>
                            <td class="p-3">
                                <div>{{ $user->email }}</div>
                                <div class="text-xs text-gray-500">{{ $user->phone }}</div>
                            </td>
                            <td class="p-3 text-sm">
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                            <td class="p-3">
                                @if($user->is_active)
                                    <span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded">Aktif</span>
                                @else
                                    <span class="bg-red-100 text-red-800 text-xs font-bold px-2 py-1 rounded">Diblokir</span>
                                @endif
                            </td>
                            <td class="p-3">
                                <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    @if($user->is_active)
                                        <button class="text-red-600 hover:text-red-900 text-sm font-bold border border-red-600 px-3 py-1 rounded hover:bg-red-50">
                                            Blokir Akun
                                        </button>
                                    @else
                                        <button class="text-green-600 hover:text-green-900 text-sm font-bold border border-green-600 px-3 py-1 rounded hover:bg-green-50">
                                            Aktifkan Kembali
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>