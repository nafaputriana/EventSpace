<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Acara - EventSpace</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F1F5F9;
            color: #1e293b;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #1E3A8A;
            color: white;
            position: fixed;
            padding: 25px 18px;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .menu {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 7px;
        }

        .menu.active {
            background: #E11D48;
        }

        .main {
            margin-left: 240px;
            padding: 35px;
        }

        h1 {
            color: #1E3A8A;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .form-card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            max-width: 900px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .error {
            color: #E11D48;
            font-size: 13px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button, .back {
            padding: 11px 20px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button {
            background: #1E3A8A;
            color: white;
        }

        .back {
            background: #E2E8F0;
            color: #334155;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">EventSpace</div>

        <a href="{{ route('admin.dashboard') }}" class="menu">Dashboard</a>
        <a href="{{ route('admin.event.index') }}" class="menu active">Kelola Acara</a>
        <a href="{{ route('admin.kategori.index') }}" class="menu">Kategori Acara</a>
        <a href="#" class="menu">Jenis Tiket</a>
        <a href="#" class="menu">Data Pemesanan</a>
        <a href="#" class="menu">Data Pembayaran</a>
        <a href="#" class="menu">Laporan</a>
        <a href="#" class="menu">Data Peserta</a>
    </aside>

    <main class="main">
        <h1>Tambah Acara</h1>
        <p class="subtitle">Masukkan informasi acara yang akan dibuat.</p>

        <div class="form-card">

            @if ($errors->any())
                <div style="background:#FEE2E2; padding:15px; border-radius:6px; margin-bottom:20px; color:#991B1B;">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul style="margin:10px 0 0 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.event.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Nama Acara</label>
                    <input type="text" name="nama_event" value="{{ old('nama_event') }}" required>
                </div>

                <div class="form-group">
                    <label>Kategori Acara</label>
                    <select name="kategori_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Deskripsi Acara</label>
                    <textarea name="deskripsi" required>{{ old('deskripsi') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Tanggal Acara</label>
                    <input type="date" name="tanggal_event" value="{{ old('tanggal_event') }}" required>
                </div>

                <div class="form-group">
                    <label>Waktu Mulai</label>
                    <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai') }}" required>
                </div>

                <div class="form-group">
                    <label>Waktu Selesai</label>
                    <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai') }}" required>
                </div>

                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi') }}" required>
                </div>

                <div class="form-group">
                    <label>Penyelenggara</label>
                    <input type="text" name="penyelenggara" value="{{ old('penyelenggara') }}" required>
                </div>

                <div class="form-group">
                    <label>Syarat dan Ketentuan</label>
                    <textarea name="syarat_ketentuan">{{ old('syarat_ketentuan') }}</textarea>
                </div>

                <div class="form-group">
                <label>Poster Acara</label>
                <input type="file" name="poster" accept=".jpg,.jpeg,.png,.webp" required>
                <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                </div>

                <div class="form-group">
                <label>Galeri Foto Acara (Opsional)</label>
                <input type="file" name="galeri[]" accept=".jpg,.jpeg,.png,.webp" multiple>
                <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB per gambar.</small>
                 </div>

                <div class="buttons">
                    <button type="submit">Simpan Acara</button>
                    <a href="{{ route('admin.event.index') }}" class="back">Kembali</a>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
