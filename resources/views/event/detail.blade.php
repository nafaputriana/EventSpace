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
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #F1F5F9;
            color: #1E293B;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            min-height: 75px;
            padding: 12px 7%;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.06);
            border-bottom: 1px solid #E2E8F0;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #1E3A8A;
            font-size: 21px;
            font-weight: bold;
            text-decoration: none;
            white-space: nowrap;
        }

        .brand-icon {
            width: 32px;
            height: 40px;
            flex-shrink: 0;
        }

        .brand-icon svg {
            width: 100%;
            height: 100%;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            color: #1E3A8A;
            font-size: 13px;
            font-weight: bold;
            padding: 10px 16px;
            border-radius: 7px;
            transition: 0.2s;
        }

        .nav-links a:hover {
            background: #DBEAFE;
        }

        .nav-links .dashboard-link {
            background: #1E3A8A;
            color: white;
        }

        .nav-links .dashboard-link:hover {
            background: #172554;
        }

        .nav-links .register {
            background: #E11D48;
            color: white;
        }

        .nav-links .register:hover {
            background: #BE123C;
        }

        /* KONTEN UTAMA */
        .main {
            max-width: 1200px;
            margin: 38px auto 60px;
            padding: 0 25px;
        }

        /* TOMBOL KEMBALI */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #1E3A8A;
            text-decoration: none;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .back-link:hover {
            color: #E11D48;
        }

        /* KARTU UTAMA */
        .event-card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 13px;
            padding: 30px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
            min-width: 0;
        }

        /* POSTER */
        .poster-wrapper {
        width: 100%;
        aspect-ratio: 4 / 3;
        margin-bottom: 25px;
        overflow: hidden;
        border-radius: 11px;
        background: #F1F5F9;
        border: 1px solid #E2E8F0;
    }

    .poster {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }


        /* LABEL KATEGORI */
        .category {
            display: inline-block;
            background: #FFE4E6;
            color: #E11D48;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.3px;
            margin-bottom: 13px;
        }

        /* JUDUL */
        .event-title {
            color: #1E3A8A;
            font-size: 30px;
            line-height: 1.3;
            margin-bottom: 22px;
            overflow-wrap: anywhere;
        }

        /* INFORMASI ACARA */
        .information {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
            margin: 22px 0 30px;
        }

        .info-item {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
            padding: 18px;
            min-width: 0;
        }

        .info-item strong {
            display: block;
            color: #1E3A8A;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .info-item span {
            display: block;
            color: #64748B;
            font-size: 14px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        /* BAGIAN KONTEN */
        .section {
            margin-top: 30px;
        }

        .section-heading {
            border-left: 5px solid #E11D48;
            padding-left: 13px;
            margin-bottom: 18px;
        }

        .section-heading h2 {
            color: #1E3A8A;
            font-size: 19px;
            margin-bottom: 5px;
        }

        .section-heading p {
            color: #64748B;
            font-size: 12px;
            line-height: 1.6;
        }

        .description {
            color: #475569;
            font-size: 14px;
            line-height: 1.9;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        /* GALERI */
        .gallery {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .gallery-item {
            height: 190px;
            overflow: hidden;
            border-radius: 9px;
            border: 1px solid #E2E8F0;
            background: #F1F5F9;
        }

        .gallery img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .gallery-item:hover img {
            transform: scale(1.04);
        }

        /* JENIS TIKET */
        .ticket-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .ticket-item {
            background: white;
            border: 1px solid #E2E8F0;
            border-top: 4px solid #E11D48;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
            min-width: 0;
        }

        .ticket-item h3 {
            color: #1E3A8A;
            font-size: 17px;
            margin-bottom: 12px;
            overflow-wrap: anywhere;
        }

        .ticket-item p {
            color: #64748B;
            font-size: 13px;
            line-height: 1.9;
        }

        .ticket-price {
            color: #E11D48;
            font-weight: bold;
        }

        .empty-ticket {
            background: #F8FAFC;
            padding: 20px;
            border-radius: 9px;
            border: 1px solid #E2E8F0;
            border-left: 4px solid #E11D48;
            color: #64748B;
            font-size: 13px;
            line-height: 1.7;
        }

        /* SYARAT DAN KETENTUAN */
        .terms-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
            padding: 20px;
        }

        /* TOMBOL PEMESANAN */
        .booking-area {
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid #E2E8F0;
        }

        .booking-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 12px 22px;
            background: #E11D48;
            color: white;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            transition: 0.2s;
        }

        .booking-button:hover {
            background: #BE123C;
            transform: translateY(-1px);
        }

        /* FOOTER */
        .footer {
            margin-top: 55px;
            padding: 23px;
            background: #172554;
            color: #DBEAFE;
            text-align: center;
            font-size: 12px;
        }

        /* TABLET */
        @media (max-width: 900px) {
            .main {
                max-width: 100%;
            }

            .gallery {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* HP */
        @media (max-width: 650px) {
            .navbar {
                min-height: 65px;
                padding: 11px 5%;
                flex-wrap: wrap;
                gap: 10px;
            }

            .brand {
                font-size: 19px;
                gap: 7px;
            }

            .brand-icon {
                width: 29px;
                height: 36px;
            }

            .nav-links {
                gap: 4px;
            }

            .nav-links a {
                padding: 8px 10px;
                font-size: 11px;
            }

            .main {
                margin: 25px auto 40px;
                padding: 0 15px;
            }

            .event-card {
                padding: 19px;
                border-radius: 11px;
            }

            .poster {
                max-height: 300px;
            }

            .event-title {
                font-size: 24px;
                margin-bottom: 18px;
            }

            .information,
            .ticket-list,
            .gallery {
                grid-template-columns: 1fr;
            }

            .information {
                gap: 11px;
                margin: 18px 0 25px;
            }

            .info-item {
                padding: 15px;
            }

            .section {
                margin-top: 25px;
            }

            .section-heading h2 {
                font-size: 17px;
            }

            .gallery-item {
                height: 210px;
            }

            .ticket-item {
                padding: 17px;
            }

            .booking-button {
                width: 100%;
            }

            .footer {
                margin-top: 40px;
            }
        }

        @media (max-width: 380px) {
            .navbar {
                align-items: flex-start;
            }

            .nav-links {
                width: 100%;
                justify-content: flex-end;
            }

            .event-card {
                padding: 15px;
            }

            .event-title {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">

    <a href="{{ route('home') }}" class="brand">
        <span class="brand-icon">
            <svg viewBox="0 0 48 58" xmlns="http://www.w3.org/2000/svg">
                <path d="M24 55 C19 47 4 31 4 20 A20 20 0 1 1 44 20 C44 31 29 47 24 55Z"
                    fill="#1E3A8A"/>
                <circle cx="24" cy="20" r="12" fill="white"/>
                <path d="M24 12 L26.5 17.5 L32.5 18.2 L28 22.3 L29.2 28.2 L24 25.2 L18.8 28.2 L20 22.3 L15.5 18.2 L21.5 17.5Z"
                    fill="#E11D48"/>
            </svg>
        </span>

        <span>EventSpace</span>
    </a>

    <div class="nav-links">
        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="dashboard-link">
                    Dashboard Admin
                </a>
            @else
                <a href="{{ route('peserta.dashboard') }}" class="dashboard-link">
                    Dashboard
                </a>
            @endif
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}" class="register">Daftar</a>
        @endauth
    </div>

</nav>

<!-- KONTEN DETAIL ACARA -->
<main class="main">

    <a href="{{ route('home') }}" class="back-link">
        &larr; Kembali ke Daftar Acara
    </a>

    <article class="event-card">

        <!-- POSTER -->
        @if($event->poster)
            <div class="poster-wrapper">
                <img
                    src="{{ asset('storage/' . $event->poster) }}"
                    alt="{{ $event->nama_event }}"
                    class="poster"
                >
            </div>
        @endif

        <!-- INFORMASI UTAMA -->
        <span class="category">
            {{ $event->kategori->nama_kategori ?? 'Acara' }}
        </span>

        <h1 class="event-title">{{ $event->nama_event }}</h1>

        <!-- INFORMASI ACARA -->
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

        <!-- DESKRIPSI -->
        <section class="section">

            <div class="section-heading">
                <h2>Deskripsi Acara</h2>
                <p>Informasi mengenai acara yang akan diselenggarakan.</p>
            </div>

            <p class="description">{{ $event->deskripsi }}</p>

        </section>

        <!-- GALERI -->
        @if($event->images->isNotEmpty())
            <section class="section">

                <div class="section-heading">
                    <h2>Galeri Acara</h2>
                    <p>Dokumentasi dan gambar pendukung acara.</p>
                </div>

                <div class="gallery">
                    @foreach($event->images as $image)
                        <div class="gallery-item">
                            <img
                                src="{{ asset('storage/' . $image->image_path) }}"
                                alt="Galeri {{ $event->nama_event }}"
                            >
                        </div>
                    @endforeach
                </div>

            </section>
        @endif

        <!-- JENIS TIKET -->
        <section class="section">

            <div class="section-heading">
                <h2>Jenis Tiket</h2>
                <p>Pilih jenis tiket yang tersedia untuk acara ini.</p>
            </div>

            @if($event->jenisTiket->isNotEmpty())

                <div class="ticket-list">

                    @foreach($event->jenisTiket as $ticket)
                        <div class="ticket-item">

                            <h3>{{ $ticket->nama_tiket }}</h3>

                            <p>
                                Harga:
                                <span class="ticket-price">
                                    Rp{{ number_format($ticket->harga, 0, ',', '.') }}
                                </span>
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

        <!-- SYARAT DAN KETENTUAN -->
        @if($event->syarat_ketentuan)
            <section class="section">

                <div class="section-heading">
                    <h2>Syarat dan Ketentuan</h2>
                    <p>Perhatikan ketentuan sebelum melakukan pemesanan.</p>
                </div>

                <div class="terms-box">
                    <p class="description">{{ $event->syarat_ketentuan }}</p>
                </div>

            </section>
        @endif

        <!-- TOMBOL PEMESANAN -->
        <div class="booking-area">

            @auth
                @if(auth()->user()->role === 'peserta')
                    <a
                        href="{{ route('peserta.pemesanan.create', $event->id) }}"
                        class="booking-button"
                    >
                        Pesan Tiket
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="booking-button">
                    Login untuk Pemesanan
                </a>
            @endauth

        </div>

    </article>

</main>

<!-- FOOTER -->
<footer class="footer">
    &copy; {{ date('Y') }} EventSpace. All Rights Reserved.
</footer>

</body>
</html>
