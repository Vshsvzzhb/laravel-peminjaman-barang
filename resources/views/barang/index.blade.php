@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Data Stok Barang</strong>
        <button class="btn btn-primary btn-sm" data-coreui-toggle="modal" data-coreui-target="#modalTambah">Tambah Barang</button>
    </div>
    <div class="card-body">
        <table class="table table-striped border">
            <thead>
                <tr>
                    <th>No</th> 
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barangs as $key => $b)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>{{ $b->stok }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-warning btn-sm text-white" data-coreui-toggle="modal" data-coreui-target="#modalEdit{{ $b->id }}">Edit</button>
                            <button class="btn btn-info btn-sm text-white" data-coreui-toggle="modal" data-coreui-target="#modalKurang{{ $b->id }}">-</button>
                            <form action="{{ route('barang.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus barang ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm text-white">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>

                {{-- Modal Edit --}}
                <div class="modal fade" id="modalEdit{{ $b->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('barang.update', $b->id) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-header"><h5>Edit Barang</h5></div>
                                <div class="modal-body">
                                    <label>Nama Barang</label>
                                    <input type="text" name="nama_barang" class="form-control mb-2" value="{{ $b->nama_barang }}" required>
                                    <label>Stok</label>
                                    <input type="number" name="stok" class="form-control" value="{{ $b->stok }}" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Modal Kurangi Stok --}}
                <div class="modal fade" id="modalKurang{{ $b->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <form action="{{ route('barang.kurangi', $b->id) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-header"><h5>Kurangi Stok</h5></div>
                                <div class="modal-body">
                                    <label>Jumlah Kurangi:</label>
                                    <input type="number" name="jumlah" class="form-control" min="1" max="{{ $b->stok }}" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-danger text-white">Kurangi</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('barang.store') }}" method="POST">
                @csrf
                <div class="modal-header"><h5>Tambah Barang</h5></div>
                <div class="modal-body">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control mb-2" placeholder="Nama Barang" required>
                    <label>Stok Awal</label>
                    <input type="number" name="stok" class="form-control" placeholder="0" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection