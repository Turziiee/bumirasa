@extends('layouts.app')

@section('content')
    {{-- HERO SECTION --}}
    <section class="py-4">
        <div class="container">

            <div class="rounded-4 overflow-hidden text-white"
                style=" background: linear-gradient(135deg, #2F6F4E, #1B3A2F); padding: 60px 50px;">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h1 class="fw-bold display-6">
                            Semua Kebutuhan Baking & Memasak
                        </h1>

                        <p class="lead mt-3">
                            Temukan bahan dan perlengkapan terbaik untuk dapur Anda di BumiRasa.
                        </p>

                        <a href="{{ route('products.index') }}" class="btn btn-warning btn-lg mt-3">
                            Belanja Sekarang
                        </a>
                    </div>

                    <div class="col-lg-6 text-lg-end text-center mt-4 mt-lg-0 pe-lg-5">
                        <img src="https://cdn-icons-png.flaticon.com/512/2921/2921822.png" class="img-fluid"
                            style="max-height:260px;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CATEGORY SECTION --}}
    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Kategori</h2>
        </div>

        <div class="row g-4">
            @foreach ($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('products.index', ['category' => $category->id]) }}"
                        class="text-decoration-none text-dark">
                        <div class="category-card text-center p-4 h-100">
                            <div class="icon-wrapper mb-3">
                                <img src="https://cdn-icons-png.flaticon.com/512/1046/1046784.png" width="40">
                            </div>
                            <strong>{{ $category->category_name }}</strong>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    {{-- PRODUCT SECTION --}}
    <div class="container pb-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Produk Terbaru</h2>
            <a href="{{ route('products.index') }}" class="text-decoration-none text-success fw-semibold">Lihat Semua</a>
        </div>

        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none text-dark">
                        <div class="product-card h-100">
                            <div class="product-image">
                                <img src="{{ asset('images/products/' . $product->image) }}"
                                    alt="{{ $product->product_name }}">
                            </div>
                            <div class="p-3">
                                <h6 class="mb-1">
                                    {{ $product->product_name }}
                                </h6>
                                <p class="text-success fw-bold mb-2">
                                    Rp {{ number_format($product->price) }}
                                </p>
                                <span class="btn btn-success w-100 btn-sm">
                                    Lihat Detail
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

    </div>
@endsection
