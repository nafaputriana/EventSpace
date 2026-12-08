<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pemesanan | EventSpace</title>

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

        .main {
            margin-left: 245px;
            padding: 32px;
            min-height: 100vh;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
            margin-bottom: 22px;
            background: white;
            color: #1E3A8A;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .back-link:hover {
            background: #1E3A8A;
            color: white;
        }

        .header {
            margin-bottom: 25px;
            padding-bottom: 22px;
            border-bottom: 2px solid #FBCFE8;
        }

        .header-label {
            display: inline-block;
            background: #FFE4E6;
            color: #E11D48;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .header h1 {
            font-size: 28px;
            color: #1E3A8A;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.6;
        }

        .card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 13px;
            padding: 24px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .05);
        }

        .card-heading {
            border-left: 5px solid #E11D48;
            padding-left: 13px;
            margin-bottom: 22px;
        }

        .card-heading h2 {
            color: #1E3A8A;
            font-size: 18px;
            margin-bottom: 5px;
        }

        .card-heading p {
            color: #64748B;
            font-size: 12px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 23px 30px;
        }

        .info-item {
            min-width: 0;
        }

        .label {
            color: #64748B;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .value {
            color: #1E293B;
            font-size: 14px;
            font-weight: bold;
            overflow-wrap: anywhere;
            line-height: 1.5;
        }

        .total-value {
            color: #1E3A8A;
            font-size: 17px;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .status-pending {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-paid {
            background: #DCFCE7;
            color: #166534;
        }

        .status-cancelled,
        .status-expired {
            background: #FEE2E2;
            color: #991B1B;
        }

        .status-refunded {
            background: #EDE9FE;
            color: #6D28D9;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #E2E8F0;
            font-size: 12px;
            vertical-align: top;
        }

        th {
            background: #F1F5F9;
            color: #334155;
            font-weight: bold;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #F8FAFC;
        }

        .holder-name {
            display: block;
            margin-bottom: 5px;
            color: #334155;
        }

        .holder-name:last-child {
            margin-bottom: 0;
        }

        .money {
            color: #1E3A8A;
            font-weight: bold;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #64748B;
        }

        .payment-method {
            text-transform: uppercase;
            font-weight: bold;
            color: #1E3A8A;
        }

        @media (max-width: 900px) {
            .main {
                padding: 24px 20px;
            }
        }

        @media (max-width: 600px) {
            .main {
                margin-left: 0;
                padding: 20px 14px;
            }

            .header h1 {
                font-size: 23px;
            }

            .card {
                padding: 18px;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <a href="{{ route('admin.pemesanan.event', $pemesanan->event_id) }}"
       class="back-link">
        ← Kembali ke Daftar Pemesanan
    </a>

    <header class="header">
        <div class="header-label">TRANSAKSI EVENTSPACE</div>
        <h1>Detail Pemesanan</h1>
        <p>Informasi lengkap transaksi pemesanan tiket peserta.</p>
    </header>

    {{-- INFORMASI PEMESANAN --}}
    <section class="card">
        <div class="card-heading">
            <h2>Informasi Pemesanan</h2>
            <p>Informasi utama transaksi dan acara yang dipesan.</p>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <p class="label">Kode Pemesanan</p>
                <p class="value">{{ $pemesanan->kode_pemesanan }}</p>
            </div>

            <div class="info-item">
                <p class="label">Status Pemesanan</p>
                <p class="value">
                    <span class="status status-{{ strtolower($pemesanan->status) }}">
                        {{ ucfirst($pemesanan->status) }}
                    </span>
                </p>
            </div>

            <div class="info-item">
                <p class="label">Nama Peserta</p>
                <p class="value">{{ $pemesanan->nama_peserta }}</p>
            </div>

            <div class="info-item">
                <p class="label">Nama Acara</p>
                <p class="value">{{ $pemesanan->nama_event }}</p>
            </div>

            <div class="info-item">
                <p class="label">Tanggal Acara</p>
                <p class="value">
                    {{ $pemesanan->tanggal_event
                        ? \Carbon\Carbon::parse($pemesanan->tanggal_event)->translatedFormat('d F Y')
                        : '-' }}
                </p>
            </div>

            <div class="info-item">
                <p class="label">Lokasi Acara</p>
                <p class="value">{{ $pemesanan->lokasi_event ?? '-' }}</p>
            </div>

            <div class="info-item">
                <p class="label">Total Harga</p>
                <p class="value total-value">
                    Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                </p>
            </div>

            <div class="info-item">
                <p class="label">Batas Waktu Pembayaran</p>
                <p class="value">
                    {{ $pemesanan->waktu_kedaluwarsa
                        ? waktuWib($pemesanan->waktu_kedaluwarsa, 'd-m-Y H:i')
                        : '-' }}
                </p>
            </div>
        </div>
    </section>

    {{-- INFORMASI PESERTA --}}
    <section class="card">
        <div class="card-heading">
            <h2>Informasi Peserta</h2>
            <p>Informasi akun peserta yang melakukan pemesanan.</p>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <p class="label">Nama Akun</p>
                <p class="value">{{ $pemesanan->user?->name ?? '-' }}</p>
            </div>

            <div class="info-item">
                <p class="label">Email</p>
                <p class="value">{{ $pemesanan->user?->email ?? '-' }}</p>
            </div>
        </div>
    </section>

    {{-- DETAIL TIKET --}}
    <section class="card">
        <div class="card-heading">
            <h2>Detail Tiket dan Pemegang Tiket</h2>
            <p>Daftar jenis tiket, nama pemegang, dan rincian harga.</p>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Jenis Tiket</th>
                        <th>Nama Pemegang Tiket</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pemesanan->detailPemesanan as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $detail->nama_tiket }}</td>
                            <td>
                                @forelse (($detail->nama_pemegang_tiket ?? []) as $nama)
                                    <span class="holder-name">{{ $nama }}</span>
                                @empty
                                    -
                                @endforelse
                            </td>
                            <td class="money">
                                Rp{{ number_format($detail->harga_tiket, 0, ',', '.') }}
                            </td>
                            <td>{{ $detail->jumlah }}</td>
                            <td class="money">
                                Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada detail tiket.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- INFORMASI PEMBAYARAN --}}
    <section class="card">
        <div class="card-heading">
            <h2>Informasi Pembayaran</h2>
            <p>Riwayat dan status pembayaran pemesanan.</p>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Metode</th>
                        <th>Status Pembayaran</th>
                        <th>Status Midtrans</th>
                        <th>Total Pembayaran</th>
                        <th>Waktu Pembayaran</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pemesanan->pembayaran as $pembayaran)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="payment-method">
                                {{ $pembayaran->metode_pembayaran ?? '-' }}
                            </td>

                            <td>
                                {{ ucfirst($pembayaran->status_pembayaran ?? '-') }}
                            </td>

                            <td>
                                {{ $pembayaran->status_transaksi_midtrans ?? '-' }}
                            </td>

                            <td class="money">
                                Rp{{ number_format($pembayaran->jumlah_pembayaran ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $pembayaran->waktu_pembayaran
                                    ? waktuWib($pembayaran->waktu_pembayaran, 'd-m-Y H:i')
                                    : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada data pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</main>

</body>
</html>
