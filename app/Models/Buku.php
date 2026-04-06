<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pinjam;

class Buku extends Model
{
    protected $fillable = [
    'judul_buku', 
    'isbn', 
    'kategori', 
    'penerbit', 
    'stok', 
    'tersedia', // Tambahkan ini
    'ringkasan', 
    'nomor_rak',
    'image', // Jika ada
    'nama_penulis',
    'tanggal_terbit'
];
    public function pinjams()
    {
        return $this->hasMany(Pinjam::class);
    }

    
}
