<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan - EventSpace</title>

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
            max-width: 1100px;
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

        .booking-card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            margin-bottom: 18px;
            padding: 22px;
        }

        .booking-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
        }

        .booking-top h2 {
            color: #1E3A8A;
            font-size: 19px;
            margin-bottom: 7px;
        }

        .booking-code {
            color: #64748B;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .status {
            padding: 7px 13px;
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

        .booking-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .info-group small {
            display: block;
            color: #64748B;
            margin-bottom: 6px;
        }

        .info-group strong {
            color: #1E293B;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .ticket-details {
            border-top: 1px solid #E2E8F0;
            margin-top: 20px;
            padding-top: 17px;
        }

        .ticket-details h3 {
            color: #1E3A8A;
            font-size: 15px;
            margin-bottom: 12px;
        }

        .ticket-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 8px 0;
            font-size: 13px;
            color: #475569;
        }

        .total {
            border-top: 1px dashed #CBD5E1;
            margin-top: 12px;
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            font-weight: bold;
        }

        .total strong {
            color: #1E3A8A;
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

        .button {
            display: inline-block;
            margin-top: 22px;
            background: #1E3A8A;
            color: white;
            padding: 11px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 650px) {
            nav {
                padding: 16px 5%;
            }

            .booking-top {
                flex-direction: column;
            }

            .booking-info {
                grid-template-columns: 1fr;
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
        <h1>Riwayat Pemesanan</h1>
        <p>
            Lihat seluruh riwayat pemesanan tiket acara beserta status
            pembayaran Anda.
        </p>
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

            <div class="booking-top">
                <div>
                    <h2>{{ $pemesanan->nama_event }}</h2>

                    <div class="booking-code">
                        Kode Pemesanan:
                        {{ $pemesanan->kode_pemesanan }}
                    </div>
                </div>

                <span class="status {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>
            </div>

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
                            ? \Carbon\Carbon::parse($pemesanan->waktu_kedaluwarsa)->translatedFormat('d F Y, H:i')
                            : '-' }}
                    </strong>
                </div>

            </div>

            <div class="ticket-details">
                <h3>Detail Tiket</h3>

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

    @empty

        <div class="empty-state">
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

    <a href="{{ route('peserta.dashboard') }}" class="button">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>
