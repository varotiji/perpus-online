<?php

use App\Http\Controllers\PerpustakaanController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () { return view('welcome'); });

// Logika Dashboard tunggal (biar gak bentrok)
Route::get('/dashboard', function () {
    $bukus = Buku::where('stok', '>', 0)->get();
    $pinjamans = Peminjaman::where('user_id', Auth::id())
                ->where('status', 'dipinjam')
                ->get();
    return view('dashboard', compact('bukus', 'pinjamans'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/pinjam', [PerpustakaanController::class, 'peminjaman'])->name('pinjam.buku');
    Route::post('/kembali/{id}', [PerpustakaanController::class, 'pengembalian'])->name('kembali.buku');

    Route::resource('buku', BukuController::class);
    Route::get('/anggota', [PerpustakaanController::class, 'indexAnggota'])->name('anggota.index');
});

require __DIR__.'/auth.php';
