<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin BumiRasa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#F8F9FA;">

    <div class="d-flex">

        <!-- SIDEBAR -->
        <div class="text-white p-3" style="width:240px; min-height:100vh; background:#1B3A2F;">

            <h4 class="fw-bold mb-4">BumiRasa</h4>

            <ul class="nav flex-column">

                <li class="nav-item mb-2">
                    <a href="/admin/products" class="nav-link text-white">
                        📦 Produk
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="/admin/categories" class="nav-link text-white">
                        🗂 Kategori
                    </a>
                </li>

                <hr class="text-white">

                <li class="nav-item">
                    <a href="/" class="nav-link text-white">
                        ← Kembali ke Website
                    </a>
                </li>

            </ul>
        </div>

        <!-- CONTENT -->
        <div class="flex-grow-1 p-4">

            @yield('content')

        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
