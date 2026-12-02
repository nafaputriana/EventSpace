<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jenis Tiket - EventSpace</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F1F5F9;
            color: #111827;
        }

        .sidebar {
            position: fixed;
            width: 245px;
            height: 100vh;
            background: #1E3A8A;
            padding: 30px 20px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 45px;
        }

        .menu-title {
            font-size: 12px;
            color: #CBD5E1;
            margin: 25px 0 12px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 7px;
            font-size: 14px;
        }

        .menu a.active,
        .menu a:hover {
            background: rgba(255,255,255,0.16);
        }

        .logout {
            margin-top: 25px;
        }

        .logout button {
            width: 100%;
            padding: 12px;
            background: #E11D48;
            color: white;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
            min-width: 0;
        }

        .header {
            margin-bottom: 28px;
        }

        .header h1 {
            color: #1E3A8A;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748B;
            font-size: 14px;
        }

        .content {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .content-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .content-top h2 {
            color: #1E3A8A;
            font-size: 19px;
        }

        .add-button {
            display: inline-block;
            background: #E11D48;
            color: white;
            padding: 11px 16px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }

        .add-button:hover {
            background: #BE123C;
        }

        .alert-success {
            background: #DCFCE7;
            color: #166534;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #E2E8F0;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #F8FAFC;
            color: #475569;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748B;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            color: #1E3A8A;
            text-decoration: none;
            padding: 6px 10px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .content {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">EventSpace</div>

    <nav class="menu">
        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.event.index') }}">Kelola Acara</a>
        <a href="{{ route('admin.kategori.index') }}">Kategori Acara</a>
        <a href="{{ route('admin.jenis-tiket.index') }}" class="active">Jenis Tiket</a>

        <div class="menu-title">Transaksi</div>
        <a href="#">Data Pemesanan</a>
        <a href="#">Data Pembayaran</a>
        <a href="#">Laporan</a>

        <div class="menu-title">Pengaturan</div>
        <a href="#">Data Peserta</a>
    </nav>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
</aside>

<main class="main">

    <header class="header">
        <h1>Kelola Jenis Tiket</h1>
        <p>Kelola harga, kuota, dan periode penjualan tiket setiap acara.</p>
    </header>

    <section class="content">

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
    <div class="alert-error">
        {{ session('error') }}
    </div>
@endif

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="content-top">
            <h2>Daftar Jenis Tiket</h2>

            <a href="{{ route('admin.jenis-tiket.create') }}" class="add-button">
                + Tambah Jenis Tiket
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Acara</th>
                        <th>Jenis Tiket</th>
                        <th>Harga</th>
                        <th>Kuota Awal</th>
                        <th>Kuota Tersedia</th>
                        <th>Mulai Penjualan</th>
                        <th>Akhir Penjualan</th>
                        <th>Maks. Pembelian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($jenisTiket as $index => $item)
                        <tr>
                            <td>{{ $jenisTiket->firstItem() + $index }}</td>
                            <td>{{ $item->event->nama_event ?? '-' }}</td>
                            <td>{{ $item->nama_tiket }}</td>
                            <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->kuota }}</td>
                            <td>{{ $item->kuota_tersedia }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->waktu_mulai_jual)->format('d-m-Y H:i') }}
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->waktu_akhir_jual)->format('d-m-Y H:i') }}
                            </td>
                            <td>{{ $item->maksimal_pembelian }} tiket</td>
                            <td>
    <a href="{{ route('admin.jenis-tiket.edit', $item->id) }}"
       style="background:#1E3A8A;color:white;padding:7px 10px;border-radius:5px;text-decoration:none;font-size:12px;">
        Edit
    </a>

    <form action="{{ route('admin.jenis-tiket.destroy', $item->id) }}"
          method="POST"
          style="display:inline;"
          onsubmit="return confirm('Yakin ingin menghapus jenis tiket ini?');">
        @csrf
        @method('DELETE')

        <button type="submit"
                style="background:#E11D48;color:white;padding:7px 10px;border:none;border-radius:5px;font-size:12px;cursor:pointer;">
            Hapus
        </button>
    </form>
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="empty">
                                Belum ada jenis tiket yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $jenisTiket->links() }}
        </div>

    </section>

</main>

</body>
</html>
