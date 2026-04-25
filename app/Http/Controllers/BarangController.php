<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Menampilkan daftar semua barang.
     */
    public function index()
    {
        $barangs = Barang::all();
        return view('barang.index', compact('barangs'));
    }

    /**
     * Menyimpan data barang baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'stok' => 'required|numeric',
        ]);

        // Ini bakal nyimpen cuma nama_barang & stok sesuai $fillable di Model
        \App\Models\Barang::create([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
        ]);

        return redirect()->back()->with('success', 'Barang berhasil ditambah!');
    }

    /**
     * Mengupdate data barang (nama atau stok manual).
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok' => 'required|numeric|min:0',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
        ]);

        return redirect()->back()->with('success', 'Data barang berhasil diupdate!');
    }

    /**
     * Menghapus barang dari database.
     */
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->back()->with('success', 'Barang berhasil dihapus!');
    }

    /**
     * Fungsi khusus untuk menambah stok secara cepat (+1).
     */
    public function tambahStok($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->increment('stok');

        return redirect()->back()->with('success', 'Stok berhasil ditambah!');
    }

    /**
     * Fungsi khusus untuk mengurangi stok secara cepat (via tombol kurangi).
     */
    public function kurangiStok(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        // Ambil jumlah pengurangan dari input, defaultnya 1 kalau tidak diisi
        $jumlah = $request->input('jumlah', 1);

        // Validasi: stok tidak boleh kurang dari jumlah yang diminta
        if ($barang->stok < $jumlah) {
            return redirect()->back()->with('error', 'Gagal! Stok tidak mencukupi untuk dikurangi.');
        }

        $barang->decrement('stok', $jumlah);
        return redirect()->back()->with('success', 'Stok berhasil dikurangi!');
    }
}
