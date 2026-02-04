<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Data Buku') }}
            </h2>
            @if(Auth::user()->role == 'admin')
                <a href="{{ route('buku.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    + Tambah Buku
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto border-collapse border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2">No</th>
                                <th class="border px-4 py-2 text-left">Judul</th>
                                <th class="border px-4 py-2 text-left">Penulis</th>
                                <th class="border px-4 py-2 text-left">Penerbit</th>
                                <th class="border px-4 py-2">Tahun</th>
                                <th class="border px-4 py-2">Stok</th>
                                @if(Auth::user()->role == 'admin')
                                    <th class="border px-4 py-2">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bukus as $key => $buku)
                                <tr>
                                    <td class="border px-4 py-2 text-center">{{ $key + 1 }}</td>
                                    <td class="border px-4 py-2">{{ $buku->judul }}</td>
                                    <td class="border px-4 py-2">{{ $buku->penulis }}</td>
                                    <td class="border px-4 py-2">{{ $buku->penerbit }}</td>
                                    <td class="border px-4 py-2 text-center">{{ $buku->tahun_terbit }}</td>
                                    <td class="border px-4 py-2 text-center">
                                        <span class="px-2 py-1 rounded {{ $buku->stok > 0 ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                            {{ $buku->stok }}
                                        </span>
                                    </td>
                                    @if(Auth::user()->role == 'admin')
                                        <td class="border px-4 py-2 text-center">
                                            <div class="flex justify-center gap-2">
                                                <a href="{{ route('buku.edit', $buku->id) }}" class="text-yellow-600 hover:text-yellow-900">Edit</a>
                                                <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" onsubmit="return confirm('Yakin hapus buku ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="border px-4 py-2 text-center text-gray-500">Belum ada data buku.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
