<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan {{ $event->nama_event }} | EventSpace</title>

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
            padding: 35px;
            min-height: 100vh;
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

        .back {
            display: inline-block;
            margin-bottom: 17px;
            color: #E11D48;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .back:hover {
            text-decoration: underline;
        }

        .card {
            background: white;
            border-radius: 13px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(15,23,42,0.05);
            border: 1px solid #E2E8F0;
        }

        .card-heading {
            border-left: 5px solid #E11D48;
            padding-left: 13px;
            margin-bottom: 22px;
        }

        .card-heading h3 {
            color: #1E3A8A;
            font-size: 18px;
            margin-bottom: 6px;
        }

        .card-heading p {
            font-size: 13px;
            color: #64748B;
        }

        .event-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 24px;
        }

        .info-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
            padding: 17px;
        }

        .info-box span {
            display: block;
            font-size: 12px;
            color: #64748B;
            margin-bottom: 8px;
        }

        .info-box strong {
            color: #1E3A8A;
            font-size: 17px;
        }

        .filter {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .filter input,
        .filter select {
            padding: 11px 13px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-size: 13px;
            background: white;
            color: #334155;
        }

        .filter input {
            flex: 1;
            min-width: 220px;
        }

        .btn-search {
            padding: 11px 20px;
            background: #E11D48;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-search:hover {
            background: #BE123C;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #E2E8F0;
            font-size: 13px;
            white-space: nowrap;
        }

        th {
            background: #F1F5F9;
            color: #334155;
            font-weight: bold;
        }

        tbody tr:hover {
            background: #F8FAFC;
        }

        .kode,
        .harga {
            color: #1E3A8A;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            background: #E2E8F0;
            color: #334155;
        }

        .status.pending {
            background: #FEF3C7;
            color: #92400E;
        }

        .status.paid,
        .status.dibayar {
            background: #DCFCE7;
            color: #166534;
        }

        .status.cancelled,
        .status.expired,
        .status.dibatalkan,
        .status.kedaluwarsa {
            background: #FEE2E2;
            color: #991B1B;
        }

        .status.refunded {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .detail {
            display: inline-block;
            color: #E11D48;
            text-decoration: none;
            font-weight: bold;
            padding: 6px 11px;
            border: 1px solid #FDA4AF;
            border-radius: 6px;
            font-size: 12px;
            transition: 0.2s;
        }

        .detail:hover {
            background: #E11D48;
            color: white;
        }

        .empty {
            text-align: center;
            padding: 28px;
            color: #64748B;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid #E2E8F0;
        }

        .pagination-info {
            font-size: 12px;
            color: #64748B;
        }

        .pagination-controls {
            display: flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
        }

        .pagination-controls a,
        .pagination-controls span {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-width: 32px;
            height: 32px;
            padding: 0 9px;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            font-size: 12px;
            text-decoration: none;
            color: #334155;
            background: white;
        }

        .pagination-controls a:hover {
            background: #EFF6FF;
            border-color: #1E3A8A;
            color: #1E3A8A;
        }

        .pagination-controls .active {
            background: #1E3A8A;
            border-color: #1E3A8A;
            color: white;
            font-weight: bold;
        }

        .pagination-controls .disabled {
            color: #94A3B8;
            background: #F8FAFC;
            cursor: not-allowed;
        }

        .pagination-controls .dots {
            border: none;
            background: transparent;
            min-width: 20px;
        }

        @media (max-width: 900px) {
            .event-info {
                grid-template-columns: 1fr;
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

            .filter {
                flex-direction: column;
            }

            .filter input,
            .filter select,
            .btn-search {
                width: 100%;
            }

            .pagination-wrapper {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <header class="header">
        <div class="header-label">TRANSAKSI EVENTSPACE</div>

        <a href="{{ route('admin.pemesanan.index') }}" class="back">
            ← Kembali ke Daftar Acara
        </a>

        <h1>Data Pemesanan</h1>
        <p>Daftar transaksi pemesanan khusus acara {{ $event->nama_event }}.</p>
    </header>

    <section class="event-info">

        <div class="info-box">
            <span>Nama Acara</span>
            <strong>{{ $event->nama_event }}</strong>
        </div>

        <div class="info-box">
            <span>Tanggal Acara</span>
            <strong>
                {{ \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d F Y') }}
            </strong>
        </div>

        <div class="info-box">
            <span>Jumlah Pemesanan</span>
            <strong>{{ $pemesanan->total() }} pemesanan</strong>
        </div>

    </section>

    <section class="card">

        <div class="card-heading">
            <h3>Daftar Pemesanan {{ $event->nama_event }}</h3>
            <p>Informasi peserta dan status pemesanan tiket acara ini.</p>
        </div>

        <form
            action="{{ route('admin.pemesanan.event', $event->id) }}"
            method="GET"
            class="filter"
        >
            <input
                type="text"
                name="search"
                placeholder="Cari kode pemesanan atau nama peserta..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">Semua Status</option>

                @foreach (['pending', 'dibayar', 'dibatalkan', 'kedaluwarsa'] as $status)
                    <option
                        value="{{ $status }}"
                        @selected(request('status') === $status)
                    >
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn-search">Cari</button>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pemesanan</th>
                        <th>Peserta</th>
                        <th>Total Harga</th>
                        <th>Status Pemesanan</th>
                        <th>Status Refund</th>
                        <th>Jumlah Refund</th>
                        <th>ID Refund</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pemesanan as $item)

                        @php
                            $pembayaranItem = $item->pembayaran->first();
                        @endphp

                        <tr>
                            <td>
                                {{ $pemesanan->firstItem() + $loop->index }}
                            </td>

                            <td class="kode">
                                {{ $item->kode_pemesanan }}
                            </td>

                            <td>
                                {{ $item->nama_peserta }}
                            </td>

                            <td class="harga">
                                Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status {{ strtolower($item->status) }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <td>
                                @if ($pembayaranItem?->status_refund === 'success')
                                    <span class="status refunded">Berhasil</span>
                                @elseif (in_array($pembayaranItem?->status_refund, ['pending', 'processing']))
                                    <span class="status pending">Diproses</span>
                                @elseif ($pembayaranItem?->status_refund === 'failed')
                                    <span class="status cancelled">Gagal</span>
                                @else
                                    -
                                @endif
                            </td>

                            <td class="harga">
                                @if ($pembayaranItem?->jumlah_refund)
                                    Rp{{ number_format($pembayaranItem->jumlah_refund, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $pembayaranItem?->refund_id_midtrans ?? '-' }}
                            </td>

                            <td>
                                <a
                                    class="detail"
                                    href="{{ route('admin.pemesanan.show', $item->id) }}"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="empty">
                                Belum ada pemesanan untuk acara ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pemesanan->hasPages())

            @php
                $halamanAwal = max(1, $pemesanan->currentPage() - 1);
                $halamanAkhir = min($pemesanan->lastPage(), $pemesanan->currentPage() + 1);
            @endphp

            <div class="pagination-wrapper">

                <div class="pagination-info">
                    Menampilkan
                    {{ $pemesanan->firstItem() ?? 0 }}–{{ $pemesanan->lastItem() ?? 0 }}
                    dari {{ $pemesanan->total() }} data
                </div>

                <div class="pagination-controls">

                    @if ($pemesanan->onFirstPage())
                        <span class="disabled">« Sebelumnya</span>
                    @else
                        <a href="{{ $pemesanan->previousPageUrl() }}">
                            « Sebelumnya
                        </a>
                    @endif

                    @if ($halamanAwal > 1)
                        <a href="{{ $pemesanan->url(1) }}">1</a>

                        @if ($halamanAwal > 2)
                            <span class="dots">...</span>
                        @endif
                    @endif

                    @for ($halaman = $halamanAwal; $halaman <= $halamanAkhir; $halaman++)
                        @if ($halaman == $pemesanan->currentPage())
                            <span class="active">{{ $halaman }}</span>
                        @else
                            <a href="{{ $pemesanan->url($halaman) }}">
                                {{ $halaman }}
                            </a>
                        @endif
                    @endfor

                    @if ($halamanAkhir < $pemesanan->lastPage())
                        @if ($halamanAkhir < $pemesanan->lastPage() - 1)
                            <span class="dots">...</span>
                        @endif

                        <a href="{{ $pemesanan->url($pemesanan->lastPage()) }}">
                            {{ $pemesanan->lastPage() }}
                        </a>
                    @endif

                    @if ($pemesanan->hasMorePages())
                        <a href="{{ $pemesanan->nextPageUrl() }}">
                            Selanjutnya »
                        </a>
                    @else
                        <span class="disabled">Selanjutnya »</span>
                    @endif

                </div>
            </div>

        @endif

    </section>

</main>

</body>
</html>
```