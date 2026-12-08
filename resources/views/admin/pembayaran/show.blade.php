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
            font-family: Arial, Helvetica, sans-serif;
            background: #F1F5F9;
            color: #1E293B;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
            min-height: 100vh;
        }

        .back {
            display: inline-block;
            color: #1E3A8A;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .back:hover {
            color: #E11D48;
        }

        .header {
            margin-bottom: 28px;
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
            font-size: 29px;
            color: #1E3A8A;
            margin-bottom: 9px;
        }

        .header p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.6;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(15,23,42,0.05);
            border: 1px solid #E2E8F0;
        }

        .card-heading {
            border-left: 5px solid #E11D48;
            padding-left: 13px;
            margin-bottom: 18px;
        }

        .card-heading h2 {
            color: #1E3A8A;
            font-size: 18px;
        }

        .row {
            display: grid;
            grid-template-columns: 220px minmax(0, 1fr);
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #E2E8F0;
            font-size: 13px;
        }

        .row:last-child {
            border-bottom: none;
        }

        .label {
            color: #64748B;
        }

        .value {
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #E2E8F0;
            color: #334155;
            font-size: 11px;
            font-weight: bold;
        }

        .status.success {
            background: #DCFCE7;
            color: #166534;
        }

        .status.pending {
            background: #FEF3C7;
            color: #92400E;
        }

        .status.late,
        .status.expire {
            background: #FEE2E2;
            color: #991B1B;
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

            .row {
                grid-template-columns: 1fr;
                gap: 6px;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <a
        href="{{ route('admin.pembayaran.event', $pembayaran->pemesanan->event_id) }}"
        class="back"
    >
        ← Kembali ke Pembayaran Acara
    </a>

    <header class="header">
        <div class="header-label">TRANSAKSI EVENTSPACE</div>
        <h1>Detail Pembayaran</h1>
        <p>
            Informasi lengkap transaksi pembayaran peserta EventSpace.
        </p>
    </header>

    <section class="card">
        <div class="card-heading">
            <h2>Informasi Transaksi</h2>
        </div>

        <div class="row">
            <div class="label">ID Transaksi Midtrans</div>
            <div class="value">{{ $pembayaran->order_id_midtrans ?? '-' }}</div>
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
                Rp{{ number_format($pembayaran->jumlah_pembayaran ?? 0, 0, ',', '.') }}
            </div>
        </div>

        <div class="row">
            <div class="label">Status Pembayaran</div>
            <div class="value">
                <span class="status {{ strtolower($pembayaran->status_pembayaran ?? '') }}">
                    {{ ucfirst($pembayaran->status_pembayaran ?? '-') }}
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
                    ? waktuWib($pembayaran->waktu_pembayaran, 'd-m-Y H:i:s')
                    : '-' }}
            </div>
        </div>
    </section>

    <section class="card">
        <div class="card-heading">
            <h2>Informasi Pemesanan</h2>
        </div>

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
    </section>

    <section class="card">
        <div class="card-heading">
            <h2>Informasi Refund</h2>
        </div>

        <div class="row">
            <div class="label">Refund ID Midtrans</div>
            <div class="value">
                {{ $pembayaran->refund_id_midtrans ?? '-' }}
            </div>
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
                    ? waktuWib($pembayaran->waktu_refund, 'd-m-Y H:i:s')
                    : '-' }}
            </div>
        </div>
    </section>

</main>

</body>
</html>
