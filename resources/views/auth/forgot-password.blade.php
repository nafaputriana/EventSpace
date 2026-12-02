<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - EventSpace</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F1F5F9;
            color: #111827;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(30, 58, 138, 0.08);
        }

        h1 {
            color: #1E3A8A;
            text-align: center;
            font-size: 28px;
            margin-bottom: 12px;
        }

        .description {
            color: #64748B;
            text-align: center;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #94A3B8;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #1E3A8A;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #172554;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #E11D48;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .success {
            background: #DCFCE7;
            color: #166534;
        }

        .error {
            background: #FEF2F2;
            color: #B91C1C;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>EventSpace</h1>

    <p class="description">
        Lupa password akun Anda? Masukkan email yang terdaftar.
        Kami akan mengirimkan tautan untuk mengatur ulang password.
    </p>

    @if (session('status'))
        <div class="message success">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="message error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('password.email') }}" method="POST">
        @csrf

        <label for="email">Email Terdaftar</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Masukkan email Anda"
            required
        >

        <button type="submit">Kirim Tautan Reset</button>
    </form>

    <a href="{{ route('login') }}" class="back-link">
        Kembali ke Login
    </a>
</div>

</body>
</html>
