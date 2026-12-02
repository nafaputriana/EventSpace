<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pemesanan - EventSpace</title>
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
            max-width: 1000px;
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
            font-size: 18px;
            color: #1F3A8A;
            margin-bottom: 18px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .value {
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        th {
            background: #F1F5F9;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            background: #e2e8f0;
            border-radius: 20px;
            font-size: 12px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #1F3A8A;
            text-decoration: none;
            font-weight: bold;
        }

        .empty {
            color: #64748b;
            text-align: center;
            padding: 20px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="container">

    <a href="{{ route('admin.pemesanan.index') }}" class="back">
        &larr; Kembali ke Daftar Pemesanan
    </a>

    <h1>Detail Pemesanan</h1>
    <p class="subtitle">Informasi lengkap transaksi pemesanan tiket.</p>

    <div class="card">
        <h2>Informasi Pemesanan</h2>

        <div class="info-grid">
            <div>
                <p class="label">Kode Pemesanan</p>
                <p class="value">{{ $pemesanan->kode_pemesanan }}</p>
            </div>

            <div>
                <p class="label">Status Pemesanan</p>
                <p class="value">
                    <span class="status">{{ ucfirst($pemesanan->status) }}</span>
                </p>
            </div>

            <div>
                <p class="label">Nama Peserta</p>
                <p class="value">{{ $pemesanan->nama_peserta }}</p>
            </div>

            <div>
                <p class="label">Nama Acara</p>
                <p class="value">{{ $pemesanan->nama_event }}</p>
            </div>

            <div>
                <p class="label">Tanggal Acara</p>
                <p class="value">{{ $pemesanan->tanggal_event }}</p>
            </div>

            <div>
                <p class="label">Lokasi Acara</p>
                <p class="value">{{ $pemesanan->lokasi_event }}</p>
            </div>

            <div>
                <p class="label">Total Harga</p>
                <p class="value">
                    Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <p class="label">Batas Waktu Pembayaran</p>
                <p class="value">
                    {{ $pemesanan->waktu_kedaluwarsa
                        ? \Carbon\Carbon::parse($pemesanan->waktu_kedaluwarsa)->format('d-m-Y H:i')
                        : '-' }}
                </p>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Informasi Peserta</h2>

        <div class="info-grid">
            <div>
                <p class="label">Nama Akun</p>
                <p class="value">{{ $pemesanan->user?->name ?? '-' }}</p>
            </div>

            <div>
                <p class="label">Email</p>
                <p class="value">{{ $pemesanan->user?->email ?? '-' }}</p>
            </div>
        </div>
    </div>

    
<div class="card">
    <h2>Detail Tiket dan Pemegang Tiket</h2>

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
                            @foreach (($detail->nama_pemegang_tiket ?? []) as $nama)
                                <div>{{ $nama }}</div>
                            @endforeach
                        </td>
                        <td>
                            Rp{{ number_format($detail->harga_tiket, 0, ',', '.') }}
                        </td>
                        <td>{{ $detail->jumlah }}</td>
                        <td>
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
</div>


 
<div class="card">
    <h2>Informasi Pembayaran</h2>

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
                        <td>{{ $pembayaran->metode_pembayaran ?? '-' }}</td>
                        <td>{{ ucfirst($pembayaran->status_pembayaran ?? '-') }}</td>
                        <td>{{ $pembayaran->status_transaksi_midtrans ?? '-' }}</td>
                        <td>
                            Rp{{ number_format($pembayaran->jumlah_pembayaran ?? 0, 0, ',', '.') }}
                        </td>
                        <td>
                            {{ $pembayaran->waktu_pembayaran
                                ? $pembayaran->waktu_pembayaran->format('d-m-Y H:i')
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
</div>


</div>
</body>
</html>
