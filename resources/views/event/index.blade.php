
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventSpace - Temukan Acara</title>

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
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            gap: 20px;
        }

        .brand {
            color: #1E3A8A;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-links a {
            text-decoration: none;
            color: #475569;
            font-size: 14px;
            padding: 10px 15px;
            border-radius: 7px;
        }

        .nav-links .register {
            background: #E11D48;
            color: white;
            font-weight: bold;
        }

        .hero {
            background: #1E3A8A;
            color: white;
            padding: 75px 7%;
            text-align: center;
        }

        .hero h1 {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .hero p {
            color: #DBEAFE;
            font-size: 16px;
            line-height: 1.7;
        }

        .main {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 25px;
        }

        .section-header {
            margin-bottom: 25px;
        }

        .section-header h2 {
            color: #1E3A8A;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .section-header p {
            color: #64748B;
            font-size: 14px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }

        .search-form input {
            flex: 1;
            padding: 13px 15px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-size: 14px;
            min-width: 0;
        }

        .search-form button {
            padding: 13px 22px;
            background: #1E3A8A;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .event-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .event-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .event-poster {
            width: 100%;
            height: 190px;
            object-fit: cover;
            background: #E2E8F0;
        }

        .event-info {
            padding: 20px;
        }

        .category {
            display: inline-block;
            color: #1E3A8A;
            background: #DBEAFE;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .event-info h3 {
            font-size: 18px;
            margin-bottom: 12px;
            color: #1E3A8A;
        }

        .event-detail {
            color: #64748B;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .detail-button {
            display: block;
            text-align: center;
            background: #E11D48;
            color: white;
            padding: 11px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 55px 20px;
            border-radius: 12px;
            text-align: center;
            color: #64748B;
            grid-column: 1 / -1;
        }

        .empty h3 {
            color: #1E3A8A;
            margin-bottom: 10px;
        }

        .pagination {
            margin-top: 30px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            color: #1E3A8A;
            text-decoration: none;
        }

        .footer {
            margin-top: 60px;
            padding: 25px;
            background: #1E3A8A;
            color: white;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .event-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero h1 {
                font-size: 30px;
            }
        }

        @media (max-width: 550px) {
            .navbar {
                padding: 18px 5%;
                flex-wrap: wrap;
            }

            .nav-links {
                gap: 4px;
            }

            .hero {
                padding: 55px 6%;
            }

            .hero h1 {
                font-size: 26px;
            }

            .event-grid {
                grid-template-columns: 1fr;
            }

            .search-form {
                flex-direction: column;
            }

            .search-form button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="{{ route('home') }}" class="brand">EventSpace</a>

    <div class="nav-links">
        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('peserta.dashboard') }}">Dashboard</a>
            @endif
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="register">Daftar</a>
        @endauth
    </div>
</nav>

<section class="hero">
    <h1>Temukan Acara Favoritmu</h1>
    <p>
        Jelajahi berbagai acara menarik dan pesan tiketnya
        dengan mudah melalui EventSpace.
    </p>
</section>

<main class="main">

    <div class="section-header">
        <h2>Acara Mendatang</h2>
        <p>Temukan acara yang sesuai dengan minatmu.</p>
    </div>

    <form action="{{ route('home') }}" method="GET" class="search-form">
        <input
            type="text"
            name="search"
            placeholder="Cari nama acara..."
            value="{{ request('search') }}"
        >

        <button type="submit">Cari Acara</button>
    </form>

    <div class="event-grid">

        @forelse ($events as $event)

            <article class="event-card">

                @if($event->poster)
                    <img
                        src="{{ asset('storage/' . $event->poster) }}"
                        alt="{{ $event->nama_event }}"
                        class="event-poster"
                    >
                @else
                    <div class="event-poster"></div>
                @endif

                <div class="event-info">

                    <span class="category">
                        {{ $event->kategori->nama_kategori ?? 'Acara' }}
                    </span>

                    <h3>{{ $event->nama_event }}</h3>

                    <div class="event-detail">
                        <div>
                            Tanggal:
                            {{ \Carbon\Carbon::parse($event->tanggal_event)->format('d-m-Y') }}
                        </div>

                        <div>
                            Waktu:
                            {{ \Carbon\Carbon::parse($event->waktu_mulai)->format('H:i') }}
                        </div>

                        <div>
                            Lokasi: {{ $event->lokasi }}
                        </div>
                    </div>

                    <a
                        href="{{ route('event.detail', $event->id) }}"
                        class="detail-button"
                    >
                        Lihat Detail
                    </a>

                </div>
            </article>

        @empty

            <div class="empty">
                <h3>Belum Ada Acara Mendatang</h3>
                <p>
                    Saat ini belum ada acara yang dipublikasikan.
                    Silakan kunjungi kembali nanti.
                </p>
            </div>

        @endforelse

    </div>

    <div class="pagination">
        {{ $events->links() }}
    </div>

</main>

<footer class="footer">
    &copy; {{ date('Y') }} EventSpace. All Rights Reserved.
</footer>

</body>
</html>
