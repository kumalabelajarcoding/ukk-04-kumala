<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = [
        'kode_buku', 'judul', 'pengarang', 'penerbit',
        'tahun_terbit', 'kategori', 'stok', 'stok_tersedia',
        'deskripsi', 'cover',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
