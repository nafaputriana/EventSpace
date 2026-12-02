<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pemesanan - EventSpace</title>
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

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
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

        .table-wrapper {
            overflow-x: auto;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            background: #e2e8f0;
            color: #334155;
        }

        .detail {
            color: #1F3A8A;
            text-decoration: none;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        .pagination {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">

    <h1>Kelola Pemesanan</h1>
    <p class="subtitle">Daftar transaksi pemesanan tiket EventSpace.</p>

    <div class="card">

        <form action="{{ route('admin.pemesanan.index') }}" method="GET" class="filter">
            <input
                type="text"
                name="search"
                placeholder="Cari kode, peserta, atau acara..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">Semua Status</option>
                @foreach (['pending', 'paid', 'cancelled', 'expired', 'refunded'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Cari</button>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pemesanan</th>
                        <th>Peserta</th>
                        <th>Nama Acara</th>
                        <th>Total Harga</th>
                        <th>Status Pemesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pemesanan as $item)
                        <tr>
                            <td>{{ $pemesanan->firstItem() + $loop->index }}</td>
                            <td>{{ $item->kode_pemesanan }}</td>
                            <td>{{ $item->nama_peserta }}</td>
                            <td>{{ $item->nama_event }}</td>
                            <td>Rp{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="status">
                                    {{ ucfirst($item->status) }}
                                </span>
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
                            <td colspan="7" class="empty">
                                Belum ada data pemesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $pemesanan->links() }}
        </div>

    </div>
</div>
</body>
</html>
