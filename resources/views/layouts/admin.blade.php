<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Admin Panel')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #fafafa;
            font-family: Arial, sans-serif;
        }

        /* ========= SIDEBAR ========= */
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #ffffff;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sidebar h4 {
            color: #b30000;
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin-bottom: 10px;
        }

        .sidebar ul li a {
            color: #333;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 10px 12px;
            border-radius: 8px;
            border-left: 3px solid transparent;
            font-size: 15px;
            transition: 0.3s ease;
        }

        .sidebar ul li a i {
            margin-right: 10px;
        }

        .sidebar ul li a:hover {
            background: #f2f2f2;
            border-left: 3px solid #b30000;
        }

        .sidebar ul li a.active {
            background: #ffecec;
            border-left: 3px solid #b30000;
            color: #b30000;
            font-weight: bold;
        }

        /* CONTENT */
        .content {
            margin-left: 240px;
            padding: 30px;
        }
    </style>

</head>
<body>

    <!-- ========== SIDEBAR ========== -->
    <div class="sidebar">
        <h4>ADMIN</h4>

        <ul>
            <li>
                <a href="{{ route('admin.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa fa-home"></i> Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('admin.tokos.index') }}"
                    class="{{ request()->routeIs('admin.tokos.*') ? 'active' : '' }}">
                    <i class="fa fa-store"></i> Toko
                </a>
            </li>

            <li>
                <a href="{{ route('admin.kategori.index') }}"
                    class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    <i class="fa fa-tag"></i> Kategori
                </a>
            </li>

            <li>
                <a href="{{ route('admin.produk.index') }}"
                    class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                    <i class="fa fa-box"></i> Produk
                </a>
            </li>

            <li>
                <a href="{{ route('admin.users.index') }}"
                    class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fa fa-user"></i> Pengguna
                </a>
            </li>

            <li class="mt-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fa fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </li>

        </ul>

    </div>

    <!-- ========== CONTENT ========== -->
    <div class="content">
        @yield('content')
    </div>

</body>
</html>
