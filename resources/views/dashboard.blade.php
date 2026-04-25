@extends('layouts.admin')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card text-white bg-primary py-2 shadow border-0">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <div class="fs-4 fw-semibold">{{ $totalBarang ?? 0 }}</div>
                    <div>Total Stok Barang</div>
                </div>
                <svg class="nav-icon" style="width:30px; height:30px; opacity:.5">
                    <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-storage') }}"></use>
                </svg>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card text-white bg-warning py-2 shadow border-0">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <div class="fs-4 fw-semibold">{{ $totalDipinjam ?? 0 }}</div>
                    <div>Sedang Dipinjam</div>
                </div>
                <svg class="nav-icon" style="width:30px; height:30px; opacity:.5">
                    <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-cart') }}"></use>
                </svg>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4 shadow-sm border-0">
    <div class="card-header bg-white fw-bold">Daftar Peminjaman Terakhir</div>
    <div class="card-body">
        <table class="table table-hover border">
            <thead class="table-light">
                <tr>
                    <th>Peminjam</th>
                    <th>Barang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
    @forelse($transaksiTerakhir as $t)
    <tr>
        <td>{{ $t->nama_peminjam }}</td>
        <td>{{ $t->barang->nama_barang }}</td>
        <td>
            @if($t->status == 'dipinjam')
                <span class="badge bg-warning">Sedang Dipinjam</span>
            @else
                <span class="badge bg-success">Sudah Kembali</span>
            @endif
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="3" class="text-center">Belum ada data transaksi.</td>
    </tr>
    @endforelse
</tbody>
        </table>
    </div>
</div>
@endsection