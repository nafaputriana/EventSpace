<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembayaran - EventSpace</title>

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
            max-width: 1200px;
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
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .filter {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        input, select, button {
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
        }

        input {
            flex: 1;
            min-width: 220px;
        }

        button {
            background: #1F3A8A;
            color: white;
            border: none;
            cursor: pointer;
        }

        .reset {
            background: #64748b;
            color: white;
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 7px;
            font-size: 14px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        th {
            background: #F1F5F9;
            color: #334155;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            background: #e2e8f0;
            color: #334155;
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

        .detail {
            display: inline-block;
            background: #1F3A8A;
            color: white;
            text-decoration: none;
            padding: 7px 11px;
            border-radius: 6px;
            font-size: 12px;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Data Pembayaran</h1>
    <p class="subtitle">
        Kelola dan pantau transaksi pembayaran tiket EventSpace.
    </p>

    <div class="card">

        <form action="{{ route('admin.pembayaran.index') }}"
              method="GET"
              class="filter">

            <input
                type="text"
                name="search"
                placeholder="Cari ID transaksi Midtrans..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                    Pending
                </option>
                <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>
                    Success
                </option>
                <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>
                    Late
                </option>
                <option value="expire" {{ request('status') == 'expire' ? 'selected' : '' }}>
                    Expire
                </option>
            </select>

            <button type="submit">Cari / Filter</button>

            <a href="{{ route('admin.pembayaran.index') }}"
               class="reset">Reset</a>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Transaksi</th>
                        <th>Peserta</th>
                        <th>Acara</th>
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
                            <td>{{ $loop->iteration + ($pembayaran->currentPage() - 1) * $pembayaran->perPage() }}</td>

                            <td>
                                {{ $item->order_id_midtrans }}
                            </td>

                            <td>
                                {{ $item->pemesanan->nama_peserta ?? '-' }}
                            </td>

                            <td>
                                {{ $item->pemesanan->nama_event ?? '-' }}
                            </td>

                            <td>
                                {{ strtoupper($item->metode_pembayaran ?? '-') }}
                            </td>

                            <td>
                                Rp{{ number_format($item->jumlah_pembayaran, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status {{ $item->status_pembayaran }}">
                                    {{ ucfirst($item->status_pembayaran) }}
                                </span>
                            </td>

                            <td>
                                {{ $item->waktu_pembayaran
                                    ? $item->waktu_pembayaran->format('d-m-Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.pembayaran.show', $item->id) }}"
                                    class="detail">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty">
                                Belum ada data pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $pembayaran->links() }}
        </div>

    </div>
</div>
</body>
</html>