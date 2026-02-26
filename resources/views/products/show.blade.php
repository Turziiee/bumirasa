@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="mb-3 small">
            <a href="{{ route('products.index') }}" class="text-decoration-none text-muted">
                Produk
            </a>
            <span class="text-muted"> / </span>
            <span class="text-dark">{{ $product->product_name }}</span>
        </div>
        <div class="row g-5">
            <div class="col-lg-5">

                <div class="card border-0 shadow-sm p-4 text-center">
                    <img src="{{ asset('images/products/' . $product->image) }}" class="img-fluid"
                        style="max-height:420px; object-fit:contain;">
                </div>

            </div>

            <div class="col-lg-7">

                <div class="mb-2 text-muted">
                    {{ $product->category->category_name }}
                </div>

                <h2 class="fw-bold">
                    {{ $product->product_name }}
                </h2>

                <h3 class="text-success fw-bold mt-3">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </h3>

                <div class="mt-3 text-muted">
                    Stok tersedia: <b>{{ $product->stock }}</b>
                </div>

                <hr class="my-4">

                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf

                    <div class="d-flex align-items-center gap-3 mb-4">

                        <div class="input-group" style="width:120px;">
                            <button type="button" class="btn btn-outline-secondary" onclick="decreaseQty()">−</button>
                            <input type="number" id="qty" name="qty" value="1" min="1"
                                class="form-control text-center">
                            <button type="button" class="btn btn-outline-secondary" onclick="increaseQty()">+</button>
                        </div>

                        <button class="btn btn-success">
                            Tambah ke Keranjang
                        </button>

                    </div>
                </form>
            </div>
        </div>

        <div class="mt-5">

            <h4 class="fw-bold mb-3">Deskripsi Produk</h4>

            <div class="card border-0 shadow-sm p-4">
                {{ $product->description }}
            </div>

        </div>

    </div>
@endsection
