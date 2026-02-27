@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item">
                    <a href="{{ url('/products') }}" class="text-decoration-none text-muted">
                        Products
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Keranjang Saya
                </li>
            </ol>
        </nav>
        <h3 class="fw-bold mb-4">Keranjang Saya</h3>

        <div class="row">
            {{-- LIST PRODUK --}}
            <div class="col-lg-8">

                @forelse($cart as $id => $item)
                    <div class="card mb-3 p-3">
                        <div class="d-flex align-items-center">

                            <img src="{{ asset('images/products/' . $item['image']) }}" width="80" class="me-3 rounded">

                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">{{ $item['name'] }}</h6>

                                <div class="d-flex align-items-center gap-2">

                                    <form action="{{ route('cart.update') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <input type="hidden" name="qty" value="{{ $item['qty'] - 1 }}">
                                        <button class="btn btn-light">−</button>
                                    </form>

                                    <span class="fw-bold">{{ $item['qty'] }}</span>

                                    <form action="{{ route('cart.update') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <input type="hidden" name="qty" value="{{ $item['qty'] + 1 }}">
                                        <button class="btn btn-light">+</button>
                                    </form>

                                </div>
                            </div>

                            <div class="text-end">
                                <div class="fw-bold text-danger">
                                    Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                                </div>

                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <button class="btn btn-sm text-danger">🗑</button>
                                </form>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="alert alert-info">
                        Keranjang masih kosong.
                    </div>
                @endforelse

            </div>

            <div class="col-lg-4">
                <div class="card p-4 shadow-sm">
                    <h5 class="fw-bold mb-3">Detail Belanja</h5>

                    @php $total = 0 @endphp

                    @foreach ($cart as $item)
                        @php $total += $item['price'] * $item['qty']; @endphp
                    @endforeach

                    <div class="d-flex justify-content-between">
                        <span>Subtotal</span>
                        <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong class="text-danger">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </strong>
                    </div>

                    <form action="{{ route('cart.checkout') }}" method="POST">
                        @csrf
                        <button class="btn btn-danger w-100">
                            Beli
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection
