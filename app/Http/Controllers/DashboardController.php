<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman; // Pastiin model ini di-import
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total stok dari semua barang
        $totalStok = Barang::sum('stok');

        // Hitung berapa transaksi yang statusnya masih 'dipinjam'
        $totalDipinjam = Peminjaman::where('status', 'dipinjam')->count();

        // Ambil 5 transaksi terbaru buat ditampilin di tabel dashboard
        $transaksiTerakhir = Peminjaman::with('barang')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact('totalStok', 'totalDipinjam', 'transaksiTerakhir'));
    }
}
