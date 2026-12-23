@extends('layout.app')
@section('judul', 'Master Menu - Tibal Garden')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Kelola Master Menu & Stok Porsi</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Form Tambah Menu -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tambah Menu Baru</h6>
        </div>
        <div class="card-body">
            <form action="/produk/simpan" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-3 form-group">
                        <label>Nama Menu</label>
                        <input type="text" name="nama_produk" class="form-control" required>
                    </div>
                    <div class="col-md-3 form-group">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control">
                            <option value="Coffee">Coffee</option>
                            <option value="Non-Coffee">Non-Coffee</option>
                            <option value="Main Course">Main Course</option>
                            <option value="Snacks">Snacks</option>
                        </select>
                    </div>
                    <div class="col-md-2 form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-2 form-group">
                        <label>Stok Porsi</label>
                        <input type="number" name="stok_porsi" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-2 form-group d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-block">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Menu -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok Porsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produks as $no => $p)
                    <tr>
                        <td>{{ $no + 1 }}</td>
                        <td>{{ $p->nama_produk }}</td>
                        <td>{{ $p->kategori }}</td>
                        <td>Rp {{ number_format($p->harga) }}</td>
                        <td>
                            {{ $p->stok_porsi }} porsi
                            @if($p->stok_porsi <= 5)
                                <span class="badge badge-danger">Stok Menipis!</span>
                            @endif
                        </td>
                        <td>
                            <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{ $p->id }}">Edit</button>
                            <a href="/produk/hapus/{{ $p->id }}" class="btn btn-danger btn-sm" onclick="return confirm('Hapus menu ini?')">Hapus</a>
                        </td>
                    </tr>

                    <!-- Modal Edit Menu -->
                    <div class="modal fade" id="editModal{{ $p->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="/produk/update/{{ $p->id }}" method="POST">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Menu: {{ $p->nama_produk }}</h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label>Nama Menu</label>
                                            <input type="text" name="nama_produk" class="form-control" value="{{ $p->nama_produk }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Kategori</label>
                                            <select name="kategori" class="form-control">
                                                <option value="Coffee" {{ $p->kategori == 'Coffee' ? 'selected' : '' }}>Coffee</option>
                                                <option value="Non-Coffee" {{ $p->kategori == 'Non-Coffee' ? 'selected' : '' }}>Non-Coffee</option>
                                                <option value="Main Course" {{ $p->kategori == 'Main Course' ? 'selected' : '' }}>Main Course</option>
                                                <option value="Snacks" {{ $p->kategori == 'Snacks' ? 'selected' : '' }}>Snacks</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Harga (Rp)</label>
                                            <input type="number" name="harga" class="form-control" value="{{ $p->harga }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Stok Porsi</label>
                                            <input type="number" name="stok_porsi" class="form-control" value="{{ $p->stok_porsi }}" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
</div>
@endsection