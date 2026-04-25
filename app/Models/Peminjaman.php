<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    use HasFactory;

    // GANTI INI: samain sama nama yang muncul di log "Running migrations" tadi
    protected $table = 'peminjamans';

    protected $fillable = [
        'nama_peminjam',
        'barang_id',
        'tgl_pinjam', // Pastikan nama kolom di Factory & Migration juga sama (tgl_pinjam atau tanggal_pinjam)
        'tgl_kembali',
        'status'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
