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
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #F1F5F9;
            color: #1E293B;
        }

        .layout {
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #1E3A8A;
            color: white;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 10;
            box-shadow: 3px 0 12px rgba(15,23,42,0.12);
        }

        .brand {
            min-height: 75px;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 23px;
            color: white;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            flex-shrink: 0;
        }

        .brand svg {
            width: 30px;
            height: 38px;
            flex-shrink: 0;
        }

        .brand h2 {
            font-size: 21px;
            font-weight: bold;
            letter-spacing: .3px;
        }

        .menu {
            padding: 18px 13px;
            flex: 1;
        }

        .menu-label {
            color: #FDA4AF;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.2px;
            padding: 19px 14px 7px;
        }

        .menu a {
            display: block;
            padding: 11px 14px;
            margin: 4px 0;
            color: #DBEAFE;
            text-decoration: none;
            font-size: 13px;
            border-radius: 7px;
            transition: 0.2s;
        }

        .menu a:hover {
            background: rgba(255,255,255,0.12);
            color: white;
        }

        .menu a.active {
            background: #E11D48;
            color: white;
            font-weight: bold;
            box-shadow: 0 3px 8px rgba(225,29,72,0.25);
        }

        .menu-icon {
            display: inline-block;
            width: 20px;
            text-align: center;
            margin-right: 4px;
        }

        .sidebar-bottom {
            padding: 15px;
            border-top: 1px solid rgba(255,255,255,0.15);
            flex-shrink: 0;
        }

        .sidebar-bottom button {
            width: 100%;
            padding: 11px;
            border: 1px solid #FDA4AF;
            border-radius: 8px;
            background: transparent;
            color: white;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .sidebar-bottom button:hover {
            background: #E11D48;
            border-color: #E11D48;
        }

        /* KONTEN UTAMA */
        .main {
            margin-left: 245px;
            padding: 35px;
            min-height: 100vh;
            min-width: 0;
        }

        /* BANNER SELAMAT DATANG */
        .welcome {
            background:
                linear-gradient(
                    110deg,
                    rgba(30,58,138,.94) 0%,
                    rgba(30,58,138,.82) 60%,
                    rgba(225,29,72,.65) 100%
                ),
                url('/images/hero-eventspace.jpg') center/cover no-repeat;
            padding: 48px 38px;
            border-radius: 17px;
            color: white;
            margin-bottom: 32px;
            min-height: 250px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15,23,42,0.08);
        }

        .welcome::after {
            content: "✦";
            position: absolute;
            right: 55px;
            top: 20px;
            font-size: 145px;
            color: rgba(255,255,255,.17);
            pointer-events: none;
        }

        .welcome-accent {
            width: 55px;
            height: 5px;
            background: #E11D48;
            border-radius: 10px;
            margin-bottom: 19px;
            position: relative;
            z-index: 1;
        }

        .welcome h2 {
            font-size: 32px;
            margin-bottom: 13px;
            position: relative;
            z-index: 1;
        }

        .welcome p {
            color: #F1F5F9;
            font-size: 14px;
            line-height: 1.9;
            max-width: 600px;
            position: relative;
            z-index: 1;
        }

        /* RINGKASAN AKTIVITAS */
        .section-title {
            color: #1E3A8A;
            font-size: 21px;
            margin-bottom: 18px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 16px rgba(15,23,42,0.04);
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(30,58,138,0.09);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        .stat-icon svg {
            width: 23px;
            height: 23px;
        }

        .icon-blue {
            background: #DBEAFE;
            color: #1E3A8A;
        }

        .icon-pink {
            background: #FFE4E6;
            color: #E11D48;
        }

        .icon-teal {
            background: #CCFBF1;
            color: #0F766E;
        }

        .stat-card p {
            color: #64748B;
            font-size: 13px;
            margin-bottom: 9px;
        }

        .stat-card h2 {
            color: #1E3A8A;
            font-size: 30px;
        }

        /* DAFTAR ACARA */
        .event-section {
            margin-top: 10px;
        }

        .event-section-header {
            margin-bottom: 20px;
        }

        .event-section-header h2 {
            color: #1E3A8A;
            font-size: 21px;
            margin-bottom: 8px;
        }

        .event-section-header p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.7;
        }


/* PENCARIAN DAN FILTER ACARA */
.event-search {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 230px auto auto;
    align-items: center;
    gap: 12px;
    margin-bottom: 24px;
    padding: 15px;
    background: white;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
}

.event-search input,
.event-search select {
    width: 100%;
    height: 42px;
    padding: 0 12px;
    border: 1px solid #CBD5E1;
    border-radius: 7px;
    background: #FFFFFF;
    color: #1E293B;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 13px;
    outline: none;
}

.event-search input:focus,
.event-search select:focus {
    border-color: #1E3A8A;
    box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.08);
}

.event-search input::placeholder {
    color: #94A3B8;
}

.event-search select {
    cursor: pointer;
}

.event-search button {
    height: 42px;
    padding: 0 22px;
    border: none;
    border-radius: 7px;
    background: #E11D48;
    color: white;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

.event-search button:hover {
    background: #BE123C;
}

.event-search-reset {
    color: #64748B;
    text-decoration: none;
    font-size: 13px;
    padding: 0 5px;
    white-space: nowrap;
}

.event-search-reset:hover {
    color: #E11D48;
}


        .event-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .event-card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            overflow: hidden;
            transition: 0.2s ease;
        }

        .event-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(30,58,138,0.10);
        }


     .event-poster {
    display: block;
    width: 100% !important;
    max-width: none !important;
    height: auto !important;
    aspect-ratio: 4 / 3;
    object-fit: cover !important;
    object-position: center;
    background: #F1F5F9;
}

.event-poster-placeholder {
    width: 100%;
    aspect-ratio: 4 / 3;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #F1F5F9;
}


        .event-card-body {
            padding: 17px;
        }

        .event-category {
            display: inline-block;
            color: #BE123C;
            background: #FFF1F2;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .event-card-body h3 {
            color: #1E293B;
            font-size: 16px;
            line-height: 1.5;
            margin-bottom: 13px;
        }

        .event-info {
            color: #64748B;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 8px;
        }

        .event-detail-button {
            display: block;
            text-align: center;
            margin-top: 16px;
            padding: 10px;
            background: #1E3A8A;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .event-detail-button:hover {
            background: #E11D48;
        }

        .event-empty {
            background: white;
            border: 1px dashed #CBD5E1;
            border-radius: 12px;
            padding: 35px 20px;
            text-align: center;
            color: #64748B;
        }

        .event-empty h3 {
            color: #1E3A8A;
            font-size: 17px;
            margin-bottom: 8px;
        }

        .event-empty p {
            font-size: 13px;
            line-height: 1.7;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: #94A3B8;
            font-size: 12px;
            padding: 30px 10px 5px;
        }

        /* RESPONSIVE TABLET */
        @media (max-width: 1100px) {
            .event-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .main {
                padding: 30px 25px;
            }
        }


/* RESPONSIVE MOBILE */
@media (max-width: 760px) {

    .event-search {
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 10px;
    }

    .event-search input,
    .event-search select {
        grid-column: 1 / -1;
    }

    .event-search button {
        grid-column: 1;
    }

    .event-search-reset {
        grid-column: 2;
        text-align: center;
    }

    /* CSS RESPONSIVE LAINNYA TETAP SEPERTI SEMULA */

        /* PENCARIAN DAN FILTER ACARA */
.event-search {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 220px auto auto;
    align-items: center;
    gap: 10px;
    margin: 0 0 24px;
    padding: 14px;
    background: white;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
}

.event-search input,
.event-search select {
    width: 100%;
    height: 42px;
    padding: 0 12px;
    border: 1px solid #CBD5E1;
    border-radius: 7px;
    background: #FFFFFF;
    color: #1E293B;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 13px;
    outline: none;
}

.event-search input:focus,
.event-search select:focus {
    border-color: #1E3A8A;
    box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.08);
}

.event-search input::placeholder {
    color: #94A3B8;
}

.event-search button {
    height: 42px;
    padding: 0 22px;
    border: none;
    border-radius: 7px;
    background: #E11D48;
    color: white;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

.event-search button:hover {
    background: #BE123C;
}

.event-search-reset {
    color: #64748B;
    text-decoration: none;
    font-size: 13px;
    padding: 0 5px;
    white-space: nowrap;
}

.event-search-reset:hover {
    color: #E11D48;
}

            .sidebar {
                width: 100%;
                height: auto;
                min-height: auto;
                position: relative;
                overflow: visible;
            }

            .brand {
                padding: 15px 20px;
            }

            .menu-label {
                display: none;
            }

            .menu {
                display: flex;
                gap: 6px;
                overflow-x: auto;
                padding: 10px 13px;
            }

            .menu a {
                white-space: nowrap;
                margin: 0;
                padding: 11px;
                font-size: 12px;
            }

            .sidebar-bottom {
                padding: 10px 15px;
            }

            .main {
                margin-left: 0;
                padding: 25px 17px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .welcome {
                padding: 35px 24px;
                min-height: 220px;
            }

            .welcome h2 {
                font-size: 26px;
            }

            .welcome::after {
                right: 15px;
                font-size: 95px;
            }

            .event-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .main {
                padding: 20px 14px;
            }

            .welcome {
                padding: 30px 20px;
            }

            .welcome h2 {
                font-size: 23px;
            }

            .stat-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR PESERTA -->
    <aside class="sidebar">

        <div class="brand">
            <svg viewBox="0 0 48 58" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M24 55 C19 47 4 31 4 20 A20 20 0 1 1 44 20 C44 31 29 47 24 55Z"
                    fill="white"
                />
                <circle cx="24" cy="20" r="12" fill="#1E3A8A"/>
                <path
                    d="M24 12 L26.5 17.5 L32.5 18.2 L28 22.3 L29.2 28.2 L24 25.2 L18.8 28.2 L20 22.3 L15.5 18.2 L21.5 17.5Z"
                    fill="#E11D48"
                />
            </svg>
            <h2>EventSpace</h2>
        </div>

        <nav class="menu">

            <div class="menu-label">MENU UTAMA</div>

            <a href="{{ route('peserta.dashboard') }}"
               class="{{ request()->routeIs('peserta.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">⌂</span> Beranda
            </a>

            <a href="{{ route('peserta.profil') }}"
               class="{{ request()->routeIs('peserta.profil') ? 'active' : '' }}">
                <span class="menu-icon">♙</span> Profil Saya
            </a>

            <a href="{{ route('peserta.tiket.index') }}"
               class="{{ request()->routeIs('peserta.tiket.*') ? 'active' : '' }}">
                <span class="menu-icon">▣</span> E-Tiket Saya
            </a>

            <a href="{{ route('peserta.pemesanan.riwayat') }}"
               class="{{ request()->routeIs('peserta.pemesanan.*') ? 'active' : '' }}">
                <span class="menu-icon">◷</span> Riwayat Pemesanan
            </a>

        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">
                    ⇥ &nbsp; Keluar
                </button>
            </form>
        </div>

    </aside>

    <!-- KONTEN DASHBOARD -->
    <main class="main">

        <section class="welcome">

            <div class="welcome-accent"></div>

            <h2>Halo, {{ Auth::user()->name }}!</h2>

            <p>
                Selamat datang kembali di EventSpace.
                Siap menemukan acara menarik dan pengalaman baru?
                Yuk, temukan acara favoritmu sekarang!
            </p>

        </section>

        <!-- RINGKASAN AKTIVITAS -->
        <h2 class="section-title">Ringkasan Aktivitas Anda</h2>

        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon icon-blue">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 7.5A2.5 2.5 0 0 0 6.5 5h11A2.5 2.5 0 0 0 20 7.5v2a2.5 2.5 0 0 0 0 5v2a2.5 2.5 0 0 0-2.5 2.5h-11A2.5 2.5 0 0 0 4 16.5v-2a2.5 2.5 0 0 0 0-5z"/>
                        <path d="M12 8v1m0 3v1m0 3v1"/>
                    </svg>
                </div>
                <p>Tiket yang Dimiliki</p>
                <h2>{{ $totalTiket }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-pink">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </div>
                <p>Menunggu Pembayaran</p>
                <h2>{{ $pemesananPending }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-teal">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/>
                        <path d="M14 3v5h5M9 13h6M9 17h6"/>
                    </svg>
                </div>
                <p>Total Pemesanan</p>
                <h2>{{ $totalPemesanan }}</h2>
            </div>

        </section>

        <!-- DAFTAR ACARA -->
        <section class="event-section">

            <div class="event-section-header">
                <h2>Temukan Acara Menarik</h2>
                <p>Lihat acara yang tersedia dan pilih acara favoritmu.</p>
            </div>
            <!-- PENCARIAN DAN FILTER KATEGORI -->
<form action="{{ route('peserta.dashboard') }}" method="GET" class="event-search">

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

    @if($search !== '' || $kategoriId !== '')
        <a href="{{ route('peserta.dashboard') }}" class="event-search-reset">
            Reset
        </a>
    @endif

</form>

          @if($daftarEvent->count() > 0)

    <div class="event-grid">

        @foreach($daftarEvent as $event)

            <div class="event-card">

                @if($event->poster)
                    <img
                        src="{{ asset('storage/' . $event->poster) }}"
                        alt="Poster {{ $event->nama_event }}"
                        class="event-poster"
                    >
                @else
                    <div class="event-poster-placeholder">
                        Poster belum tersedia
                    </div>
                @endif

                <div class="event-card-body">

                    @if($event->kategori)
                        <span class="event-category">
                            {{ $event->kategori->nama_kategori }}
                        </span>
                    @endif

                    <h3>{{ $event->nama_event }}</h3>

                    <p class="event-info">
                        {{ \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d F Y') }}
                    </p>

                    <p class="event-info">
                        {{ $event->lokasi }}
                    </p>

                    <a
                        href="{{ route('event.detail', $event->id) }}"
                        class="event-detail-button"
                    >
                        Lihat Detail
                    </a>

                </div>

            </div>

        @endforeach

    </div>

@else

    <div class="event-empty">

        @if($search !== '')
            <h3>Acara Tidak Ditemukan</h3>
            <p>
                Tidak ada acara yang cocok dengan pencarian
                "{{ $search }}". Silakan coba kata kunci lain.
            </p>
        @else
            <h3>Belum Ada Acara Tersedia</h3>
            <p>
                Silakan kunjungi kembali nanti untuk melihat acara terbaru.
            </p>
        @endif

    </div>

@endif

        </section>

        <footer class="footer">
            © {{ date('Y') }} EventSpace. Semua hak dilindungi.
        </footer>

    </main>

</div>

</body>
</html>
