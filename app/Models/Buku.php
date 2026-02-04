<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $fillable = ['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok'];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
