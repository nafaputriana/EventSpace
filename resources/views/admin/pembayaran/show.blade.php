<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembayaran - EventSpace</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F1F5F9;
            color: #1e293b;
            padding: 30px;
        }

        .container {
            max-width: 950px;
            margin: auto;
        }

        h1 {
            color: #1F3A8A;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        h2 {
            color: #1F3A8A;
            font-size: 18px;
            margin-bottom: 18px;
        }

        .row {
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        .row:last-child {
            border-bottom: none;
        }

        .label {
            color: #64748b;
        }

        .value {
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #e2e8f0;
            font-size: 12px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .late, .expire {
            background: #fee2e2;
            color: #991b1b;
        }

        .back {
            display: inline-block;
            background: #1F3A8A;
            color: white;
            text-decoration: none;
            padding: 11px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .row {
                grid-template-columns: 1fr;
                gap: 5px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('admin.pembayaran.index') }}" class="back">
        Kembali ke Data Pembayaran
    </a>

    <h1>Detail Pembayaran</h1>
    <p class="subtitle">
        Informasi transaksi pembayaran EventSpace.
    </p>

    <div class="card">
        <h2>Informasi Transaksi</h2>

        <div class="row">
            <div class="label">ID Transaksi Midtrans</div>
            <div class="value">{{ $pembayaran->order_id_midtrans }}</div>
        </div>

        <div class="row">
            <div class="label">Transaction ID</div>
            <div class="value">{{ $pembayaran->transaction_id_midtrans ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Metode Pembayaran</div>
            <div class="value">{{ strtoupper($pembayaran->metode_pembayaran ?? '-') }}</div>
        </div>

        <div class="row">
            <div class="label">Jumlah Pembayaran</div>
            <div class="value">
                Rp{{ number_format($pembayaran->jumlah_pembayaran, 0, ',', '.') }}
            </div>
        </div>

        <div class="row">
            <div class="label">Status Pembayaran</div>
            <div class="value">
                <span class="status {{ $pembayaran->status_pembayaran }}">
                    {{ ucfirst($pembayaran->status_pembayaran) }}
                </span>
            </div>
        </div>

        <div class="row">
            <div class="label">Status Transaksi Midtrans</div>
            <div class="value">{{ $pembayaran->status_transaksi_midtrans ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Waktu Pembayaran</div>
            <div class="value">
                {{ $pembayaran->waktu_pembayaran
                    ? $pembayaran->waktu_pembayaran->format('d-m-Y H:i:s')
                    : '-' }}
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Informasi Pemesanan</h2>

        <div class="row">
            <div class="label">Kode Pemesanan</div>
            <div class="value">
                {{ $pembayaran->pemesanan->kode_pemesanan ?? '-' }}
            </div>
        </div>

        <div class="row">
            <div class="label">Nama Peserta</div>
            <div class="value">
                {{ $pembayaran->pemesanan->nama_peserta ?? '-' }}
            </div>
        </div>

        <div class="row">
            <div class="label">Email Peserta</div>
            <div class="value">
                {{ $pembayaran->pemesanan->user->email ?? '-' }}
            </div>
        </div>

        <div class="row">
            <div class="label">Nama Acara</div>
            <div class="value">
                {{ $pembayaran->pemesanan->nama_event ?? '-' }}
            </div>
        </div>

        <div class="row">
            <div class="label">Total Pemesanan</div>
            <div class="value">
                Rp{{ number_format($pembayaran->pemesanan->total_harga ?? 0, 0, ',', '.') }}
            </div>
        </div>

        <div class="row">
            <div class="label">Status Pemesanan</div>
            <div class="value">
                {{ ucfirst($pembayaran->pemesanan->status ?? '-') }}
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Informasi Refund</h2>

        <div class="row">
            <div class="label">Refund ID Midtrans</div>
            <div class="value">{{ $pembayaran->refund_id_midtrans ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Jumlah Refund</div>
            <div class="value">
                Rp{{ number_format($pembayaran->jumlah_refund ?? 0, 0, ',', '.') }}
            </div>
        </div>

        <div class="row">
            <div class="label">Status Refund</div>
            <div class="value">
                {{ ucfirst($pembayaran->status_refund ?? 'Tidak ada refund') }}
            </div>
        </div>

        <div class="row">
            <div class="label">Waktu Refund</div>
            <div class="value">
                {{ $pembayaran->waktu_refund
                    ? $pembayaran->waktu_refund->format('d-m-Y H:i:s')
                    : '-' }}
            </div>
        </div>
    </div>

</div>
</body>
</html>
