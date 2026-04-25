@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header text-white bg-dark"><strong>Riwayat Pengembalian Barang</strong></div>
    <div class="card-body">
        <table class="table table-hover border">
            <thead>
                <tr>
                    <th>Nama Peminjam</th>
                    <th>Nama Barang</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayat as $r)
                <tr>
                    <td>{{ $r->nama_peminjam }}</td>
                    <td>{{ $r->barang->nama_barang }}</td>
                    <td>{{ $r->tgl_pinjam }}</td>
                    <td>{{ $r->tgl_kembali }}</td>
                    <td><span class="badge bg-secondary">Selesai</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection