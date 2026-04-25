@extends('layouts.admin')
@section('content')
<div class="card col-md-6">
    <div class="card-header"><strong>Input Peminjaman Baru</strong></div>
    <form action="{{ route('peminjaman.store') }}" method="POST" class="card-body">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Peminjam</label>
            <input type="text" name="nama_peminjam" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Pilih Barang</label>
            <select name="barang_id" class="form-select" required>
                @foreach($barangs as $b)
                    <option value="{{ $b->id }}">{{ $b->nama_barang }} (Stok: {{ $b->stok }})</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" class="form-control" value="{{ date('Y-m-d') }}">
        </div>
        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
    </form>
</div>
@endsection