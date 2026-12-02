<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta - EventSpace</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F1F5F9;
            color: #111827;
        }

        .navbar {
            background: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            color: #1E3A8A;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar form {
            margin: 0;
        }

        .logout {
            background: #E11D48;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            color: #1E3A8A;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .welcome p {
            color: #64748B;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .stat-card p {
            color: #64748B;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .stat-card h2 {
            color: #1E3A8A;
            font-size: 30px;
        }

        .content-card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .content-card h2 {
            color: #1E3A8A;
            margin-bottom: 12px;
        }

        .content-card p {
            color: #64748B;
            line-height: 1.6;
        }

        .button-group {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
        }

        .event-link,
        .ticket-link {
            display: inline-block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .event-link {
            background: #1E3A8A;
        }

        .ticket-link {
            background: #E11D48;
        }

        .event-link:hover {
            background: #172554;
        }

        .ticket-link:hover {
            background: #BE123C;
        }
        .history-link {
        background: #0F766E;
        }

        .history-link:hover {
        background: #115E59;
        }

        @media (max-width: 650px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 16px 5%;
            }

            .nav-actions {
                gap: 8px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="brand">EventSpace</div>

    <div class="nav-actions">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>
    </div>
</nav>

<main class="container">

    <section class="welcome">
        <h1>Halo, {{ Auth::user()->name }}!</h1>
        <p>Selamat datang di Dashboard Peserta EventSpace.</p>
    </section>

    <section class="stats">

    <div class="stat-card">
        <p>Total Tiket Dimiliki</p>
        <h2>{{ $totalTiket }}</h2>
    </div>

    <div class="stat-card">
        <p>Pemesanan Menunggu Pembayaran</p>
        <h2>{{ $pemesananPending }}</h2>
    </div>

    <div class="stat-card">
        <p>Total Pemesanan</p>
        <h2>{{ $totalPemesanan }}</h2>
    </div>

</section>

    <section class="content-card">
        <h2>Mulai Jelajahi Acara</h2>

        <p>
            Temukan berbagai acara menarik dan pesan tiketnya
            dengan mudah melalui EventSpace.
        </p>

        <div class="button-group">

            <a href="{{ route('home') }}" class="event-link">
                Jelajahi Acara
            </a>

            <a href="{{ route('peserta.tiket.index') }}" class="ticket-link">
                E-Ticket Saya
            </a>
            <a href="{{ route('peserta.pemesanan.riwayat') }}" class="event-link history-link">
                Riwayat Pemesanan
            </a>

        </div>
    </section>

</main>

</body>
</html>
