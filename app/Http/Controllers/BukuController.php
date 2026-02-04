<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Menampilkan daftar buku (Read)
     */
    public function index()
    {
        $bukus = Buku::all(); // Mengambil semua data buku
        return view('buku.index', compact('bukus'));
    }

    /**
     * Menampilkan form tambah buku
     */
    public function create()
    {
        return view('buku.create');
    }

    /**
     * Menyimpan data buku baru (Create)
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        Buku::create($request->all()); // Simpan ke database [cite: 91, 105]

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail buku (Opsional)
     */
    public function show(string $id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.show', compact('buku'));
    }

    /**
     * Menampilkan form edit buku
     */
    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    /**
     * Memperbarui data buku (Update)
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'stok' => 'required|numeric',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->all()); // Update data [cite: 105, 106]

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diupdate!');
    }

    /**
     * Menghapus buku (Delete)
     */
    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete(); // Hapus data dari database

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }
}
