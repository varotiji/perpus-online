<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerpustakaanController extends Controller
{
    public function indexAnggota()
    {
        $anggotas = User::where('role', 'siswa')->get();
        return view('anggota.index', compact('anggotas'));
    }

    public function peminjaman(Request $request)
    {
        $request->validate(['buku_id' => 'required|exists:bukus,id']);
        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok > 0) {
            Peminjaman::create([
                'user_id' => Auth::id(),
                'buku_id' => $buku->id,
                'tanggal_pinjam' => now(),
                'status' => 'dipinjam',
            ]);
            $buku->decrement('stok');
            return redirect()->back()->with('success', 'Berhasil pinjam!');
        }
        return redirect()->back()->with('error', 'Stok habis!');
    }

    public function pengembalian($id)
    {
        $pinjaman = Peminjaman::findOrFail($id);
        $pinjaman->update(['status' => 'dikembalikan', 'tanggal_kembali' => now()]);
        $pinjaman->buku->increment('stok');
        return redirect()->back()->with('success', 'Sudah kembali!');
    }
}
