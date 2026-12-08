<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi {{ $event->nama_event }} | EventSpace</title>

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

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #1E3A8A;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .back:hover {
            color: #E11D48;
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
            color: #1E3A8A;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.6;
        }

        .event-status {
            display: inline-block;
            margin-top: 12px;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            background: #DCFCE7;
            color: #166534;
        }

        .event-status.cancelled {
            background: #FFE4E6;
            color: #BE123C;
        }

        .event-status.draft {
            background: #FEF3C7;
            color: #92400E;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 24px;
        }

        .summary-card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 11px;
            padding: 19px;
            box-shadow: 0 3px 12px rgba(15,23,42,.04);
        }

        .summary-card span {
            display: block;
            color: #64748B;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .summary-card strong {
            display: block;
            color: #1E3A8A;
            font-size: 21px;
            overflow-wrap: anywhere;
        }

        .summary-card small {
            display: block;
            color: #94A3B8;
            font-size: 11px;
            margin-top: 7px;
        }

        .card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 13px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 3px 12px rgba(15,23,42,.05);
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
            color: #64748B;
            font-size: 13px;
            line-height: 1.5;
        }

        .tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid #E2E8F0;
        }

        .tab {
            display: inline-block;
            padding: 10px 15px;
            border: 1px solid #E2E8F0;
            border-radius: 7px;
            color: #475569;
            background: #F8FAFC;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            transition: .2s;
        }

        .tab:hover {
            border-color: #1E3A8A;
            color: #1E3A8A;
        }

        .tab.active {
            background: #1E3A8A;
            border-color: #1E3A8A;
            color: white;
        }

        .filter {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
            padding: 16px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
        }

        .filter input,
        .filter select {
            min-height: 39px;
            padding: 0 11px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            background: white;
            color: #334155;
            font-size: 12px;
            outline: none;
        }

        .filter input {
            flex: 1;
            min-width: 220px;
        }

        .filter input:focus,
        .filter select:focus {
            border-color: #1E3A8A;
        }

        .btn {
            min-height: 39px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 16px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-search {
            background: #E11D48;
            color: white;
        }

        .btn-search:hover {
            background: #BE123C;
        }

        .btn-reset {
            background: #E2E8F0;
            color: #475569;
        }

        .btn-reset:hover {
            background: #CBD5E1;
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
            font-size: 12px;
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

        .primary-text {
            color: #1E3A8A;
            font-weight: bold;
        }

        .amount {
            color: #1E3A8A;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status.success,
        .status.dibayar,
        .status.aktif {
            background: #DCFCE7;
            color: #166534;
        }

        .status.pending,
        .status.processing {
            background: #FEF3C7;
            color: #92400E;
        }

        .status.failed,
        .status.expired,
        .status.late,
        .status.dibatalkan,
        .status.kedaluwarsa,
        .status.cancelled {
            background: #FEE2E2;
            color: #991B1B;
        }

        .status.digunakan {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .detail {
            display: inline-block;
            padding: 6px 10px;
            border: 1px solid #FDA4AF;
            border-radius: 6px;
            color: #E11D48;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
        }

        .detail:hover {
            background: #E11D48;
            color: white;
        }

        .empty {
            padding: 30px;
            text-align: center;
            color: #64748B;
        }

        .pagination-area {
            margin-top: 20px;
        }

        .pagination-area nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination-area p {
            color: #64748B;
            font-size: 12px;
        }

        .pagination-area svg {
            width: 16px;
            height: 16px;
        }

        .pagination-area a,
        .pagination-area span[aria-current],
        .pagination-area span[aria-disabled] {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            min-height: 32px;
            padding: 5px 9px;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
        }

        .pagination-area a {
            background: white;
            color: #334155;
        }

        .pagination-area a:hover {
            border-color: #1E3A8A;
            color: #1E3A8A;
        }

        .pagination-area span[aria-current] {
            background: #1E3A8A;
            color: white;
            border-color: #1E3A8A;
        }

        .pagination-area span[aria-disabled] {
            color: #94A3B8;
        }

        .pagination-area nav > div:last-child {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .summary-note {
            color: #64748B;
            font-size: 12px;
            line-height: 1.6;
        }

        @media (max-width: 1100px) {
            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .main {
                margin-left: 0;
            }
        }

        @media (max-width: 600px) {
            .main {
                padding: 20px 14px;
            }

            .header h1 {
                font-size: 23px;
            }

            .card {
                padding: 17px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .filter {
                flex-direction: column;
            }

            .filter input,
            .filter select,
            .filter .btn {
                width: 100%;
            }

            .tabs {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .tab {
                text-align: center;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <a href="{{ route('admin.transaksi.index') }}" class="back">
        ← Kembali ke Daftar Acara
    </a>

    <header class="header">
        <div class="header-label">TRANSAKSI EVENTSPACE</div>

        <h1>{{ $event->nama_event }}</h1>

        <p>
            {{ $event->kategori->nama_kategori ?? 'Tanpa kategori' }}
            &bull;
            {{ $event->tanggal_event
    ? \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d F Y')
    : '-' }}
            &bull;
            {{ $event->lokasi ?? '-' }}
        </p>

        <span class="event-status {{ $event->status }}">
            {{ $event->status === 'published'
                ? 'Dipublikasikan'
                : ($event->status === 'cancelled'
                    ? 'Dibatalkan'
                    : ucfirst($event->status)) }}
        </span>
    </header>

    {{-- NAVIGASI TAB --}}
    <section class="card">

        <nav class="tabs">
            @foreach ([
                'ringkasan' => 'Ringkasan',
                'pemesanan' => 'Pemesanan',
                'pembayaran' => 'Pembayaran',
                'tiket' => 'E-Ticket',
                'refund' => 'Refund',
            ] as $key => $label)
                <a
                    href="{{ route('admin.transaksi.event', ['eventId' => $event->id, 'tab' => $key]) }}"
                    class="tab {{ $tab === $key ? 'active' : '' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        {{-- RINGKASAN --}}
        @if ($tab === 'ringkasan')

            <div class="card-heading">
                <h3>Ringkasan Transaksi</h3>
                <p>
                    Ikhtisar seluruh aktivitas transaksi untuk acara ini.
                </p>
            </div>

            <div class="summary-grid">

                <div class="summary-card">
                    <span>Total Pemesanan</span>
                    <strong>{{ number_format($jumlahPemesanan, 0, ',', '.') }}</strong>
                    <small>Seluruh status pemesanan</small>
                </div>

                <div class="summary-card">
                    <span>Pemesanan Dibayar</span>
                    <strong>{{ number_format($pemesananDibayar, 0, ',', '.') }}</strong>
                    <small>Pemesanan berstatus dibayar</small>
                </div>

                <div class="summary-card">
                    <span>Pembayaran Berhasil</span>
                    <strong>{{ number_format($jumlahPembayaranBerhasil, 0, ',', '.') }}</strong>
                    <small>Transaksi berstatus success</small>
                </div>

                <div class="summary-card">
                    <span>E-Ticket Terbit</span>
                    <strong>{{ number_format($jumlahTiket, 0, ',', '.') }}</strong>
                    <small>Jumlah tiket pada acara ini</small>
                </div>

                <div class="summary-card">
                    <span>Total Pembayaran Berhasil</span>
                    <strong>Rp{{ number_format($totalPembayaranBerhasil, 0, ',', '.') }}</strong>
                    <small>Nilai pembayaran sukses</small>
                </div>

                <div class="summary-card">
                    <span>Refund Berhasil</span>
                    <strong>{{ number_format($jumlahRefundBerhasil, 0, ',', '.') }}</strong>
                    <small>Transaksi refund berhasil</small>
                </div>

                <div class="summary-card">
                    <span>Total Refund Berhasil</span>
                    <strong>Rp{{ number_format($totalRefundBerhasil, 0, ',', '.') }}</strong>
                    <small>Nilai refund yang berhasil</small>
                </div>

                <div class="summary-card">
                    <span>Pendapatan Bersih</span>
                    <strong>Rp{{ number_format($pendapatanBersih, 0, ',', '.') }}</strong>
                    <small>Pembayaran sukses dikurangi refund sukses</small>
                </div>

            </div>

            <p class="summary-note">
                Catatan: pembayaran pending, gagal, atau kedaluwarsa tidak
                dihitung sebagai pendapatan. Refund yang masih diproses atau
                gagal juga belum mengurangi pendapatan bersih.
            </p>

        @else

            {{-- JUDUL TAB --}}
            <div class="card-heading">
                @if ($tab === 'pemesanan')
                    <h3>Data Pemesanan</h3>
                    <p>Daftar pemesanan peserta untuk acara ini.</p>
                @elseif ($tab === 'pembayaran')
                    <h3>Data Pembayaran</h3>
                    <p>Riwayat transaksi pembayaran Midtrans.</p>
                @elseif ($tab === 'tiket')
                    <h3>Data E-Ticket</h3>
                    <p>Daftar tiket yang diterbitkan untuk peserta.</p>
                @elseif ($tab === 'refund')
                    <h3>Data Refund</h3>
                    <p>Riwayat pengembalian dana peserta untuk acara ini.</p>
                @endif
            </div>

            {{-- FILTER --}}
            <form
                action="{{ route('admin.transaksi.event', $event->id) }}"
                method="GET"
                class="filter"
            >
                <input type="hidden" name="tab" value="{{ $tab }}">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari berdasarkan kode atau nama..."
                >

                <select name="status">
                    <option value="">Semua Status</option>

                    @if ($tab === 'pemesanan')
                        @foreach (['pending', 'dibayar', 'dibatalkan', 'kedaluwarsa'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach

                    @elseif ($tab === 'pembayaran')
                        @foreach (['pending', 'success', 'failed', 'expired', 'late'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach

                    @elseif ($tab === 'tiket')
                        @foreach (['aktif', 'digunakan', 'dibatalkan'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach

                    @elseif ($tab === 'refund')
                        @foreach (['processing', 'success', 'failed'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    @endif
                </select>

                <button type="submit" class="btn btn-search">
                    Cari / Filter
                </button>

                <a
                    href="{{ route('admin.transaksi.event', ['eventId' => $event->id, 'tab' => $tab]) }}"
                    class="btn btn-reset"
                >
                    Reset
                </a>
            </form>

            <div class="table-wrapper">

                {{-- TABEL PEMESANAN --}}
                @if ($tab === 'pemesanan')
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Pemesanan</th>
                                <th>Peserta</th>
                                <th>Total Harga</th>
                                <th>Status Pemesanan</th>
                                <th>Status Refund</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pemesanan as $item)
                                @php
                                    $pembayaranPertama = $item->pembayaran->first();
                                    $statusRefund = $pembayaranPertama?->status_refund;
                                @endphp

                                <tr>
                                    <td>{{ $pemesanan->firstItem() + $loop->index }}</td>
                                    <td class="primary-text">{{ $item->kode_pemesanan }}</td>
                                    <td>{{ $item->nama_peserta }}</td>
                                    <td class="amount">
                                        Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <span class="status {{ $item->status }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($statusRefund)
                                            <span class="status {{ $statusRefund }}">
                                                {{ ucfirst($statusRefund) }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <a
                                            href="{{ route('admin.pemesanan.show', $item->id) }}"
                                            class="detail"
                                        >
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty">
                                        Belum ada data pemesanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="pagination-area">
                        {{ $pemesanan->links() }}
                    </div>
                @endif

                {{-- TABEL PEMBAYARAN --}}
                @if ($tab === 'pembayaran')
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>ID Transaksi</th>
                                <th>Peserta</th>
                                <th>Metode</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Waktu Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pembayaran as $item)
                                <tr>
                                    <td>{{ $pembayaran->firstItem() + $loop->index }}</td>
                                    <td class="primary-text">
                                        {{ $item->order_id_midtrans ?? '-' }}
                                    </td>
                                    <td>{{ $item->pemesanan?->nama_peserta ?? '-' }}</td>
                                    <td>{{ strtoupper($item->metode_pembayaran ?? '-') }}</td>
                                    <td class="amount">
                                        Rp{{ number_format($item->jumlah_pembayaran ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <span class="status {{ $item->status_pembayaran }}">
                                            {{ ucfirst($item->status_pembayaran ?? '-') }}
                                        </span>
                                    </td>
                                    <td>
                                       {{ waktuWib($item->waktu_pembayaran, 'd-m-Y H:i') }}
                                    </td>
                                    <td>
                                        <a
                                            href="{{ route('admin.pembayaran.show', $item->id) }}"
                                            class="detail"
                                        >
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="empty">
                                        Belum ada data pembayaran.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="pagination-area">
                        {{ $pembayaran->links() }}
                    </div>
                @endif

                {{-- TABEL E-TICKET --}}
                @if ($tab === 'tiket')
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Tiket</th>
                                <th>Nama Pemegang</th>
                                <th>Nama Peserta</th>
                                <th>Status Tiket</th>
                                <th>Waktu Terbit</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($tikets as $tiket)
                                <tr>
                                    <td>{{ $tikets->firstItem() + $loop->index }}</td>
                                    <td class="primary-text">{{ $tiket->kode_tiket }}</td>
                                    <td>{{ $tiket->nama_pemegang }}</td>
                                    <td>
                                        {{ $tiket->detailPemesanan?->pemesanan?->nama_peserta ?? '-' }}
                                    </td>
                                    <td>
                                        <span class="status {{ $tiket->status }}">
                                            {{ ucfirst($tiket->status) }}
                                        </span>
                                    </td>
                                    <td>
                                       {{ waktuWib($tiket->waktu_diterbitkan, 'd-m-Y H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty">
                                        Belum ada e-ticket.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="pagination-area">
                        {{ $tikets->links() }}
                    </div>
                @endif

                {{-- TABEL REFUND --}}
                @if ($tab === 'refund')
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Peserta</th>
                                <th>Kode Pemesanan</th>
                                <th>ID Transaksi</th>
                                <th>ID Refund</th>
                                <th>Jumlah Refund</th>
                                <th>Status Refund</th>
                                <th>Waktu Refund</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($refund as $item)
                                <tr>
                                    <td>{{ $refund->firstItem() + $loop->index }}</td>
                                    <td>{{ $item->pemesanan?->nama_peserta ?? '-' }}</td>
                                    <td class="primary-text">
                                        {{ $item->pemesanan?->kode_pemesanan ?? '-' }}
                                    </td>
                                    <td>{{ $item->order_id_midtrans ?? '-' }}</td>
                                    <td class="primary-text">
                                        {{ $item->refund_id_midtrans ?? '-' }}
                                    </td>
                                    <td class="amount">
                                        Rp{{ number_format($item->jumlah_refund ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <span class="status {{ $item->status_refund }}">
                                            {{ ucfirst($item->status_refund) }}
                                        </span>
                                    </td>
                                    <td>
                                       {{ waktuWib($item->waktu_refund, 'd-m-Y H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="empty">
                                        Belum ada data refund untuk acara ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="pagination-area">
                        {{ $refund->links() }}
                    </div>
                @endif

            </div>

        @endif

    </section>

</main>

</body>
</html>
