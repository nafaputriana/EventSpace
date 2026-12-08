<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi EventSpace</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #1E293B;
        }

        h2 {
            text-align: center;
            color: #1E3A8A;
            margin-bottom: 5px;
            font-size: 18px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 20px;
            color: #64748B;
        }

        .summary {
            width: 100%;
            margin-bottom: 18px;
            border-collapse: collapse;
        }

        .summary td {
            border: 1px solid #CBD5E1;
            padding: 10px;
            width: 50%;
        }

        .data {
            width: 100%;
            border-collapse: collapse;
        }

        .data th,
        .data td {
            border: 1px solid #CBD5E1;
            padding: 5px;
            text-align: left;
            vertical-align: top;
        }

        .data th {
            background-color: #1E3A8A;
            color: white;
            font-size: 7px;
        }

        .data td {
            font-size: 7px;
        }

        .center {
            text-align: center !important;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 8px;
            color: #64748B;
        }
    </style>
</head>

<body>

    <h2>LAPORAN TRANSAKSI TIKET EVENTSPACE</h2>

    <div class="subtitle">
        Laporan Data Pemesanan dan Pembayaran Tiket
    </div>

    <table class="summary">
        <tr>
            <td>
                <strong>Total Transaksi</strong><br>
                {{ number_format($totalTransaksi, 0, ',', '.') }}
            </td>
            <td>
                <strong>Total Pendapatan Bersih</strong><br>
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Pemesanan</th>
                <th>Nama Peserta</th>
                <th>Nama Acara</th>
                <th>Rincian Tiket</th>
                <th>Tanggal Pemesanan</th>
                <th>Total Harga</th>
                <th>Status Pemesanan</th>
                <th>Status Acara</th>
                <th>Status Pembayaran</th>
                <th>Status Refund</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($laporan as $index => $item)
                @php
                    $pembayaran = $item->pembayaran->first();

                    $statusAcara = match ($item->event?->status) {
                        'published' => 'Dipublikasikan',
                        'draft' => 'Draft',
                        'cancelled' => 'Dibatalkan',
                        default => '-',
                    };

                    $statusRefund = match ($pembayaran?->status_refund) {
                        'processing' => 'Diproses',
                        'success' => 'Berhasil',
                        'failed' => 'Gagal',
                        default => '-',
                    };
                @endphp

                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td>{{ $item->kode_pemesanan }}</td>

                    <td>{{ $item->nama_peserta }}</td>

                    <td>{{ $item->nama_event }}</td>

                    <td>
                        @foreach ($item->detailPemesanan as $detail)
                            {{ $detail->nama_tiket }}
                            ({{ $detail->jumlah }} tiket)<br>
                        @endforeach
                    </td>

                    <td>
                        {{ waktuWib($item->created_at, 'd-m-Y H:i') }}
                    </td>

                    <td>
                        Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                    </td>

                    <td>{{ ucfirst($item->status) }}</td>

                    <td>{{ $statusAcara }}</td>

                    <td>
                        {{ ucfirst($pembayaran?->status_pembayaran ?? '-') }}
                    </td>

                    <td>{{ $statusRefund }}</td>
                </tr>

            @empty
                <tr>
                    <td colspan="11" class="center">
                        Tidak ada data transaksi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}<br>
        EventSpace
    </div>

</body>
</html>
