<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Member Panel')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff8f8;
            font-family: "Poppins", sans-serif;
        }

        .topbar-wrapper {
            width: 100%;
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .topbar {
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            row-gap: 15px;
        }

        .menu-horizontal a {
            text-decoration: none;
            color: #333;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            transition: 0.3s;
            white-space: nowrap;
        }

        .menu-horizontal a:hover,
        .menu-horizontal a.active {
            background: #b30000;
            color: #fff !important;
        }

        .logout-btn {
            background: #b30000;
            color: #fff;
            border: none;
            padding: 7px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #cc0000;
        }

        .content {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* MOBILE CLEANER */
        @media (max-width: 768px) {
            .topbar {
                padding: 12px 20px;
                flex-direction: column;
                align-items: flex-start;
            }

            .right-group {
                width: 100%;
                display: flex;
                justify-content: space-between;
            }
        }
    </style>

</head>
<body>

    <div class="topbar-wrapper">
        <div class="topbar">

            <h4>@yield('title', 'Member Panel')</h4>

            <div class="right-group d-flex gap-3 align-items-center">

                <div class="menu-horizontal d-flex gap-2">
                    <a href="{{ route('member.dashboard', ['page'=>'dashboard']) }}"
                       class="{{ ($page ?? '')=='dashboard' ? 'active' : '' }}">
                       <i class="fa fa-home"></i> Dashboard
                    </a>

                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fa fa-sign-out-alt"></i> Logout
                    </button>
                </form>

            </div>

        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>

</body>
</html>
