<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // 1. Tambahin fungsi Index (Buat halaman Riwayat)
    public function index()
    {
        // 1. Ambil data dari database (pake Eager Loading biar gak lemot)
        $peminjamans = \App\Models\Peminjaman::with('barang')->latest()->get();

        // 2. Kirim ke view dengan nama 'peminjamans'
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $barangs = Barang::where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_peminjam' => 'required',
            'barang_id' => 'required|exists:barangs,id', // Tambah validasi biar aman
        ]);

        DB::transaction(function () use ($request) {
            Peminjaman::create([
                'nama_peminjam' => $request->nama_peminjam,
                'barang_id' => $request->barang_id,
                'tgl_pinjam' => $request->tgl_pinjam ?? now(),
                'status' => 'Dipinjam'
            ]);

            $barang = Barang::findOrFail($request->barang_id);
            $barang->decrement('stok');
        });

        // Redirect ke riwayat biar kelihatan hasilnya
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat!');
    }

    // 2. Sesuaikan nama fungsi dengan Route (Tadi di route kita pake 'kembali')
    public function kembali($id)
    {
        $pinjam = Peminjaman::findOrFail($id);

        if ($pinjam->status == 'Kembali') {
            return redirect()->back()->with('error', 'Barang ini sudah dikembalikan.');
        }

        DB::transaction(function () use ($pinjam) {
            $pinjam->update([
                'status' => 'Kembali',
                'tgl_kembali' => now()
            ]);

            $barang = Barang::find($pinjam->barang_id);
            if ($barang) {
                $barang->increment('stok');
            }
        });

        return redirect()->route('peminjaman.index')->with('success', 'Data berhasil disimpan!');
    }
}
