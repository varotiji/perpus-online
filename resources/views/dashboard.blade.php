<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Perpustakaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("Selamat datang, ") }} {{ Auth::user()->name }}!

                    <hr class="my-4">

                    @if(Auth::user()->role == 'admin')
                        <div class="mt-4 bg-blue-50 border-l-4 border-blue-500 p-4">
                            <h3 class="text-lg font-bold text-blue-700">Menu Admin</h3>
                            <div class="flex gap-4 mt-2">
                                <a href="{{ route('buku.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Kelola Buku</a>
                                <a href="#" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Kelola Anggota</a>
                            </div>
                        </div>
                    @else
                        <div class="mt-4 bg-green-50 border-l-4 border-green-500 p-4">
                            <h3 class="text-lg font-bold text-green-700">Peminjaman Buku</h3>
                            <form action="{{ route('pinjam.buku') }}" method="POST" class="mt-2 flex gap-2">
                                @csrf
                                <select name="buku_id" class="border-gray-300 rounded-md shadow-sm w-full max-w-xs">
                                    @foreach($bukus as $b)
                                        <option value="{{ $b->id }}">{{ $b->judul }} (Stok: {{ $b->stok }})</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Pinjam</button>
                            </form>

<div class="mt-8">
    <h3 class="text-lg font-bold">Buku yang Sedang Kamu Pinjam</h3>
    <table class="min-w-full mt-2 border">
        <thead>
            <tr class="bg-gray-50">
                <th class="border px-4 py-2">Judul Buku</th>
                <th class="border px-4 py-2">Tanggal Pinjam</th>
                <th class="border px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pinjamans as $p)
            <tr>
                <td class="border px-4 py-2">{{ $p->buku->judul }}</td>
                <td class="border px-4 py-2">{{ $p->tanggal_pinjam }}</td>
                <td class="border px-4 py-2">
                    <form action="{{ route('kembali.buku', $p->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded shadow">Kembalikan</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
