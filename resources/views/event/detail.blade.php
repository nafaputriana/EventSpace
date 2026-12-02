
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->nama_event }} - EventSpace</title>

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
        }

        .brand {
            color: #1E3A8A;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .nav-links a {
            color: #475569;
            text-decoration: none;
            font-size: 14px;
            padding: 10px 14px;
            border-radius: 7px;
        }

        .nav-links .register {
            background: #E11D48;
            color: white;
            font-weight: bold;
        }

        .main {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 25px;
        }

        .back-link {
            display: inline-block;
            color: #1E3A8A;
            text-decoration: none;
            margin-bottom: 22px;
            font-size: 14px;
            font-weight: bold;
        }

        .event-card {
            background: white;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .poster {
            width: 100%;
            max-height: 430px;
            object-fit: cover;
            border-radius: 10px;
            background: #E2E8F0;
            margin-bottom: 25px;
        }

        .category {
            display: inline-block;
            background: #DBEAFE;
            color: #1E3A8A;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 14px;
        }

        h1 {
            color: #1E3A8A;
            font-size: 30px;
            margin-bottom: 20px;
        }

        .information {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 25px 0;
        }

        .info-item {
            background: #F8FAFC;
            padding: 17px;
            border-radius: 8px;
        }

        .info-item strong {
            display: block;
            color: #1E3A8A;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .info-item span {
            color: #475569;
            font-size: 14px;
        }

        .section {
            margin-top: 30px;
        }

        .section h2 {
            color: #1E3A8A;
            font-size: 20px;
            margin-bottom: 14px;
        }

        .description {
            color: #475569;
            font-size: 14px;
            line-height: 1.8;
            white-space: pre-line;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .gallery img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }

        .ticket-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .ticket-item {
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 18px;
        }

        .ticket-item h3 {
            color: #1E3A8A;
            margin-bottom: 10px;
        }

        .ticket-item p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.8;
        }

        .empty-ticket {
            background: #F8FAFC;
            padding: 20px;
            border-radius: 8px;
            color: #64748B;
            font-size: 14px;
        }

        .booking-button {
            display: inline-block;
            margin-top: 25px;
            padding: 13px 22px;
            background: #E11D48;
            color: white;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .booking-button:hover {
            background: #BE123C;
        }

        .footer {
            margin-top: 60px;
            padding: 25px;
            background: #1E3A8A;
            color: white;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            .main {
                padding: 0 15px;
            }

            .event-card {
                padding: 18px;
            }

            h1 {
                font-size: 24px;
            }

            .information,
            .ticket-list,
            .gallery {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 18px 5%;
                flex-wrap: wrap;
                gap: 12px;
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

<main class="main">

    <a href="{{ route('home') }}" class="back-link">
        &larr; Kembali ke Daftar Acara
    </a>

    <article class="event-card">

        @if($event->poster)
            <img
                src="{{ asset('storage/' . $event->poster) }}"
                alt="{{ $event->nama_event }}"
                class="poster"
            >
        @endif

        <span class="category">
            {{ $event->kategori->nama_kategori ?? 'Acara' }}
        </span>

        <h1>{{ $event->nama_event }}</h1>

        <div class="information">

            <div class="info-item">
                <strong>Tanggal Acara</strong>
                <span>
                    {{ \Carbon\Carbon::parse($event->tanggal_event)->format('d-m-Y') }}
                </span>
            </div>

            <div class="info-item">
                <strong>Waktu Acara</strong>
                <span>
                    {{ \Carbon\Carbon::parse($event->waktu_mulai)->format('H:i') }}
                    -
                    {{ \Carbon\Carbon::parse($event->waktu_selesai)->format('H:i') }}
                </span>
            </div>

            <div class="info-item">
                <strong>Lokasi</strong>
                <span>{{ $event->lokasi }}</span>
            </div>

            <div class="info-item">
                <strong>Penyelenggara</strong>
                <span>{{ $event->penyelenggara }}</span>
            </div>

        </div>

        <section class="section">
            <h2>Deskripsi Acara</h2>

            <p class="description">
                {{ $event->deskripsi }}
            </p>
        </section>

        @if($event->images->isNotEmpty())
            <section class="section">
                <h2>Galeri Acara</h2>

                <div class="gallery">
                    @foreach($event->images as $image)
                        <img
                            src="{{ asset('storage/' . $image->image_path) }}"
                            alt="Galeri {{ $event->nama_event }}"
                        >
                    @endforeach
                </div>
            </section>
        @endif

        <section class="section">
            <h2>Jenis Tiket</h2>

            @if($event->jenisTiket->isNotEmpty())
                <div class="ticket-list">

                    @foreach($event->jenisTiket as $ticket)
                        <div class="ticket-item">
                            <h3>{{ $ticket->nama_tiket }}</h3>

                            <p>
                                Harga:
                                Rp{{ number_format($ticket->harga, 0, ',', '.') }}
                            </p>

                            <p>
                                Kuota tersedia:
                                {{ $ticket->kuota_tersedia }}
                            </p>

                            <p>
                                Maksimal pembelian:
                                {{ $ticket->maksimal_pembelian }} tiket
                            </p>
                        </div>
                    @endforeach

                </div>
            @else
                <div class="empty-ticket">
                    Informasi jenis tiket belum tersedia.
                </div>
            @endif
        </section>

        @if($event->syarat_ketentuan)
            <section class="section">
                <h2>Syarat dan Ketentuan</h2>

                <p class="description">
                    {{ $event->syarat_ketentuan }}
                </p>
            </section>
        @endif

        @auth
    @if(auth()->user()->role === 'peserta')
        <a href="{{ route('peserta.pemesanan.create', $event->id) }}"
           class="booking-button">
            Pesan Tiket
        </a>
        @endif
    @else
    <a href="{{ route('login') }}" class="booking-button">
        Login untuk Pemesanan
    </a>
    @endauth

    </article>

</main>

<footer class="footer">
    &copy; {{ date('Y') }} EventSpace. All Rights Reserved.
</footer>

</body>
</html>
