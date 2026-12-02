<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Acara - EventSpace</title>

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

        .preview {
            max-width: 220px;
            max-height: 180px;
            object-fit: contain;
            display: block;
            margin: 10px 0;
            border-radius: 6px;
        }

        .gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 10px;
        }

        .gallery img {
            width: 150px;
            height: 110px;
            object-fit: cover;
            border-radius: 6px;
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
        <h1>Edit Acara</h1>
        <p class="subtitle">Perbarui informasi acara yang sudah dibuat.</p>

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

            <form action="{{ route('admin.event.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Acara</label>
                    <input type="text" name="nama_event" value="{{ old('nama_event', $event->nama_event) }}" required>
                </div>

                <div class="form-group">
                    <label>Kategori Acara</label>
                    <select name="kategori_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $event->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Deskripsi Acara</label>
                    <textarea name="deskripsi" required>{{ old('deskripsi', $event->deskripsi) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Tanggal Acara</label>
                    <input type="date" name="tanggal_event" value="{{ old('tanggal_event', $event->tanggal_event) }}" required>
                </div>

                <div class="form-group">
                    <label>Waktu Mulai</label>
                    <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai', $event->waktu_mulai) }}" required>
                </div>

                <div class="form-group">
                    <label>Waktu Selesai</label>
                    <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai', $event->waktu_selesai) }}" required>
                </div>

                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $event->lokasi) }}" required>
                </div>

                <div class="form-group">
                    <label>Penyelenggara</label>
                    <input type="text" name="penyelenggara" value="{{ old('penyelenggara', $event->penyelenggara) }}" required>
                </div>

                <div class="form-group">
                    <label>Syarat dan Ketentuan</label>
                    <textarea name="syarat_ketentuan">{{ old('syarat_ketentuan', $event->syarat_ketentuan) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Poster Acara Saat Ini</label>

                    @if ($event->poster)
                        <img src="{{ asset('storage/' . $event->poster) }}" alt="Poster acara" class="preview">
                    @else
                        <p>Belum ada poster.</p>
                    @endif

                    <label>Ganti Poster (Opsional)</label>
                    <input type="file" name="poster" accept=".jpg,.jpeg,.png,.webp">
                    <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                </div>

                <div class="form-group">
                    <label>Galeri Foto Saat Ini</label>

                   <div class="gallery">
    @forelse ($event->images as $image)
        <div style="border:1px solid #CBD5E1; padding:10px; border-radius:8px;">
            <img src="{{ asset('storage/' . $image->image_path) }}"
                 alt="Foto galeri acara">

            <form action="{{ route('admin.event.image.destroy', $image->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                @csrf
                @method('DELETE')

                <button type="submit"
                        style="background:#E11D48; margin-top:8px; width:100%;">
                    Hapus Foto
                </button>
            </form>
        </div>
    @empty
        <p>Belum ada foto galeri.</p>
    @endforelse
</div>
                </div>

                <div class="form-group">
                    <label>Tambah Foto Galeri (Opsional)</label>
                    <input type="file" name="galeri[]" accept=".jpg,.jpeg,.png,.webp" multiple>
                    <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB per gambar.</small>
                </div>

                <div class="buttons">
                    <button type="submit">Simpan Perubahan</button>
                    <a href="{{ route('admin.event.index') }}" class="back">Kembali</a>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
