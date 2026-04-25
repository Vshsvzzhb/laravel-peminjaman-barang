<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barangs';

    // Sesuaikan dengan kolom di migrasi lu tadi
    protected $fillable = [
        'nama_barang',
        'stok',
        'kategori'
        // Jangan ada 'kode_barang' di sini kalau sudah dihapus di migrasi
    ];

    // Relasi ke Peminjaman (Biar bisa manggil $barang->peminjamans)
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
