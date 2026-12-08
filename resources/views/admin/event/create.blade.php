<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Acara | EventSpace</title>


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

    .header {
        margin-bottom: 25px;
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

    .form-card {
        width: 100%;
        max-width: 1100px;
        background: white;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04);
    }

    .form-heading {
        border-left: 5px solid #E11D48;
        padding-left: 14px;
        margin-bottom: 25px;
    }

    .form-heading h2 {
        color: #1E3A8A;
        font-size: 19px;
        margin-bottom: 6px;
    }

    .form-heading p {
        font-size: 13px;
        color: #64748B;
        line-height: 1.5;
    }

    .section-title {
        color: #1E3A8A;
        font-size: 15px;
        font-weight: bold;
        margin: 30px 0 18px;
        padding-bottom: 11px;
        border-bottom: 1px solid #E2E8F0;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 20px;
    }

    .form-group {
        margin-bottom: 19px;
        min-width: 0;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 9px;
    }

    .required {
        color: #E11D48;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        display: block;
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #CBD5E1;
        border-radius: 8px;
        background: white;
        color: #334155;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
        outline: none;
        transition: 0.2s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #1E3A8A;
        box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.08);
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
        line-height: 1.6;
    }

    .form-group small {
        display: block;
        color: #64748B;
        font-size: 11px;
        margin-top: 8px;
        line-height: 1.5;
    }

    .upload-box {
        padding: 17px;
        border: 1px dashed #CBD5E1;
        border-radius: 9px;
        background: #F8FAFC;
    }

    .upload-box input {
        background: white;
    }

    .error-box {
        background: #FEF2F2;
        color: #991B1B;
        padding: 15px 18px;
        border: 1px solid #FECACA;
        border-radius: 9px;
        margin-bottom: 23px;
        font-size: 13px;
        line-height: 1.6;
    }

    .error-box ul {
        margin: 10px 0 0 20px;
        line-height: 1.8;
    }

    .field-error {
        color: #E11D48;
        font-size: 12px;
        margin-top: 7px;
    }

    .ticket-intro {
        color: #64748B;
        font-size: 13px;
        line-height: 1.6;
        margin: -7px 0 18px;
    }

    .ticket-card {
        border: 1px solid #E2E8F0;
        border-radius: 11px;
        padding: 20px;
        margin-bottom: 16px;
        background: #F8FAFC;
    }

    .ticket-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .ticket-card-header h4 {
        color: #1E3A8A;
        font-size: 14px;
    }

    .remove-ticket {
        border: 1px solid #FECACA;
        color: #BE123C;
        background: #FFF1F2;
        border-radius: 7px;
        padding: 8px 11px;
        cursor: pointer;
        font-size: 12px;
        font-weight: bold;
    }

    .remove-ticket:hover {
        background: #FFE4E6;
    }

    .add-ticket {
        border: 1px dashed #1E3A8A;
        color: #1E3A8A;
        background: #EFF6FF;
        border-radius: 8px;
        padding: 12px 16px;
        cursor: pointer;
        font-size: 13px;
        font-weight: bold;
        transition: 0.2s;
    }

    .add-ticket:hover {
        background: #DBEAFE;
    }

    .ticket-count {
        font-size: 12px;
        color: #64748B;
        margin-top: 12px;
    }

    .buttons {
        display: flex;
        justify-content: flex-end;
        gap: 11px;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid #E2E8F0;
    }

    .save-button,
    .back-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.2s;
    }

    .save-button {
        background: #1E3A8A;
        color: white;
    }

    .save-button:hover {
        background: #E11D48;
    }

    .back-button {
        background: #E2E8F0;
        color: #334155;
    }

    .back-button:hover {
        background: #CBD5E1;
    }


    /* EDITOR CROP POSTER 4:3 */
    .poster-editor { display: none; margin-top: 18px; }
    .poster-editor p { color: #64748B; font-size: 12px; line-height: 1.5; margin-bottom: 10px; }
    .poster-crop-frame {
        position: relative; width: 100%; max-width: 600px; aspect-ratio: 4 / 3;
        overflow: hidden; margin-top: 10px; background: #0F172A;
        border: 2px solid #1E3A8A; border-radius: 10px;
        cursor: grab; touch-action: none; user-select: none;
    }
    .poster-crop-frame img {
        position: absolute; display: block; max-width: none; max-height: none;
        pointer-events: none; user-select: none;
    }
    .poster-zoom-wrap { width: 100%; max-width: 600px; margin-top: 16px; }
    .poster-zoom-wrap label {
        display: block; color: #334155; font-size: 13px;
        font-weight: bold; margin-bottom: 8px;
    }
    .poster-zoom-wrap input { width: 100%; accent-color: #1E3A8A; }
    .poster-crop-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 14px; }
    .poster-crop-actions button {
        border: 0; border-radius: 8px; padding: 10px 15px;
        font-size: 12px; font-weight: bold; cursor: pointer;
    }
    .poster-reset { color: #334155; background: #E2E8F0; }
    .poster-apply { color: white; background: #1E3A8A; }
    .poster-apply:disabled { opacity: .6; cursor: wait; }
    .poster-crop-status { margin-top: 10px; color: #64748B; font-size: 12px; line-height: 1.5; }

    @media (max-width: 1150px) {
        .form-card {
            max-width: 100%;
        }
    }

    @media (max-width: 900px) {
        .main {
            margin-left: 220px;
            padding: 24px 18px;
        }

        .form-card {
            padding: 20px;
        }
    }

    @media (max-width: 600px) {
        .main {
            margin-left: 0;
            padding: 20px 14px;
        }

        .header h1 {
            font-size: 23px;
        }

        .form-card {
            padding: 16px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-group.full {
            grid-column: auto;
        }

        .ticket-card {
            padding: 15px;
        }

        .buttons {
            flex-direction: column-reverse;
        }

        .save-button,
        .back-button {
            width: 100%;
        }
    }
</style>

</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <header class="header">
        <div class="header-label">PENGELOLAAN EVENTSPACE</div>
        <h1>Tambah Acara</h1>
        <p>Kelola informasi acara, media, kategori, dan jenis tiket dalam satu formulir.</p>
    </header>

    <section class="form-card">

        <div class="form-heading">
            <h2>Formulir Tambah Acara</h2>
            <p>Lengkapi seluruh informasi sebelum menyimpan acara.</p>
        </div>

        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.event.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <h3 class="section-title">1. Informasi Utama Acara</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Acara <span class="required">*</span></label>
                    <input type="text" name="nama_event"
                           value="{{ old('nama_event') }}"
                           placeholder="Masukkan nama acara" required>
                    @error('nama_event')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Kategori Acara <span class="required">*</span></label>
                    <select name="kategori_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Deskripsi Acara <span class="required">*</span></label>
                    <textarea name="deskripsi"
                              placeholder="Jelaskan informasi dan gambaran acara..."
                              required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <h3 class="section-title">2. Jadwal dan Lokasi</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Tanggal Acara <span class="required">*</span></label>
                    <input type="date" name="tanggal_event"
                           value="{{ old('tanggal_event') }}" required>
                    @error('tanggal_event')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Lokasi Acara <span class="required">*</span></label>
                    <input type="text" name="lokasi"
                           value="{{ old('lokasi') }}"
                           placeholder="Masukkan lokasi acara" required>
                    @error('lokasi')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Waktu Mulai <span class="required">*</span></label>
                    <input type="time" name="waktu_mulai"
                           value="{{ old('waktu_mulai') }}" required>
                    @error('waktu_mulai')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Waktu Selesai <span class="required">*</span></label>
                    <input type="time" name="waktu_selesai"
                           value="{{ old('waktu_selesai') }}" required>
                    @error('waktu_selesai')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Penyelenggara <span class="required">*</span></label>
                    <input type="text" name="penyelenggara"
                           value="{{ old('penyelenggara') }}"
                           placeholder="Masukkan nama penyelenggara" required>
                    @error('penyelenggara')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <h3 class="section-title">3. Syarat dan Ketentuan</h3>

            <div class="form-group">
                <label>Syarat dan Ketentuan</label>
                <textarea name="syarat_ketentuan"
                          placeholder="Tuliskan syarat dan ketentuan acara (opsional)...">{{ old('syarat_ketentuan') }}</textarea>
                @error('syarat_ketentuan')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <h3 class="section-title">4. Media Acara</h3>

          <div class="form-group">
                <label>Poster Acara <span class="required">*</span></label>
                <div class="upload-box">
                    <input type="file" id="poster" name="poster"
                           accept=".jpg,.jpeg,.png,.webp" required>
                    <small>
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Atur posisi gambar pada bingkai crop dengan rasio tetap 4:3.
                    </small>
                </div>

                <div id="poster-editor" class="poster-editor">
                    <p>Geser gambar di dalam bingkai untuk mengatur posisi poster. Gunakan slider untuk zoom.</p>
                    <div id="poster-crop-frame" class="poster-crop-frame">
                        <img id="poster-crop-image" alt="Pratinjau crop poster">
                    </div>
                    <div class="poster-zoom-wrap">
                        <label for="poster-zoom">Perbesar / Perkecil</label>
                        <input type="range" id="poster-zoom" min="1" max="3" step="0.01" value="1">
                    </div>
                    <div class="poster-crop-actions">
                        <button type="button" id="poster-reset" class="poster-reset">Atur Ulang</button>
                        <button type="button" id="poster-apply" class="poster-apply">Gunakan Hasil Crop</button>
                    </div>
                    <p id="poster-crop-status" class="poster-crop-status" aria-live="polite">
                        Pilih gambar untuk mulai mengatur poster.
                    </p>
                </div>

                @error('poster')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>



            <div class="form-group">
                <label>Galeri Foto Acara (Opsional)</label>
                <div class="upload-box">
                    <input type="file" name="galeri[]"
                           accept=".jpg,.jpeg,.png,.webp" multiple>
                    <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB per gambar.</small>
                </div>
                @error('galeri')
                    <div class="field-error">{{ $message }}</div>
                @enderror
                @error('galeri.*')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <h3 class="section-title">5. Pengaturan Jenis Tiket</h3>

            <p class="ticket-intro">
                Tambahkan minimal satu jenis tiket. Setiap jenis tiket dapat memiliki harga,
                kuota, dan periode penjualan yang berbeda.
            </p>

            <div id="ticket-container">

                @php
                    $oldTickets = old('jenis_tiket', [
                        [
                            'nama_tiket' => '',
                            'harga' => '',
                            'kuota' => '',
                            'waktu_mulai_jual' => '',
                            'waktu_akhir_jual' => '',
                            'maksimal_pembelian' => '',
                        ]
                    ]);
                @endphp

                @foreach ($oldTickets as $index => $ticket)
                    <div class="ticket-card">
                        <div class="ticket-card-header">
                            <h4 class="ticket-title">Jenis Tiket {{ $index + 1 }}</h4>

                            <button type="button"
                                    class="remove-ticket"
                                    onclick="removeTicket(this)"
                                    style="{{ count($oldTickets) === 1 ? 'display:none' : '' }}"
                                Hapus
                            </button>
                        </div>

                        <div class="form-grid">

                            <div class="form-group">
                                <label>Nama Tiket <span class="required">*</span></label>
                                <input type="text"
                                       name="jenis_tiket[{{ $index }}][nama_tiket]"
                                       value="{{ $ticket['nama_tiket'] ?? '' }}"
                                       placeholder="Contoh: Regular / VIP"
                                       required>
                                @error("jenis_tiket.$index.nama_tiket")
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Harga Tiket (Rp) <span class="required">*</span></label>
                                <input type="number"
                                       name="jenis_tiket[{{ $index }}][harga]"
                                       value="{{ $ticket['harga'] ?? '' }}"
                                       min="0" step="0.01"
                                       placeholder="Contoh: 50000"
                                       required>
                                @error("jenis_tiket.$index.harga")
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Kuota Tiket <span class="required">*</span></label>
                                <input type="number"
                                       name="jenis_tiket[{{ $index }}][kuota]"
                                       value="{{ $ticket['kuota'] ?? '' }}"
                                       min="1"
                                       placeholder="Jumlah tiket tersedia"
                                       required>
                                @error("jenis_tiket.$index.kuota")
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Maksimal Pembelian per Pemesan <span class="required">*</span></label>
                                <input type="number"
                                       name="jenis_tiket[{{ $index }}][maksimal_pembelian]"
                                       value="{{ $ticket['maksimal_pembelian'] ?? '' }}"
                                       min="1"
                                       placeholder="Contoh: 4"
                                       required>
                                @error("jenis_tiket.$index.maksimal_pembelian")
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Mulai Penjualan <span class="required">*</span></label>
                                <input type="datetime-local"
                                       name="jenis_tiket[{{ $index }}][waktu_mulai_jual]"
                                       value="{{ $ticket['waktu_mulai_jual'] ?? '' }}"
                                       required>
                                @error("jenis_tiket.$index.waktu_mulai_jual")
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Akhir Penjualan <span class="required">*</span></label>
                                <input type="datetime-local"
                                       name="jenis_tiket[{{ $index }}][waktu_akhir_jual]"
                                       value="{{ $ticket['waktu_akhir_jual'] ?? '' }}"
                                       required>
                                @error("jenis_tiket.$index.waktu_akhir_jual")
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                @endforeach

            </div>

            <button type="button" class="add-ticket" onclick="addTicket()">
                + Tambah Jenis Tiket
            </button>

            <p class="ticket-count" id="ticket-count">
                {{ count($oldTickets) }} jenis tiket ditambahkan
            </p>

            <div class="buttons">
                <a href="{{ route('admin.event.index') }}" class="back-button">
                    Kembali
                </a>

                <button type="submit" class="save-button">
                    Simpan Acara
                </button>
            </div>

        </form>
    </section>

</main>

<script>

    // EDITOR POSTER RASIO 4:3
    const posterForm = document.querySelector('form');
    const posterInput = document.getElementById('poster');
    const posterEditor = document.getElementById('poster-editor');
    const cropFrame = document.getElementById('poster-crop-frame');
    const cropImage = document.getElementById('poster-crop-image');
    const zoomInput = document.getElementById('poster-zoom');
    const resetButton = document.getElementById('poster-reset');
    const applyButton = document.getElementById('poster-apply');
    const cropStatus = document.getElementById('poster-crop-status');

    let posterScale = 1;
    let baseScale = 1;
    let imageX = 0;
    let imageY = 0;
    let startX = 0;
    let startY = 0;
    let dragging = false;
    let cropApplied = false;
    let originalPosterFile = null;
    let posterObjectUrl = null;

    function limitPosterPosition() {
        const fw = cropFrame.clientWidth;
        const fh = cropFrame.clientHeight;
        const iw = cropImage.naturalWidth * posterScale;
        const ih = cropImage.naturalHeight * posterScale;
        imageX = Math.min(0, Math.max(fw - iw, imageX));
        imageY = Math.min(0, Math.max(fh - ih, imageY));
    }

    function updatePosterPosition() {
        limitPosterPosition();
        cropImage.style.width = (cropImage.naturalWidth * posterScale) + 'px';
        cropImage.style.height = (cropImage.naturalHeight * posterScale) + 'px';
        cropImage.style.left = imageX + 'px';
        cropImage.style.top = imageY + 'px';
    }

    function resetPosterCrop() {
        if (!cropImage.naturalWidth || !cropImage.naturalHeight) return;
        const fw = cropFrame.clientWidth;
        const fh = cropFrame.clientHeight;
        baseScale = Math.max(fw / cropImage.naturalWidth, fh / cropImage.naturalHeight);
        posterScale = baseScale;
        imageX = (fw - cropImage.naturalWidth * posterScale) / 2;
        imageY = (fh - cropImage.naturalHeight * posterScale) / 2;
        zoomInput.value = 1;
        cropApplied = false;
        cropStatus.textContent = 'Geser gambar dan atur zoom, lalu tekan Gunakan Hasil Crop.';
        updatePosterPosition();
    }

    posterInput.addEventListener('change', function () {
        const file = this.files && this.files[0];
        cropApplied = false;
        originalPosterFile = file || null;

        if (!file) {
            posterEditor.style.display = 'none';
            return;
        }
        if (!file.type.startsWith('image/')) {
            cropStatus.textContent = 'File harus berupa gambar.';
            this.value = '';
            originalPosterFile = null;
            posterEditor.style.display = 'none';
            return;
        }

        if (posterObjectUrl) URL.revokeObjectURL(posterObjectUrl);
        posterObjectUrl = URL.createObjectURL(file);

        cropImage.onload = function () {
            posterEditor.style.display = 'block';
            resetPosterCrop();
        };
        cropImage.onerror = function () {
            cropStatus.textContent = 'Gambar tidak dapat dibuka. Silakan pilih gambar lain.';
            posterEditor.style.display = 'none';
        };
        cropImage.src = posterObjectUrl;
    });

    zoomInput.addEventListener('input', function () {
        if (!cropImage.naturalWidth) return;
        const fw = cropFrame.clientWidth;
        const fh = cropFrame.clientHeight;
        const oldScale = posterScale;
        const newScale = baseScale * Number(this.value);
        const cx = fw / 2;
        const cy = fh / 2;
        imageX = cx - (cx - imageX) * (newScale / oldScale);
        imageY = cy - (cy - imageY) * (newScale / oldScale);
        posterScale = newScale;
        cropApplied = false;
        cropStatus.textContent = 'Posisi berubah. Terapkan crop kembali.';
        updatePosterPosition();
    });

    cropFrame.addEventListener('pointerdown', function (event) {
        if (!cropImage.naturalWidth) return;
        const rect = cropFrame.getBoundingClientRect();
        dragging = true;
        startX = event.clientX - rect.left - imageX;
        startY = event.clientY - rect.top - imageY;
        cropFrame.style.cursor = 'grabbing';
        cropFrame.setPointerCapture(event.pointerId);
    });

    cropFrame.addEventListener('pointermove', function (event) {
        if (!dragging) return;
        const rect = cropFrame.getBoundingClientRect();
        imageX = event.clientX - rect.left - startX;
        imageY = event.clientY - rect.top - startY;
        cropApplied = false;
        cropStatus.textContent = 'Posisi berubah. Terapkan crop kembali.';
        updatePosterPosition();
    });

    function stopPosterDragging() {
        dragging = false;
        cropFrame.style.cursor = 'grab';
    }
    cropFrame.addEventListener('pointerup', stopPosterDragging);
    cropFrame.addEventListener('pointercancel', stopPosterDragging);
    resetButton.addEventListener('click', resetPosterCrop);

    applyButton.addEventListener('click', function () {
        if (!posterInput.files.length || !cropImage.naturalWidth) {
            cropStatus.textContent = 'Pilih gambar poster terlebih dahulu.';
            return;
        }

        const canvas = document.createElement('canvas');
        canvas.width = 1200;
        canvas.height = 900;
        const context = canvas.getContext('2d');
        if (!context) {
            cropStatus.textContent = 'Browser tidak mendukung proses crop gambar.';
            return;
        }

        const outputScale = canvas.width / cropFrame.clientWidth;
        context.drawImage(
            cropImage,
            imageX * outputScale,
            imageY * outputScale,
            cropImage.naturalWidth * posterScale * outputScale,
            cropImage.naturalHeight * posterScale * outputScale
        );

        applyButton.disabled = true;
        applyButton.textContent = 'Memproses...';
        canvas.toBlob(function (blob) {
            applyButton.disabled = false;
            applyButton.textContent = 'Gunakan Hasil Crop';

            if (!blob) {
                cropStatus.textContent = 'Gagal memproses gambar. Silakan coba lagi.';
                return;
            }

            const baseName = originalPosterFile
                ? originalPosterFile.name.replace(/\.[^.]+$/, '')
                : 'poster';
            const croppedFile = new File([blob], baseName + '-crop.jpg', {
                type: 'image/jpeg',
                lastModified: Date.now()
            });

            const transfer = new DataTransfer();
            transfer.items.add(croppedFile);
            posterInput.files = transfer.files;
            cropApplied = true;
            cropStatus.textContent = 'Crop berhasil diterapkan. Poster siap disimpan.';
        }, 'image/jpeg', 0.88);
    });

    posterForm.addEventListener('submit', function (event) {
        if (posterInput.files.length && !cropApplied) {
            event.preventDefault();
            cropStatus.textContent = 'Tekan Gunakan Hasil Crop sebelum menyimpan acara.';
            posterEditor.scrollIntoView({ behavior: 'smooth', block: 'center' });
            applyButton.focus();
        }
    });

    window.addEventListener('resize', function () {
        if (cropImage.naturalWidth && posterEditor.style.display !== 'none') {
            resetPosterCrop();
        }
    });

    let ticketIndex = {{ count($oldTickets) }};

    function updateTicketDisplay() {
        const cards = document.querySelectorAll('.ticket-card');
        const count = cards.length;

        cards.forEach((card, index) => {
            card.querySelector('.ticket-title').textContent =
                'Jenis Tiket ' + (index + 1);

            const removeButton = card.querySelector('.remove-ticket');
            removeButton.style.display = count === 1 ? 'none' : 'inline-block';
        });

        document.getElementById('ticket-count').textContent =
            count + ' jenis tiket ditambahkan';
    }

    function addTicket() {
        const container = document.getElementById('ticket-container');
        const card = document.createElement('div');

        card.className = 'ticket-card';

        card.innerHTML = `
            <div class="ticket-card-header">
                <h4 class="ticket-title"></h4>
                <button type="button" class="remove-ticket"
                        onclick="removeTicket(this)">
                    Hapus
                </button>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Tiket <span class="required">*</span></label>
                    <input type="text"
                           name="jenis_tiket[${ticketIndex}][nama_tiket]"
                           placeholder="Contoh: Regular / VIP" required>
                </div>

                <div class="form-group">
                    <label>Harga Tiket (Rp) <span class="required">*</span></label>
                    <input type="number"
                           name="jenis_tiket[${ticketIndex}][harga]"
                           min="0" step="0.01"
                           placeholder="Contoh: 50000" required>
                </div>

                <div class="form-group">
                    <label>Kuota Tiket <span class="required">*</span></label>
                    <input type="number"
                           name="jenis_tiket[${ticketIndex}][kuota]"
                           min="1"
                           placeholder="Jumlah tiket tersedia" required>
                </div>

                <div class="form-group">
                    <label>Maksimal Pembelian per Pemesan <span class="required">*</span></label>
                    <input type="number"
                           name="jenis_tiket[${ticketIndex}][maksimal_pembelian]"
                           min="1"
                           placeholder="Contoh: 4" required>
                </div>

                <div class="form-group">
                    <label>Mulai Penjualan <span class="required">*</span></label>
                    <input type="datetime-local"
                           name="jenis_tiket[${ticketIndex}][waktu_mulai_jual]"
                           required>
                </div>

                <div class="form-group">
                    <label>Akhir Penjualan <span class="required">*</span></label>
                    <input type="datetime-local"
                           name="jenis_tiket[${ticketIndex}][waktu_akhir_jual]"
                           required>
                </div>
            </div>
        `;

        container.appendChild(card);
        ticketIndex++;
        updateTicketDisplay();
    }


    function removeTicket(button) {
        const cards = document.querySelectorAll('.ticket-card');

        if (cards.length <= 1) {
            return;
        }

        button.closest('.ticket-card').remove();
        updateTicketDisplay();
    }

    updateTicketDisplay();
</script>

</body>
</html>
