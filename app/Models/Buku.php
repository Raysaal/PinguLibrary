<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';
    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'isbn',
        'judul_buku',
        'id_kategori',
        'pengarang',
        'penerbit',
        'foto',
        'deskripsi',
        'tahun_terbit',
        'stok',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriBuku::class, 'id_kategori', 'id_kategori');
    }

    public function details()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_buku', 'id_buku');
    }
}
