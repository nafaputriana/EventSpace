<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventSpace - Temukan Acara Favoritmu</title>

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
            position: sticky;
            top: 0;
            z-index: 10;
            border-bottom: 1px solid #E2E8F0;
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

        .nav-links a.register {
            background: #E11D48;
            color: white;
        }

        .nav-links a.register:hover {
            background: #BE123C;
        }

        .nav-links a.dashboard-link {
            background: #1E3A8A;
            color: white;
        }

        .nav-links a.dashboard-link:hover {
            background: #172554;
        }

        /* HERO */
        .hero {
            padding: 65px 7%;
            background: linear-gradient(120deg, #EFF6FF, #FCE7F3);
            border-bottom: 1px solid #E2E8F0;
        }

        .hero-content {
            max-width: 1250px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: center;
            gap: 55px;
        }

        .hero-label {
            display: inline-block;
            background: #FFE4E6;
            color: #E11D48;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.8px;
            margin-bottom: 18px;
        }

        .hero h1 {
            color: #1E3A8A;
            font-size: 43px;
            line-height: 1.2;
            margin-bottom: 17px;
        }

        .hero h1 span {
            color: #E11D48;
        }

        .hero-description {
            color: #64748B;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 25px;
            max-width: 530px;
        }

        .hero-search {
            display: flex;
            gap: 8px;
            background: white;
            padding: 7px;
            border-radius: 9px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
            max-width: 590px;
        }

        .hero-search input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            padding: 11px 12px;
            font-size: 13px;
            background: transparent;
            color: #1E293B;
        }

        .hero-search input::placeholder {
            color: #94A3B8;
        }

        .hero-search button {
            border: none;
            background: #E11D48;
            color: white;
            padding: 11px 19px;
            border-radius: 7px;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
            transition: 0.2s;
            white-space: nowrap;
        }

        .hero-search button:hover {
            background: #BE123C;
        }

        /* FILTER KATEGORI */
.hero-search select {
    min-width: 155px;
    border: 1px solid #E2E8F0;
    border-radius: 7px;
    padding: 10px 12px;
    background: white;
    color: #334155;
    font-size: 13px;
    outline: none;
    cursor: pointer;
}

.hero-search select:focus {
    border-color: #E11D48;
}

@media (max-width: 650px) {
    .hero-search select {
        width: 100%;
        min-height: 40px;
    }
}

        /* FOTO HERO */
        .hero-visual {
            width: 100%;
            max-width: 390px;
            aspect-ratio: 3 / 4;
            margin: auto;
            overflow: hidden;
            border-radius: 15px;
            background: #E2E8F0;
            border: 1px solid #E2E8F0;
            box-shadow: 0 8px 22px rgba(30, 58, 138, 0.12);
        }

        .hero-image {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* DAFTAR ACARA */
        .main {
            max-width: 1250px;
            margin: 55px auto;
            padding: 0 25px;
        }

        .section-header {
            margin-bottom: 25px;
            padding-bottom: 17px;
            border-bottom: 2px solid #FBCFE8;
        }

        .section-label {
            display: inline-block;
            color: #E11D48;
            background: #FFE4E6;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 0.8px;
            margin-bottom: 10px;
        }

        .section-header h2 {
            color: #1E3A8A;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .section-header p {
            color: #64748B;
            font-size: 13px;
            line-height: 1.7;
        }

        .event-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .event-card {
            background: white;
            border-radius: 11px;
            overflow: hidden;
            border: 1px solid #E2E8F0;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            min-width: 0;
        }

        .event-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.09);
        }


     /* POSTER ACARA */
.event-poster {
    display: block;
    width: 100%;
    height: 240px;
    object-fit: contain;
    object-position: center;
    background: #F8FAFC;
    padding: 8px;
}

.event-poster-placeholder {
    width: 100%;
    height: 240px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #F1F5F9;
    color: #94A3B8;
    font-size: 13px;
}

        .event-info {
            padding: 19px;
        }

        .category {
            display: inline-block;
            color: #1E3A8A;
            background: #DBEAFE;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .event-info h3 {
            font-size: 17px;
            line-height: 1.4;
            margin-bottom: 12px;
            color: #1E3A8A;
            overflow-wrap: anywhere;
        }

        .event-detail {
            color: #64748B;
            font-size: 12px;
            line-height: 1.9;
            margin-bottom: 16px;
            overflow-wrap: anywhere;
        }

        .detail-button {
            display: block;
            text-align: center;
            background: #E11D48;
            color: white;
            padding: 11px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            transition: 0.2s;
        }

        .detail-button:hover {
            background: #BE123C;
        }

        /* PENCARIAN DAN FILTER ACARA */
.event-filter {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 25px;
}

.event-filter {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 25px;
    padding: 12px;
    background: white;
    border: 1px solid #E2E8F0;
    border-radius: 9px;
    box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
}

.event-filter input,
.event-filter select {
    height: 40px;
    padding: 0 12px;
    border: 1px solid #E2E8F0;
    border-radius: 7px;
    background: white;
    color: #1E293B;
    font-size: 13px;
    outline: none;
}

.event-filter input {
    flex: 1;
    min-width: 0;
}

.event-filter select {
    min-width: 180px;
}

.event-filter button {
    height: 40px;
    padding: 0 20px;
    border: none;
    border-radius: 7px;
    background: #E11D48;
    color: white;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
}

.event-filter button:hover {
    background: #BE123C;
}

@media (max-width: 650px) {
   .event-filter {
    flex-direction: column;
    align-items: stretch;
}

.event-filter input,
.event-filter select,
.event-filter button {
    width: 100%;
}
}

        /* DATA KOSONG */
        .empty {
            background: white;
            padding: 45px 20px;
            border-radius: 11px;
            border: 1px solid #E2E8F0;
            text-align: center;
            color: #64748B;
            grid-column: 1 / -1;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
        }

        .empty h3 {
            color: #1E3A8A;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .empty p {
            font-size: 13px;
            line-height: 1.7;
        }

        /* PAGINATION */
        .pagination-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 22px;
            padding-top: 15px;
            border-top: 1px solid #E2E8F0;
        }

        .pagination-info {
            color: #64748B;
            font-size: 12px;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
        }

        .page-link {
            min-width: 30px;
            height: 30px;
            padding: 0 8px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            background: white;
            color: #1E3A8A;
            text-decoration: none;
            font-size: 12px;
            line-height: 1;
            white-space: nowrap;
            transition: 0.2s;
        }

        .page-link:hover:not(.disabled):not(.active) {
            background: #EFF6FF;
            border-color: #CBD5E1;
        }

        .page-link.active {
            background: #1E3A8A;
            border-color: #1E3A8A;
            color: white;
            font-weight: bold;
        }

        .page-link.disabled {
            background: #F8FAFC;
            color: #94A3B8;
            cursor: not-allowed;
            pointer-events: none;
        }

        .page-ellipsis {
            color: #94A3B8;
            font-size: 12px;
            padding: 0 3px;
        }

        /* CARA MEMESAN */
        .steps-section {
            background: white;
            padding: 55px 7%;
            margin-top: 60px;
            border-top: 1px solid #E2E8F0;
            border-bottom: 1px solid #E2E8F0;
        }

        .steps-container {
            max-width: 1150px;
            margin: auto;
        }

        .steps-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .steps-heading h2 {
            color: #1E3A8A;
            font-size: 26px;
            margin-bottom: 9px;
        }

        .steps-heading p {
            color: #64748B;
            font-size: 13px;
            line-height: 1.7;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .step-card {
            background: #F8FAFC;
            padding: 26px 20px;
            border-radius: 11px;
            text-align: center;
            border: 1px solid #E2E8F0;
            transition: 0.2s;
        }

        .step-card:hover {
            border-color: #F9A8D4;
            transform: translateY(-3px);
        }

        .step-number {
            width: 42px;
            height: 42px;
            background: #FFE4E6;
            color: #E11D48;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            font-weight: bold;
            margin: 0 auto 16px;
        }

        .step-card h3 {
            color: #1E3A8A;
            font-size: 16px;
            margin-bottom: 9px;
        }

        .step-card p {
            color: #64748B;
            font-size: 12px;
            line-height: 1.7;
        }

        /* PENUTUP */
        .cta {
            background: #1E3A8A;
            padding: 48px 7%;
            text-align: center;
            color: white;
        }

        .cta h2 {
            font-size: 25px;
            margin-bottom: 12px;
        }

        .cta p {
            color: #DBEAFE;
            font-size: 13px;
            line-height: 1.7;
        }

        .footer {
            padding: 22px;
            background: #172554;
            color: #DBEAFE;
            text-align: center;
            font-size: 12px;
        }

        /* TABLET */
        @media (max-width: 1000px) {
            .hero-content {
                grid-template-columns: 1.1fr 0.9fr;
                gap: 30px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .event-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* HP */
        @media (max-width: 650px) {
            .navbar {
                min-height: 65px;
                padding: 11px 5%;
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

            .hero {
                padding: 40px 6%;
            }

            .hero-content {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .hero h1 {
                font-size: 33px;
            }

            .hero-description {
                font-size: 13px;
            }

            .hero-search {
                flex-direction: column;
            }

            .hero-search button {
                width: 100%;
            }

            .hero-visual {
                max-width: 290px;
            }

            .main {
                margin: 40px auto;
                padding: 0 17px;
            }

            .section-header h2 {
                font-size: 23px;
            }

            .event-grid,
            .steps-grid {
                grid-template-columns: 1fr;
            }


            .pagination-area {
                align-items: flex-start;
                flex-direction: column;
            }

            .pagination {
                width: 100%;
            }

            .steps-section {
                padding: 42px 6%;
                margin-top: 45px;
            }

            .steps-heading h2 {
                font-size: 23px;
            }

            .cta {
                padding: 40px 6%;
            }

            .cta h2 {
                font-size: 21px;
            }
        }

        @media (max-width: 380px) {
            .navbar {
                flex-wrap: wrap;
            }

            .nav-links {
                width: 100%;
                justify-content: flex-end;
            }

            .hero h1 {
                font-size: 29px;
            }

            .event-info {
                padding: 16px;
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



<!-- HERO -->
<section class="hero">

    <div class="hero-content">

        <div class="hero-text">

            <span class="hero-label">SELAMAT DATANG DI EVENTSPACE</span>

            <h1>
                Temukan Event <span>Favoritmu</span>
            </h1>

            <p class="hero-description">
                Jelajahi berbagai acara menarik dan pesan tiket dengan mudah
                melalui EventSpace.
            </p>

        </div>

        <div class="hero-visual">

            <img
                src="{{ asset('images/hero-eventspace.jpg') }}"
                alt="Suasana acara di EventSpace"
                class="hero-image"
            >

        </div>

    </div>

</section>



<!-- DAFTAR ACARA -->
<main class="main" id="acara">

    <div class="section-header">

        <span class="section-label">JELAJAHI EVENT</span>

        <h2>Acara Mendatang</h2>

        <p>
            Temukan acara menarik dan pilih pengalaman yang ingin kamu ikuti.
        </p>

    </div>

    <!-- PENCARIAN DAN FILTER -->
    <form action="{{ route('home') }}" method="GET" class="event-filter">

        <input
            type="text"
            name="search"
            placeholder="Cari nama acara..."
            value="{{ $search }}"
        >

        <select name="kategori_id">

            <option value="">Semua Kategori</option>

            @foreach ($daftarKategori as $kategori)
                <option
                    value="{{ $kategori->id }}"
                    {{ (string) $kategoriId === (string) $kategori->id ? 'selected' : '' }}
                >
                    {{ $kategori->nama_kategori }}
                </option>
            @endforeach

        </select>

        <button type="submit">Cari</button>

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
                    <div class="event-poster-placeholder">
                        Poster belum tersedia
                    </div>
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

        @if ($search !== '' || $kategoriId !== '')
            <h3>Acara Tidak Ditemukan</h3>

            <p>
                Tidak ada acara yang sesuai dengan pencarian atau kategori
                yang dipilih. Silakan coba kata kunci atau kategori lainnya.
            </p>

            <a
                href="{{ route('home') }}"
                class="detail-button"
                style="max-width: 160px; margin: 18px auto 0;"
            >
                Reset Pencarian
            </a>
        @else
            <h3>Belum Ada Acara Mendatang</h3>

            <p>
                Saat ini belum ada acara yang dipublikasikan.
                Silakan kunjungi kembali nanti.
            </p>
        @endif

    </div>

@endforelse

    </div>

    <!-- PAGINATION -->
    <div class="pagination-area">

        <div class="pagination-info">
            @if ($events->total() > 0)
                Menampilkan {{ $events->firstItem() }}
                sampai {{ $events->lastItem() }}
                dari {{ $events->total() }} acara
            @else
                Tidak ada acara untuk ditampilkan
            @endif
        </div>

        @if ($events->hasPages())

            <div class="pagination">

                @if ($events->onFirstPage())
                    <span class="page-link disabled">‹ Sebelumnya</span>
                @else
                    <a href="{{ $events->previousPageUrl() }}" class="page-link">
                        ‹ Sebelumnya
                    </a>
                @endif

                @php
                    $currentPage = $events->currentPage();
                    $lastPage = $events->lastPage();
                    $startPage = max(1, $currentPage - 1);
                    $endPage = min($lastPage, $currentPage + 1);
                @endphp

                @if ($startPage > 1)
                    <a href="{{ $events->appends(request()->query())->url(1) }}"
                       class="page-link">1</a>

                    @if ($startPage > 2)
                        <span class="page-ellipsis">...</span>
                    @endif
                @endif

                @for ($page = $startPage; $page <= $endPage; $page++)
                    @if ($page == $currentPage)
                        <span class="page-link active">{{ $page }}</span>
                    @else
                        <a href="{{ $events->appends(request()->query())->url($page) }}"
                           class="page-link">{{ $page }}</a>
                    @endif
                @endfor

                @if ($endPage < $lastPage)
                    @if ($endPage < $lastPage - 1)
                        <span class="page-ellipsis">...</span>
                    @endif

                    <a href="{{ $events->appends(request()->query())->url($lastPage) }}"
                       class="page-link">{{ $lastPage }}</a>
                @endif

                @if ($events->hasMorePages())
                    <a href="{{ $events->nextPageUrl() }}" class="page-link">
                        Selanjutnya ›
                    </a>
                @else
                    <span class="page-link disabled">Selanjutnya ›</span>
                @endif

            </div>

        @endif

    </div>

</main>

<!-- CARA MEMESAN -->
<section class="steps-section">

    <div class="steps-container">

        <div class="steps-heading">

            <h2>Cara Memesan Tiket</h2>

            <p>
                Ikuti tiga langkah mudah untuk mendapatkan tiket acara favoritmu.
            </p>

        </div>

        <div class="steps-grid">

            <div class="step-card">

                <div class="step-number">1</div>

                <h3>Pilih Acara</h3>

                <p>
                    Jelajahi daftar acara dan pilih acara yang ingin kamu kunjungi.
                </p>

            </div>

            <div class="step-card">

                <div class="step-number">2</div>

                <h3>Pesan Tiket</h3>

                <p>
                    Pilih jenis tiket, isi data pemegang tiket,
                    lalu lanjutkan pemesanan.
                </p>

            </div>

            <div class="step-card">

                <div class="step-number">3</div>

                <h3>Lakukan Pembayaran</h3>

                <p>
                    Selesaikan pembayaran dan dapatkan e-ticket
                    untuk acara pilihanmu.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- PENUTUP -->
<section class="cta">

    <h2>Siap Menemukan Pengalaman Baru?</h2>

    <p>
        Temukan acara menarik berikutnya bersama EventSpace.
    </p>

</section>

<!-- FOOTER -->
<footer class="footer">

    &copy; {{ date('Y') }} EventSpace. All Rights Reserved.

</footer>

</body>
</html>
