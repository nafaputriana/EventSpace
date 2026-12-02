
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket Saya - EventSpace</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F1F5F9;
            color: #1E293B;
        }

        nav {
            background: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #E2E8F0;
        }

        .logo {
            color: #1E3A8A;
            font-size: 23px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-link {
            color: #1E3A8A;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 1050px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            color: #1E3A8A;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .heading p {
            color: #64748B;
            line-height: 1.5;
        }

        .ticket-card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            margin-bottom: 22px;
            overflow: hidden;
        }

        .ticket-header {
            background: #1E3A8A;
            color: white;
            padding: 16px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .ticket-header h2 {
            font-size: 17px;
        }

        .status {
            background: #DCFCE7;
            color: #166534;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .ticket-content {
            display: flex;
            justify-content: space-between;
            gap: 25px;
            padding: 25px;
        }

        .ticket-info {
            flex: 1;
        }

        .info-group {
            margin-bottom: 17px;
        }

        .info-group small {
            display: block;
            color: #64748B;
            margin-bottom: 5px;
        }

        .info-group strong {
            color: #1E293B;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .qr-section {
            width: 190px;
            flex-shrink: 0;
            text-align: center;
            border-left: 1px dashed #CBD5E1;
            padding-left: 25px;
        }

        .qr-section img {
            width: 145px;
            height: 145px;
            object-fit: contain;
            margin: 10px auto;
        }

        .qr-section p {
            color: #64748B;
            font-size: 12px;
            line-height: 1.5;
        }

        .ticket-code {
            color: #1E3A8A;
            font-weight: bold;
            font-size: 13px;
            margin-top: 8px;
            overflow-wrap: anywhere;
        }

        .empty-state {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 55px 20px;
            text-align: center;
        }

        .empty-state h2 {
            color: #1E3A8A;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #64748B;
            line-height: 1.6;
        }

        .back-button {
            display: inline-block;
            margin-top: 22px;
            background: #1E3A8A;
            color: white;
            padding: 11px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .back-button:hover {
            background: #172554;
        }

        @media (max-width: 650px) {
            .ticket-content {
                flex-direction: column;
            }

            .qr-section {
                width: 100%;
                border-left: none;
                border-top: 1px dashed #CBD5E1;
                padding: 20px 0 0;
            }

            .ticket-header {
                align-items: flex-start;
                flex-direction: column;
            }

            nav {
                padding: 16px 5%;
            }
        }

        @media print {
            body {
                background: white;
            }

            nav, .back-button {
                display: none;
            }

            .container {
                margin: 10px auto;
            }

            .ticket-card {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

<nav>
    <a href="{{ route('home') }}" class="logo">EventSpace</a>

    <a href="{{ route('peserta.dashboard') }}" class="nav-link">
        Dashboard
    </a>
</nav>

<div class="container">

    <div class="heading">
        <h1>E-Ticket Saya</h1>
        <p>
            Berikut adalah daftar tiket acara yang sudah berhasil diterbitkan
            setelah pembayaran berhasil.
        </p>
    </div>

    @forelse ($tikets as $tiket)
        @php
            $detail = $tiket->detailPemesanan;
            $pemesanan = $detail?->pemesanan;
        @endphp

        <div class="ticket-card">

            <div class="ticket-header">
                <h2>{{ $pemesanan->nama_event ?? 'Acara EventSpace' }}</h2>

                <span class="status">
                    {{ ucfirst($tiket->status) }}
                </span>
            </div>

            <div class="ticket-content">

                <div class="ticket-info">

                    <div class="info-group">
                        <small>Nama Pemegang Tiket</small>
                        <strong>{{ $tiket->nama_pemegang }}</strong>
                    </div>

                    <div class="info-group">
                        <small>Jenis Tiket</small>
                        <strong>{{ $detail->nama_tiket ?? '-' }}</strong>
                    </div>

                    <div class="info-group">
                        <small>Tanggal Acara</small>
                        <strong>
                            {{ $pemesanan?->tanggal_event
                                ? \Carbon\Carbon::parse($pemesanan->tanggal_event)->translatedFormat('d F Y')
                                : '-' }}
                        </strong>
                    </div>

                    <div class="info-group">
                        <small>Waktu Acara</small>
                        <strong>
                            {{ $pemesanan->waktu_mulai ?? '-' }}
                            -
                            {{ $pemesanan->waktu_selesai ?? '-' }}
                        </strong>
                    </div>

                    <div class="info-group">
                        <small>Lokasi</small>
                        <strong>{{ $pemesanan->lokasi_event ?? '-' }}</strong>
                    </div>

                    <div class="info-group">
                        <small>Kode Pemesanan</small>
                        <strong>{{ $pemesanan->kode_pemesanan ?? '-' }}</strong>
                    </div>

                    <div class="info-group">
                        <small>Kode Tiket</small>
                        <strong>{{ $tiket->kode_tiket }}</strong>
                    </div>

                </div>

                <div class="qr-section">

                    @if ($tiket->qr_code_path)
                        <img
                            src="{{ asset('storage/' . $tiket->qr_code_path) }}"
                            alt="QR Code Tiket"
                        >
                    @else
                        <p>QR Code belum tersedia.</p>
                    @endif

                    <p>Tunjukkan QR Code ini sebagai identitas tiket Anda.</p>

                    <div class="ticket-code">
                        {{ $tiket->kode_tiket }}
                    </div>

                </div>

            </div>
        </div>

    @empty

        <div class="empty-state">
            <h2>Belum Ada E-Ticket</h2>

            <p>
                Anda belum memiliki tiket yang berhasil diterbitkan.
                Setelah pembayaran berhasil, e-ticket akan muncul di halaman ini.
            </p>

            <a href="{{ route('home') }}" class="back-button">
                Jelajahi Acara
            </a>
        </div>

    @endforelse

    @if ($tikets->hasPages())
        <div style="margin-top: 20px;">
            {{ $tikets->links() }}
        </div>
    @endif

    <a href="{{ route('peserta.dashboard') }}" class="back-button">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>
