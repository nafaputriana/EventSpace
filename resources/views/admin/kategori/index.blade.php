<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - EventSpace</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F1F5F9;
            color: #1E293B;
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

        .card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .card h3 {
            color: #1E3A8A;
            font-size: 19px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-size: 14px;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #1E3A8A;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        button {
            border: none;
            border-radius: 7px;
            padding: 11px 18px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-primary {
            background: #1E3A8A;
            color: white;
        }

        .btn-primary:hover {
            background: #172554;
        }

        .btn-delete {
            background: #FEE2E2;
            color: #B91C1C;
        }

        .btn-edit {
            background: #DBEAFE;
            color: #1D4ED8;
        }

        .alert-success {
            background: #DCFCE7;
            color: #166534;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #FEE2E2;
            color: #B91C1C;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #E2E8F0;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #F8FAFC;
            color: #475569;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .pagination {
            margin-top: 20px;
        }

        #editCard {
            display: none;
            position: fixed;
            top: 50%;
            left: calc(50% + 122px);
            transform: translate(-50%, -50%);
            width: min(500px, calc(100% - 40px));
            max-height: 85vh;
            overflow-y: auto;
            z-index: 100;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .edit-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,0.45);
            z-index: 99;
        }

        .btn-cancel {
            background: #E2E8F0;
            color: #334155;
            margin-left: 5px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
            }

            #editCard {
                left: 50%;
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

            .card {
                padding: 18px;
            }

            #editCard {
                left: 50%;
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
        <a href="{{ route('admin.kategori.index') }}" class="active">Kategori Acara</a>
        <a href="#">Jenis Tiket</a>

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
        <h1>Kelola Kategori</h1>
        <p>Kelola kategori acara yang tersedia di EventSpace.</p>
    </header>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <section class="card">
        <h3>Tambah Kategori</h3>

        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Kategori</label>
                <input
                    type="text"
                    name="nama_kategori"
                    value="{{ old('nama_kategori') }}"
                    placeholder="Masukkan nama kategori"
                    required
                >
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea
                    name="deskripsi"
                    placeholder="Masukkan deskripsi kategori"
                >{{ old('deskripsi') }}</textarea>
            </div>

            <button type="submit" class="btn-primary">
                Simpan Kategori
            </button>
        </form>
    </section>

    <section class="card">
        <h3>Daftar Kategori</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kategori as $item)
                        <tr>
                            <td>
                                {{ $loop->iteration + ($kategori->currentPage() - 1) * $kategori->perPage() }}
                            </td>

                            <td>{{ $item->nama_kategori }}</td>

                            <td>{{ $item->deskripsi ?: '-' }}</td>

                            <td>
                                <div class="actions">
                                    <button
                                        type="button"
                                        class="btn-edit"
                                        onclick="editKategori({{ $item->id }}, @js($item->nama_kategori), @js($item->deskripsi))"
                                    >
                                        Edit
                                    </button>

                                    <form
                                        action="{{ route('admin.kategori.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;padding:25px;color:#64748B;">
                                Belum ada kategori acara.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $kategori->links() }}
        </div>
    </section>

</main>

<div class="edit-overlay" id="editOverlay"></div>

<section class="card" id="editCard">
    <h3>Edit Kategori</h3>

    <form id="editForm" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" id="editNama" name="nama_kategori" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea id="editDeskripsi" name="deskripsi"></textarea>
        </div>

        <button type="submit" class="btn-primary">
            Simpan Perubahan
        </button>

        <button
            type="button"
            class="btn-cancel"
            onclick="tutupEdit()"
        >
            Batal
        </button>
    </form>
</section>

<script>
    function editKategori(id, nama, deskripsi) {
        const form = document.getElementById('editForm');

        form.action = '/admin/kategori/' + id;

        document.getElementById('editNama').value = nama;
        document.getElementById('editDeskripsi').value = deskripsi || '';

        document.getElementById('editCard').style.display = 'block';
        document.getElementById('editOverlay').style.display = 'block';
    }

    function tutupEdit() {
        document.getElementById('editCard').style.display = 'none';
        document.getElementById('editOverlay').style.display = 'none';
    }
</script>

</body>
</html>
