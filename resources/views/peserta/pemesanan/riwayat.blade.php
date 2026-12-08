<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan - EventSpace</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #F1F5F9;
            color: #1E293B;
        }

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
        }

        .menu {
            padding: 18px 13px;
            flex: 1;
        }

        .menu-title {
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

        .main {
            margin-left: 245px;
            padding: 35px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            color: #1E3A8A;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .topbar p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.6;
        }

        .user-badge {
            background: white;
            color: #1E3A8A;
            padding: 11px 18px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: bold;
            box-shadow: 0 3px 12px rgba(15,23,42,0.05);
        }

        .booking-card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            margin-bottom: 22px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(15,23,42,0.05);
        }

        .booking-accent {
            height: 5px;
            background: linear-gradient(90deg, #1E3A8A, #E11D48);
        }

        .booking-body {
            padding: 25px;
        }

        .booking-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 23px;
        }

        .booking-top h2 {
            color: #1E3A8A;
            font-size: 19px;
            line-height: 1.5;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .booking-code {
            color: #64748B;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .status {
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-pending {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-dibayar {
            background: #DCFCE7;
            color: #166534;
        }

        .status-kedaluwarsa {
            background: #FEE2E2;
            color: #991B1B;
        }

        .status-lainnya {
            background: #E2E8F0;
            color: #334155;
        }

        .section-label {
            color: #1E3A8A;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 16px;
        }

        .booking-info {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            padding: 22px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
        }

        .info-group {
            min-width: 0;
        }

        .info-group small {
            display: block;
            color: #64748B;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .info-group strong {
            color: #1E293B;
            font-size: 14px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .ticket-details {
            margin-top: 25px;
        }

        .ticket-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid #F1F5F9;
            font-size: 13px;
            color: #475569;
        }

        .ticket-item strong {
            color: #1E293B;
            white-space: nowrap;
        }

        .total {
            margin-top: 17px;
            padding: 18px 20px;
            background: #FFF1F2;
            border: 1px solid #FECDD3;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .total span {
            color: #475569;
            font-size: 14px;
            font-weight: bold;
        }

        .total strong {
            color: #E11D48;
            font-size: 19px;
        }

        .empty-state {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            padding: 55px 25px;
            text-align: center;
            box-shadow: 0 5px 18px rgba(15,23,42,0.05);
            position: relative;
            overflow: hidden;
        }

        .empty-state::before {
            content: "";
            display: block;
            width: 75px;
            height: 5px;
            background: linear-gradient(90deg, #1E3A8A, #E11D48);
            border-radius: 10px;
            margin: -55px auto 35px;
        }

        .empty-icon {
            width: 85px;
            height: 85px;
            border-radius: 22px;
            background: #EFF6FF;
            color: #1E3A8A;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 40px;
            margin: 0 auto 23px;
        }

        .empty-state h2 {
            color: #1E3A8A;
            font-size: 22px;
            margin-bottom: 12px;
        }

        .empty-state p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.7;
            max-width: 600px;
            margin: 0 auto;
        }

        .button {
            display: inline-block;
            margin-top: 24px;
            background: #E11D48;
            color: white;
            padding: 13px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            transition: 0.2s;
        }

        .button:hover {
            background: #BE123C;
            transform: translateY(-2px);
        }

        .dashboard-button {
            display: inline-block;
            margin-top: 8px;
            background: white;
            color: #1E3A8A;
            padding: 12px 19px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            transition: 0.2s;
        }

        .dashboard-button:hover {
            background: #EFF6FF;
            border-color: #1E3A8A;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 760px) {
            .sidebar {
                width: 100%;
                height: auto;
                min-height: 0;
                position: relative;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
                padding: 10px;
            }

            .menu-title {
                display: none;
            }

            .menu a {
                margin: 0;
            }

            .sidebar-bottom {
                padding: 10px 15px;
            }

            .sidebar-bottom form {
                max-width: 180px;
            }

            .main {
                margin-left: 0;
                padding: 25px 20px;
            }
        }

        @media (max-width: 520px) {
            .topbar {
                align-items: flex-start;
            }

            .topbar h1 {
                font-size: 23px;
            }

            .user-badge {
                display: none;
            }

            .booking-body {
                padding: 19px;
            }

            .booking-top {
                flex-direction: column;
            }

            .booking-info {
                grid-template-columns: 1fr;
                gap: 18px;
                padding: 18px;
            }

            .ticket-item {
                flex-direction: column;
                gap: 6px;
            }

            .total {
                align-items: flex-start;
                flex-direction: column;
            }

            .empty-state {
                padding: 45px 18px;
            }
        }

        @media print {
            body {
                background: white;
            }

            .sidebar,
            .topbar,
            .dashboard-button,
            .button {
                display: none;
            }

            .main {
                margin: 0;
                padding: 0;
            }

            .booking-card {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">
            <svg viewBox="0 0 48 58" xmlns="http://www.w3.org/2000/svg">
                <path d="M24 55 C19 47 4 31 4 20 A20 20 0 1 1 44 20 C44 31 29 47 24 55Z" fill="white"/>
                <circle cx="24" cy="20" r="12" fill="#1E3A8A"/>
                <path d="M24 12 L26.5 17.5 L32.5 18.2 L28 22.3 L29.2 28.2 L24 25.2 L18.8 28.2 L20 22.3 L15.5 18.2 L21.5 17.5Z" fill="#E11D48"/>
            </svg>
            <h2>EventSpace</h2>
        </div>

        <nav class="menu">
            <div class="menu-title">MENU UTAMA</div>

            <a href="{{ route('peserta.dashboard') }}">
                <span class="menu-icon">⌂</span> Beranda
            </a>

            <a href="{{ route('peserta.profil') }}">
                <span class="menu-icon">♙</span> Profil Saya
            </a>

            <a href="{{ route('peserta.tiket.index') }}">
                <span class="menu-icon">▣</span> E-Tiket Saya
            </a>

            <a href="{{ route('peserta.pemesanan.riwayat') }}" class="active">
                <span class="menu-icon">◷</span> Riwayat Pemesanan
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">↪ &nbsp; Keluar</button>
            </form>
        </div>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h1>Riwayat Pemesanan</h1>
                <p>Lihat seluruh riwayat pemesanan dan status pembayaran tiket acara kamu.</p>
            </div>

            <div class="user-badge">
                {{ Auth::user()->name }}
            </div>
        </div>



        @forelse ($pemesanans as $pemesanan)

            @php
                $pembayaran = $pemesanan->pembayaran->sortByDesc('id')->first();

                $statusClass = match ($pemesanan->status) {
                    'pending' => 'status-pending',
                    'dibayar' => 'status-dibayar',
                    'kedaluwarsa' => 'status-kedaluwarsa',
                    default => 'status-lainnya',
                };

                $statusLabel = match ($pemesanan->status) {
                    'pending' => 'Menunggu Pembayaran',
                    'dibayar' => 'Sudah Dibayar',
                    'kedaluwarsa' => 'Kedaluwarsa',
                    default => ucfirst($pemesanan->status),
                };
            @endphp

            <div class="booking-card">
                <div class="booking-accent"></div>

                <div class="booking-body">

                    <div class="booking-top">
                        <div>
                            <h2>{{ $pemesanan->nama_event }}</h2>

                            <div class="booking-code">
                                Kode Pemesanan: {{ $pemesanan->kode_pemesanan }}
                            </div>
                        </div>

                        <span class="status {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <div class="section-label">Informasi Pemesanan</div>

                    <div class="booking-info">

                        <div class="info-group">
                            <small>Tanggal Acara</small>
                            <strong>
                                {{ $pemesanan->tanggal_event
                                    ? \Carbon\Carbon::parse($pemesanan->tanggal_event)->translatedFormat('d F Y')
                                    : '-' }}
                            </strong>
                        </div>

                        <div class="info-group">
                            <small>Waktu Acara</small>
                            <strong>
                                {{ $pemesanan->waktu_mulai ?? '-' }}
                                - {{ $pemesanan->waktu_selesai ?? '-' }}
                            </strong>
                        </div>

                        <div class="info-group">
                            <small>Lokasi</small>
                            <strong>{{ $pemesanan->lokasi_event ?? '-' }}</strong>
                        </div>

                        <div class="info-group">
                            <small>Metode Pembayaran</small>
                            <strong>
                                {{ strtoupper($pembayaran->metode_pembayaran ?? 'QRIS') }}
                            </strong>
                        </div>

                        <div class="info-group">
                            <small>Status Pembayaran</small>
                            <strong>
                                {{ ucfirst($pembayaran->status_pembayaran ?? $pemesanan->status) }}
                            </strong>
                        </div>

                        <div class="info-group">
                            <small>Batas Pembayaran</small>
                            <strong>
                                {{ $pemesanan->waktu_kedaluwarsa
                                    ? waktuWib($pemesanan->waktu_kedaluwarsa, 'd F Y, H:i')
                                    : '-' }}
                            </strong>
                        </div>

                    </div>

                    <div class="ticket-details">
                        <div class="section-label">Detail Tiket</div>

                        @foreach ($pemesanan->detailPemesanan as $detail)
                            <div class="ticket-item">
                                <span>
                                    {{ $detail->nama_tiket }}
                                    ({{ $detail->jumlah }} tiket)
                                </span>

                                <strong>
                                    Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                                </strong>
                            </div>
                        @endforeach

                        <div class="total">
                            <span>Total Pemesanan</span>

                            <strong>
                                Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                            </strong>
                        </div>
                    </div>

                </div>
            </div>

        @empty

            <div class="empty-state">
                <div class="empty-icon">◷</div>

                <h2>Belum Ada Riwayat Pemesanan</h2>

                <p>
                    Anda belum pernah melakukan pemesanan tiket acara.
                    Silakan jelajahi acara yang tersedia di EventSpace.
                </p>

                <a href="{{ route('home') }}" class="button">
                    Jelajahi Acara
                </a>
            </div>

        @endforelse

        @if ($pemesanans->hasPages())
            <div class="pagination">
                {{ $pemesanans->links() }}
            </div>
        @endif

        <a href="{{ route('peserta.dashboard') }}" class="dashboard-button">
            ← Kembali ke Dashboard
        </a>

    </main>

</body>
</html>
