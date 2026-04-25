@extends('layouts.admin') @section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header"><strong>Riwayat Peminjaman</strong></div>
        <div class="card-body">
            <table class="table table-striped border">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Barang</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjamans as $p)
                    <tr>
                        <td>{{ $p->nama_peminjam }}</td>
                        <td>{{ $p->barang->nama_barang ?? 'Barang Hilang' }}</td>
                        <td>
                            @if($p->status == 'Dipinjam')
                                <span class="badge bg-warning text-dark">Sedang Dipinjam</span>
                            @else
                                <span class="badge bg-success">Sudah Kembali</span>
                            @endif
                        </td>
                        <td>
                            @if($p->status == 'Dipinjam')
                                <form action="{{ route('peminjaman.kembali', $p->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-success text-white" onclick="return confirm('Yakin barang sudah diterima kembali?')">
                                        Kembalikan
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-sm btn-secondary" disabled>Selesai</button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection