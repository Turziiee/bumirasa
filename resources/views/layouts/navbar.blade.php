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
            <form action="{{ route('products.index') }}" method="GET" class="d-flex mx-auto"
                style="max-width:420px; width:100%;">
                <input class="form-control border-0" type="search" name="search"
                    placeholder="Cari tepung dan lain-lain..." value="{{ request('search') }}"
                    style="border-radius:8px 0 0 8px;">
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

                @guest
                    <a href="{{ route('login') }}" class="text-white text-decoration-none">
                        Masuk / Daftar
                    </a>
                @endguest

                @auth
                    <div class="dropdown">
                        <a class="text-white dropdown-toggle text-decoration-none" href="#" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>

        </div>
    </div>
</nav>
