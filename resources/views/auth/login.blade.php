<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff8f8; /* sama seperti file pertama */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: "Poppins", sans-serif;
        }

        .card {
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            background-color: #ffffff;
            padding: 2rem;
        }

        .card-title {
            color: #b30000;   /* merah seperti file pertama */
            text-align: center;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        /* BUTTON */
        .btn-primary {
            background-color: #b30000; /* merah tua */
            border-color: #b30000;
            transition: 0.3s;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #8d0000;
            border-color: #8d0000;
        }

        label {
            font-weight: 500;
        }

        /* INPUT FOCUS */
        .form-control:focus {
            border-color: #b30000;
            box-shadow: 0 0 5px rgba(179,0,0,0.4);
        }

        .alert {
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }

        /* LINK REGISTER */
        .register-link {
            color: #b30000;
            text-decoration: none;
            font-weight: 600;
        }
        .register-link:hover {
            text-decoration: underline;
            color: #8d0000;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">

                <div class="card">
                    <h4 class="card-title">Login</h4>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif

                    <form action="{{ route('login.submit') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-2">Login</button>
                    </form>

                    <p class="text-center mt-3" style="font-size: 0.9rem;">
                        Belum punya akun?
                        <a href="{{ route('register.create') }}" class="register-link">Daftar</a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
