<nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#2F6F4E;">
    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand fw-bold fs-4" href="/">
            BumiRasa
        </a>

        <!-- TOGGLER MOBILE -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- SEARCH -->
            <form action="{{ route('products.index') }}" method="GET" class="d-flex mx-auto" style="max-width:420px; width:100%;">
                <input class="form-control border-0" type="search" name="search" placeholder="Cari tepung dan lain-lain..." value="{{ request('search') }}" style="border-radius:8px 0 0 8px;">
                <button class="btn btn-warning fw-semibold" style="border-radius:0 8px 8px 0;">
                    Search
                </button>
            </form>
            <!-- RIGHT MENU -->
            <div class="d-flex align-items-center gap-4">

                @php
                    $cartCount = count(session('cart', []));
                @endphp
                <a href="{{ route('cart.index') }}" class="position-relative text-white me-3">
                    🛒
                    @if ($cartCount > 0)
                        <span
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                <a href="#" class="text-white text-decoration-none fw-semibold">
                    Masuk / Daftar
                </a>

            </div>

        </div>
    </div>
</nav>
