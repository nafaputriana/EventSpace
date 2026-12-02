<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - EventSpace</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F1F5F9;
            color: #1E293B;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            color: #1F3A8A;
            margin-bottom: 6px;
        }

        .subtitle {
            color: #64748B;
            font-size: 14px;
        }

        .button {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .button-primary {
            background: #1F3A8A;
            color: white;
        }

        .button-green {
            background: #15803D;
            color: white;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 22px;
        }

        .summary .card h2 {
            color: #1F3A8A;
            margin-top: 12px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            align-items: end;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            background: white;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th, td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #E2E8F0;
            font-size: 13px;
        }

        th {
            background: #F8FAFC;
            color: #475569;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            background: #E2E8F0;
            color: #334155;
        }

        .status-dibayar {
            background: #DCFCE7;
            color: #166534;
        }

        .status-pending {
            background: #FEF3C7;
            color: #92400E;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <div>
            <h1>Laporan Transaksi</h1>
            <p class="subtitle">Ringkasan dan data transaksi pemesanan EventSpace</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="button button-primary">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="summary">
        <div class="card">
            <p class="subtitle">Total Transaksi</p>
            <h2>{{ number_format($totalTransaksi, 0, ',', '.') }}</h2>
        </div>

        <div class="card">
            <p class="subtitle">Total Pendapatan dari Pemesanan Dibayar</p>
            <h2>Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-bottom: 18px;">Filter Laporan</h3>

        <form method="GET" action="{{ route('admin.laporan.index') }}">
            <div class="filter-grid">
                <div>
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                        value="{{ request('tanggal_mulai') }}">
                </div>

                <div>
                    <label for="tanggal_selesai">Tanggal Selesai</label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                        value="{{ request('tanggal_selesai') }}">
                </div>

                <div>
                    <label for="status">Status Pemesanan</label>
                    
            <select name="status" id="status">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="dibayar" {{ request('status') == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                <option value="kedaluwarsa" {{ request('status') == 'kedaluwarsa' ? 'selected' : '' }}>Kedaluwarsa</option>
                <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
            </select>

                </div>

                <div>
                    <button type="submit" class="button button-primary">
                        Terapkan Filter
                    </button>

                    <a href="{{ route('admin.laporan.index') }}" class="button"
                        style="background: #E2E8F0; color: #334155;">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px;">
            <h3>Data Transaksi</h3>

            <a href="{{ route('admin.laporan.export', request()->query()) }}"
                class="button button-green">
                Export CSV
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pemesanan</th>
                        <th>Peserta</th>
                        <th>Nama Acara</th>
                        <th>Tanggal Pemesanan</th>
                        <th>Total Harga</th>
                        <th>Status Pemesanan</th>
                        <th>Status Pembayaran</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($laporan as $index => $item)
                        @php
                            $pembayaran = $item->pembayaran->first();
                        @endphp

                        <tr>
                            <td>{{ $laporan->firstItem() + $index }}</td>
                            <td>{{ $item->kode_pemesanan }}</td>
                            <td>{{ $item->nama_peserta }}</td>
                            <td>{{ $item->nama_event }}</td>
                            <td>{{ $item->created_at?->format('d-m-Y H:i') }}</td>
                            <td>Rp{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="status {{ $item->status == 'dibayar' ? 'status-dibayar' : ($item->status == 'pending' ? 'status-pending' : '') }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                                {{ $pembayaran->status_pembayaran ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 30px;">
                                Belum ada data transaksi yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $laporan->links() }}
        </div>
    </div>

</div>
</body>
</html>
