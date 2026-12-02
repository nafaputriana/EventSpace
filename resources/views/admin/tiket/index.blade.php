<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tiket - EventSpace</title>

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
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        input, select, button {
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
        }

        input {
            flex: 1;
            min-width: 200px;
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
            font-size: 13px;
        }

        th, td {
            padding: 13px 10px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #F1F5F9;
            color: #334155;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #e2e8f0;
            font-size: 12px;
        }

        .aktif {
            background: #dcfce7;
            color: #166534;
        }

        .digunakan {
            background: #dbeafe;
            color: #1e40af;
        }

        .dibatalkan {
            background: #fee2e2;
            color: #991b1b;
        }

        .pagination {
            margin-top: 20px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #1F3A8A;
            text-decoration: none;
        }

        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .card {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('admin.dashboard') }}" class="back">
        &larr; Kembali ke Dashboard
    </a>

    <h1>Data Tiket</h1>
    <p class="subtitle">Daftar e-ticket yang telah diterbitkan kepada peserta.</p>

    <div class="card">

        <form method="GET" action="{{ route('admin.tiket.index') }}">
            <input
                type="text"
                name="search"
                placeholder="Cari kode tiket atau nama pemegang..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="digunakan" {{ request('status') == 'digunakan' ? 'selected' : '' }}>Digunakan</option>
                <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>

            <button type="submit">Cari / Filter</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Tiket</th>
                    <th>Nama Pemegang</th>
                    <th>Nama Peserta</th>
                    <th>Nama Acara</th>
                    <th>Status Tiket</th>
                    <th>Waktu Terbit</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($tikets as $tiket)
                    <tr>
                        <td>{{ $loop->iteration + ($tikets->currentPage() - 1) * $tikets->perPage() }}</td>
                        <td>{{ $tiket->kode_tiket }}</td>
                        <td>{{ $tiket->nama_pemegang }}</td>
                        <td>{{ $tiket->detailPemesanan->pemesanan->nama_peserta ?? '-' }}</td>
                        <td>{{ $tiket->detailPemesanan->pemesanan->nama_event ?? '-' }}</td>
                        <td>
                            <span class="status {{ $tiket->status }}">
                                {{ ucfirst($tiket->status) }}
                            </span>
                        </td>
                        <td>
                            {{ $tiket->waktu_diterbitkan
                                ? $tiket->waktu_diterbitkan->format('d-m-Y H:i')
                                : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:25px;">
                            Belum ada data tiket.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $tikets->links() }}
        </div>

    </div>
</div>
</body>
</html>
