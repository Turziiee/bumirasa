@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Daftar Produk</h3>

    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createModal">
        + Tambah Produk
    </button>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($products as $product)
                <tr>
                    <td width="80">
                        <img src="{{ asset('images/products/' . $product->image) }}"
                             width="60" class="rounded shadow-sm">
                    </td>

                    <td>{{ $product->product_name }}</td>

                    <td>Rp {{ number_format($product->price) }}</td>

                    <td>{{ $product->stock }}</td>

                    <td>
                        <button class="btn btn-sm btn-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal{{ $product->id }}">
                            Edit
                        </button>

                        <button class="btn btn-sm btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal{{ $product->id }}">
                            Hapus
                        </button>
                    </td>
                </tr>

                <!-- ================= EDIT MODAL ================= -->
                <div class="modal fade" id="editModal{{ $product->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <form action="{{ route('admin.products.update', $product->id) }}"
                                  method="POST"
                                  enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Produk</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <label>Nama Produk</label>
                                        <input type="text" name="product_name"
                                               class="form-control"
                                               value="{{ $product->product_name }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label>Kategori</label>
                                        <select name="category_id" class="form-select" required>
                                            @foreach ($categories as $cat)
                                                <option value="{{ $cat->id }}"
                                                    {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                                    {{ $cat->category_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label>Harga</label>
                                        <input type="number" name="price"
                                               class="form-control"
                                               value="{{ $product->price }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label>Stok</label>
                                        <input type="number" name="stock"
                                               class="form-control"
                                               value="{{ $product->stock }}" required>
                                    </div>

                                    <div class="mb-2">
                                        <label>Gambar Lama</label><br>
                                        <img src="{{ asset('images/products/'.$product->image) }}"
                                             width="80" class="rounded shadow-sm">
                                    </div>

                                    <div class="mb-3">
                                        <label>Ganti Gambar (Opsional)</label>
                                        <input type="file" name="image" class="form-control">
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Batal</button>
                                    <button class="btn btn-warning">Update</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>

                <!-- ================= DELETE MODAL ================= -->
                <div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content text-center p-4">

                            <h5>Hapus produk ini?</h5>
                            <p class="text-muted">{{ $product->product_name }}</p>

                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger">Ya, Hapus</button>
                                <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Batal</button>
                            </form>

                        </div>
                    </div>
                </div>

                @endforeach
            </tbody>
        </table>
    </div>
</div>


<!-- ================= CREATE MODAL ================= -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('admin.products.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Nama Produk</label>
                        <input type="text" name="product_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="category_id" class="form-select" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Harga</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Stok</label>
                        <input type="number" name="stock" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Gambar</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-success">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection