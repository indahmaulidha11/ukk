<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Mampir kuyyy')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff8f8;
            font-family: "Poppins", sans-serif;
        }

        /* NAVBAR */
        .navbar {
            background: #b30000;
            padding: 14px 40px;
            position: sticky;      /* TETAP DI ATAS */
            top: 0;
            z-index: 999;
        }
        .navbar-brand, .nav-link {
            font-weight: 500;
            color: #fff !important;
        }

        /* SEARCH BAR */
        .search-bar {
            width: 100%;
            padding: 14px 40px;
            background: #fff;
            border-bottom: 1px solid #eee;
        }
        .search-bar input {
            width: 100%;
            padding: 11px;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        /* FOOTER */
        footer {
            background: #111;
            color: #eee;
            padding: 40px 0;
            text-align:center;
            margin-top: 40px;
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">

            {{-- Logo --}}
            <a class="navbar-brand fw-bold" href="/">🍜 Mampir</a>

            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Menu --}}
            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="/">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/produk">Produk</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/toko">Toko</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/login">Login</a>
                    </li>

                  
                </ul>

            </div>
        </div>
    </nav>

    {{-- SEARCH BOX --}}
    <div class="search-bar">
        <input type="text" placeholder="Cari produk di sini...">
    </div>

    {{-- CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer>
        <p>&copy; {{ date('Y') }} Kantin Sekolah – Mie Setan & Es Teh</p>
        <small>UKK Marketplace Sederhana</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
