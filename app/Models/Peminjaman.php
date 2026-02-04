<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    // Paksa nama tabel agar sesuai dengan database [cite: 91]
    protected $table = 'peminjamans';

    protected $fillable = ['user_id', 'buku_id', 'tanggal_pinjam', 'tanggal_kembali', 'status'];

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}
