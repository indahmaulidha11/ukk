<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Member</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #fff8f8; /* sama seperti login */
            font-family: "Poppins", sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }

        h3 {
            text-align: center;
            color: #b30000;       /* warna merah login */
            margin-bottom: 18px;
            font-size: 24px;
            font-weight: 700;
        }

        label {
            font-size: 14px;
            color: #444;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-top: 6px;
            margin-bottom: 14px;
            transition: 0.2s;
            font-size: 14px;
        }

        input:focus {
            border-color: #b30000;
            box-shadow: 0 0 5px rgba(179, 0, 0, 0.4);
        }

        button {
            width: 100%;
            background: #b30000;    /* tombol sama login */
            padding: 12px;
            border: none;
            color: white;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.2s;
        }

        button:hover {
            background: #8d0000;
        }

        .success-message {
            color: rgb(0, 145, 0);
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
            font-weight: 600;
        }

        .login-link {
            text-align: center;
            font-size: 14px;
            margin-top: 15px;
        }

        .login-link a {
            color: #b30000;            /* link merah */
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
            color: #8d0000;
        }
    </style>
</head>

<body>

<div class="container">

    <h3>Register Member</h3>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div>
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>
        </div>

        <div>
            <label>Nama Lengkap</label>
            <input type="text" name="name" placeholder="Masukkan nama lengkap" required>
        </div>

        <div>
            <label>Kontak (Opsional)</label>
            <input type="text" name="kontak" placeholder="Nomor HP atau WhatsApp">
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit">Daftar</button>

        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </div>
    </form>

</div>

</body>
</html>
