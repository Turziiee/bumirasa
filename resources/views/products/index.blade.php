@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row">

            {{-- SIDEBAR KATEGORI --}}
            <div class="col-lg-3 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header fw-bold">
                        Kategori
                    </div>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <a href="{{ route('products.index') }}" class="text-decoration-none text-dark">
                                Semua Produk
                            </a>
                        </li>

                        @foreach ($categories as $category)
                            <li class="list-group-item {{ request()->category == $category->id ? 'active' : '' }}">
                                <a href="{{ route('products.index', ['category' => $category->id]) }}"
                                    class="text-decoration-none {{ request()->category == $category->id ? 'text-white' : 'text-dark' }}">
                                    {{ $category->category_name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- GRID PRODUK --}}

            <div class="col-lg-9">
                <div class="row g-4">
                    @if ($products->count() == 0)
                        <div class="alert alert-warning">
                            Produk tidak ditemukan.
                        </div>
                    @endif
                    @foreach ($products as $product)
                        <div class="col-md-4">
                            <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none text-dark">
                                <div class="card h-100 border-0 shadow-sm">

                                    <div
                                        style="height:200px; display:flex; align-items:center; justify-content:center; background:#f8f9fa;">
                                        <img src="{{ asset('images/products/' . $product->image) }}"
                                            style="max-height:160px; object-fit:contain;">
                                    </div>

                                    <div class="card-body text-center">
                                        <h6 class="fw-semibold">
                                            {{ $product->product_name }}
                                        </h6>

                                        <div class="text-success fw-bold">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach

                </div>
            </div>
            <div class="mt-4 d-flex justify-content-center">
                {{ $products->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection
