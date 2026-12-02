<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jenis Tiket - EventSpace</title>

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
            max-width: 850px;
        }

        .content h2 {
            color: #1E3A8A;
            font-size: 19px;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #334155;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #1E3A8A;
        }

        .error {
            color: #DC2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn-primary {
            background: #E11D48;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-primary:hover {
            background: #BE123C;
        }

        .btn-secondary {
            background: #E2E8F0;
            color: #334155;
            padding: 12px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .form-note {
            background: #EFF6FF;
            color: #1E40AF;
            padding: 13px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 22px;
            line-height: 1.5;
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
                padding: 18px;
            }

            .button-group {
                flex-wrap: wrap;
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
        <a href="{{ route('admin.pemesanan.index') }}">Data Pemesanan</a>
        <a href="{{ route('admin.pembayaran.index') }}">Data Pembayaran</a>
        <a href="{{ route('admin.tiket.index') }}">Data Tiket</a>
        <a href="#">Laporan</a>

        <div class="menu-title">Pengaturan</div>
        <a href="{{ route('admin.pengguna.index') }}">Data Peserta</a>
    </nav>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
</aside>

<main class="main">

    <header class="header">
        <h1>Edit Jenis Tiket</h1>
        <p>Perbarui informasi harga, kuota, dan periode penjualan tiket.</p>
    </header>

    <section class="content">

        <h2>Formulir Edit Jenis Tiket</h2>

        <div class="form-note">
            Kuota tersedia akan disesuaikan otomatis berdasarkan jumlah tiket
            yang sudah terjual. Kuota awal tidak boleh lebih kecil daripada
            jumlah tiket yang sudah terjual.
        </div>

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.jenis-tiket.update', $jenisTiket->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Acara</label>
                <select name="event_id" required>
                    <option value="">-- Pilih Acara --</option>

                    @foreach($events as $event)
                        <option value="{{ $event->id }}"
                            {{ old('event_id', $jenisTiket->event_id) == $event->id ? 'selected' : '' }}>
                            {{ $event->nama_event }}
                        </option>
                    @endforeach
                </select>

                @error('event_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Jenis Tiket</label>
                <input type="text"
                    name="nama_tiket"
                    value="{{ old('nama_tiket', $jenisTiket->nama_tiket) }}"
                    required>

                @error('nama_tiket')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Harga Tiket (Rp)</label>
                <input type="number"
                    name="harga"
                    min="0"
                    step="1"
                    value="{{ old('harga', $jenisTiket->harga) }}"
                    required>

                @error('harga')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Kuota Awal</label>
                <input type="number"
                    name="kuota"
                    min="1"
                    value="{{ old('kuota', $jenisTiket->kuota) }}"
                    required>

                @error('kuota')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Mulai Penjualan</label>
                <input type="datetime-local"
                    name="waktu_mulai_jual"
                    value="{{ old('waktu_mulai_jual', \Carbon\Carbon::parse($jenisTiket->waktu_mulai_jual)->format('Y-m-d\TH:i')) }}"
                    required>

                @error('waktu_mulai_jual')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Akhir Penjualan</label>
                <input type="datetime-local"
                    name="waktu_akhir_jual"
                    value="{{ old('waktu_akhir_jual', \Carbon\Carbon::parse($jenisTiket->waktu_akhir_jual)->format('Y-m-d\TH:i')) }}"
                    required>

                @error('waktu_akhir_jual')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Maksimal Pembelian per Pemesanan</label>
                <input type="number"
                    name="maksimal_pembelian"
                    min="1"
                    value="{{ old('maksimal_pembelian', $jenisTiket->maksimal_pembelian) }}"
                    required>

                @error('maksimal_pembelian')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="button-group">
                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.jenis-tiket.index') }}" class="btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </section>

</main>

</body>
</html>
