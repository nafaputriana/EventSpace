<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - EventSpace</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(120deg, #EFF6FF, #FCE7F3);
            color: #1E293B;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            min-height: 78px;
            padding: 12px 7%;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 12px rgba(15,23,42,0.06);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand svg {
            width: 36px;
            height: 44px;
        }

        .brand span {
            color: #1E3A8A;
            font-size: 23px;
            font-weight: bold;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid #1E3A8A;
            border-radius: 8px;
            color: #1E3A8A;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .back-home:hover {
            background: #1E3A8A;
            color: white;
        }

        /* KONTEN REGISTRASI */
        .page-content {
            min-height: calc(100vh - 78px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .register-container {
            width: 100%;
            max-width: 490px;
            background: white;
            padding: 38px 40px;
            border-radius: 15px;
            border: 1px solid #E2E8F0;
            border-top: 5px solid #E11D48;
            box-shadow: 0 10px 35px rgba(30,58,138,0.09);
        }

        .register-heading {
            text-align: center;
            margin-bottom: 27px;
        }

        .register-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: #FFE4E6;
            color: #E11D48;
            font-size: 25px;
            font-weight: bold;
        }

        .register-heading h1 {
            color: #1E3A8A;
            font-size: 27px;
            margin-bottom: 9px;
        }

        .register-heading p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.6;
        }

        /* FORM */
        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            font-size: 14px;
            background: white;
            color: #1E293B;
            transition: 0.2s;
        }

        input:focus {
            outline: none;
            border-color: #E11D48;
            box-shadow: 0 0 0 3px rgba(225,29,72,0.09);
        }

        input::placeholder {
            color: #94A3B8;
        }

        /* TOMBOL */
        .btn-register {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #E11D48;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
            transition: 0.2s;
        }

        .btn-register:hover {
            background: #BE123C;
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            margin-top: 24px;
            font-size: 13px;
            color: #64748B;
        }

        .login-link a {
            color: #E11D48;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* PESAN VALIDASI */
        .error {
            color: #DC2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert {
            background: #FEF2F2;
            color: #B91C1C;
            padding: 13px;
            border: 1px solid #FECACA;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .navbar {
                padding: 12px 5%;
                min-height: 70px;
            }

            .brand span {
                font-size: 20px;
            }

            .brand svg {
                width: 31px;
                height: 39px;
            }

            .back-home {
                padding: 9px 10px;
                font-size: 11px;
            }

            .page-content {
                min-height: calc(100vh - 70px);
                padding: 25px 16px;
            }

            .register-container {
                padding: 30px 23px;
            }

            .register-heading h1 {
                font-size: 24px;
            }
        }

        @media (max-width: 380px) {
            .navbar {
                flex-wrap: wrap;
            }

            .back-home {
                margin-left: auto;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">

    <a href="{{ route('home') }}" class="brand">

        <svg viewBox="0 0 48 58" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M24 55 C19 47 4 31 4 20 A20 20 0 1 1 44 20 C44 31 29 47 24 55Z"
                fill="#1E3A8A"
            />
            <circle cx="24" cy="20" r="12" fill="white"/>
            <path
                d="M24 12 L26.5 17.5 L32.5 18.2 L28 22.3 L29.2 28.2 L24 25.2 L18.8 28.2 L20 22.3 L15.5 18.2 L21.5 17.5Z"
                fill="#E11D48"
            />
        </svg>

        <span>EventSpace</span>

    </a>

    <a href="{{ route('home') }}" class="back-home">
        ← Kembali ke Beranda
    </a>

</nav>

<!-- FORM REGISTRASI -->
<main class="page-content">

    <div class="register-container">

        <div class="register-heading">

            <div class="register-icon">★</div>

            <h1>Buat Akun Baru</h1>

            <p>Daftar sekarang dan mulai temukan acara favoritmu!</p>

        </div>

        @if ($errors->any())
            <div class="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">

            @csrf

            <div class="form-group">

                <label for="name">Nama Lengkap</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >

                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <div class="form-group">

                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                >

                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <div class="form-group">

                <label for="phone">Nomor HP</label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Masukkan nomor HP"
                >

                @error('phone')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                >

                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <div class="form-group">

                <label for="password_confirmation">Konfirmasi Password</label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >

            </div>

            <button type="submit" class="btn-register">
                Daftar Sekarang
            </button>

        </form>

        <div class="login-link">

            Sudah punya akun?

            <a href="{{ route('login') }}">
                Masuk di sini
            </a>

        </div>

    </div>

</main>

</body>
</html>
