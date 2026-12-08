<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Acara | EventSpace</title>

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
            margin-bottom: 22px;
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

        .preview {
            display: block;
            width: auto;
            max-width: 260px;
            max-height: 210px;
            object-fit: contain;
            margin: 12px 0;
            border-radius: 9px;
            border: 1px solid #E2E8F0;
            padding: 5px;
            background: white;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 15px;
        }

        .gallery-item {
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 10px;
            background: #F8FAFC;
        }

        .gallery-item img {
            width: 100%;
            height: 135px;
            object-fit: cover;
            border-radius: 7px;
            display: block;
            margin-bottom: 10px;
        }

        .gallery-delete-form {
            margin: 0;
        }

        .delete-button {
            width: 100%;
            padding: 9px;
            border: none;
            border-radius: 7px;
            background: #FFF1F2;
            color: #BE123C;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .delete-button:hover {
            background: #FFE4E6;
        }

        .empty-gallery {
            color: #64748B;
            font-size: 13px;
            padding: 15px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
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


        /* Editor crop poster dengan rasio tetap 4:3 */
        .poster-editor {
            display: none;
            margin-top: 16px;
            padding: 16px;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            background: #F8FAFC;
        }

        .poster-editor.active {
            display: block;
        }

        .poster-crop-frame {
            position: relative;
            width: 100%;
            max-width: 480px;
            aspect-ratio: 4 / 3;
            margin: 12px 0;
            overflow: hidden;
            border: 2px solid #1E3A8A;
            border-radius: 8px;
            background: #0F172A;
            cursor: grab;
            touch-action: none;
            user-select: none;
        }

        .poster-crop-frame:active {
            cursor: grabbing;
        }

        .poster-crop-frame img {
            position: absolute;
            display: block;
            max-width: none;
            max-height: none;
            width: auto;
            height: auto;
            margin: 0;
            padding: 0;
            border: 0;
            border-radius: 0;
            object-fit: fill;
            pointer-events: none;
            user-select: none;
        }

        .poster-crop-help {
            color: #64748B;
            font-size: 12px;
            line-height: 1.5;
            margin: 8px 0 12px;
        }

        .poster-zoom-row {
            display: flex;
            align-items: center;
            gap: 12px;
            max-width: 480px;
            margin: 12px 0;
        }

        .poster-zoom-row input {
            flex: 1;
            min-width: 0;
        }

        .poster-crop-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 12px;
        }

        .poster-crop-actions button {
            padding: 10px 14px;
            border: 0;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .poster-reset-button {
            color: #334155;
            background: #E2E8F0;
        }

        .poster-apply-button {
            color: white;
            background: #1E3A8A;
        }

        .poster-crop-status {
            margin-top: 10px;
            color: #64748B;
            font-size: 12px;
            line-height: 1.5;
        }

        .poster-crop-status.success {
            color: #166534;
        }

        .poster-crop-status.error {
            color: #BE123C;
        }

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

            .gallery {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .gallery-item {
                padding: 8px;
            }

            .gallery-item img {
                height: 110px;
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
        <h1>Edit Acara</h1>
        <p>Perbarui informasi dan media acara yang sudah dibuat.</p>
    </header>

    <section class="form-card">

        <div class="form-heading">
            <h2>Formulir Edit Acara</h2>
            <p>Ubah informasi yang diperlukan, kemudian simpan perubahan.</p>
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

        <form action="{{ route('admin.event.update', $event->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <h3 class="section-title">1. Informasi Utama Acara</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Acara <span class="required">*</span></label>
                    <input type="text"
                           name="nama_event"
                           value="{{ old('nama_event', $event->nama_event) }}"
                           placeholder="Masukkan nama acara"
                           required>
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
                                {{ old('kategori_id', $event->kategori_id) == $kategori->id ? 'selected' : '' }}>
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
                              required>{{ old('deskripsi', $event->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <h3 class="section-title">2. Jadwal dan Lokasi</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Tanggal Acara <span class="required">*</span></label>
                    <input type="date"
                           name="tanggal_event"
                           value="{{ old('tanggal_event', \Carbon\Carbon::parse($event->tanggal_event)->format('Y-m-d')) }}"
                           required>
                    @error('tanggal_event')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Lokasi Acara <span class="required">*</span></label>
                    <input type="text"
                           name="lokasi"
                           value="{{ old('lokasi', $event->lokasi) }}"
                           placeholder="Masukkan lokasi acara"
                           required>
                    @error('lokasi')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Waktu Mulai <span class="required">*</span></label>
                    <input type="time"
                           name="waktu_mulai"
                           value="{{ old('waktu_mulai', substr((string) $event->waktu_mulai, 0, 5)) }}"
                           required>
                    @error('waktu_mulai')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Waktu Selesai <span class="required">*</span></label>
                    <input type="time"
                           name="waktu_selesai"
                           value="{{ old('waktu_selesai', substr((string) $event->waktu_selesai, 0, 5)) }}"
                           required>
                    @error('waktu_selesai')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Penyelenggara <span class="required">*</span></label>
                    <input type="text"
                           name="penyelenggara"
                           value="{{ old('penyelenggara', $event->penyelenggara) }}"
                           placeholder="Masukkan nama penyelenggara"
                           required>
                    @error('penyelenggara')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <h3 class="section-title">3. Syarat dan Ketentuan</h3>

            <div class="form-group">
                <label>Syarat dan Ketentuan</label>
                <textarea name="syarat_ketentuan"
                          placeholder="Tuliskan syarat dan ketentuan acara (opsional)...">{{ old('syarat_ketentuan', $event->syarat_ketentuan) }}</textarea>
                @error('syarat_ketentuan')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <h3 class="section-title">4. Poster Acara</h3>

            <div class="form-group">
                <label>Poster Saat Ini</label>

                @if ($event->poster)
                    <img src="{{ asset('storage/' . $event->poster) }}"
                         alt="Poster acara"
                         class="preview">
                @else
                    <p class="empty-gallery">Belum ada poster acara.</p>
                @endif
            </div>

            <div class="form-group">
                <label for="poster-input">Ganti Poster (Opsional)</label>
                <div class="upload-box">
                    <input type="file"
                           id="poster-input"
                           name="poster"
                           accept=".jpg,.jpeg,.png,.webp">
                    <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB. Gambar baru dapat diatur dalam bingkai 4:3 sebelum disimpan.</small>
                </div>

                <div class="poster-editor" id="poster-editor">
                    <strong>Atur Posisi Poster</strong>
                    <p class="poster-crop-help">Geser gambar di dalam bingkai untuk mengatur posisinya. Gunakan slider untuk memperbesar atau memperkecil gambar. Rasio poster adalah 4:3.</p>

                    <div class="poster-crop-frame" id="poster-crop-frame">
                        <img id="poster-crop-image" alt="Pratinjau crop poster">
                    </div>

                    <div class="poster-zoom-row">
                        <label for="poster-zoom">Zoom</label>
                        <input type="range"
                               id="poster-zoom"
                               min="1"
                               max="3"
                               step="0.01"
                               value="1">
                    </div>

                    <div class="poster-crop-actions">
                        <button type="button"
                                class="poster-reset-button"
                                id="poster-reset">Reset</button>
                        <button type="button"
                                class="poster-apply-button"
                                id="poster-apply">Terapkan Crop</button>
                    </div>

                    <p class="poster-crop-status" id="poster-crop-status">Pilih gambar untuk mulai mengatur crop.</p>
                </div>

                @error('poster')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <h3 class="section-title">5. Tambah Foto Galeri</h3>

            <div class="form-group">
                <label>Upload Foto Galeri (Opsional)</label>
                <div class="upload-box">
                    <input type="file"
                           name="galeri[]"
                           accept=".jpg,.jpeg,.png,.webp"
                           multiple>
                    <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB per gambar.</small>
                </div>
                @error('galeri')
                    <div class="field-error">{{ $message }}</div>
                @enderror
                @error('galeri.*')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="buttons">
                <a href="{{ route('admin.event.index') }}" class="back-button">
                    Kembali
                </a>

                <button type="submit" class="save-button">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </section>

    <section class="form-card">

        <div class="form-heading">
            <h2>Galeri Foto Saat Ini</h2>
            <p>Foto yang sudah tersimpan pada acara ini.</p>
        </div>

        @if ($event->images->count() > 0)

            <div class="gallery">
                @foreach ($event->images as $image)
                    <div class="gallery-item">

                        <img src="{{ asset('storage/' . $image->image_path) }}"
                             alt="Foto galeri acara">

                        <form class="gallery-delete-form"
                              action="{{ route('admin.event.image.destroy', $image->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus foto ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-button">
                                Hapus Foto
                            </button>

                        </form>

                    </div>
                @endforeach
            </div>

        @else
            <p class="empty-gallery">Belum ada foto galeri untuk acara ini.</p>
        @endif

    </section>

</main>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form[action="{{ route('admin.event.update', $event->id) }}"]');
    const input = document.getElementById('poster-input');
    const editor = document.getElementById('poster-editor');
    const frame = document.getElementById('poster-crop-frame');
    const image = document.getElementById('poster-crop-image');
    const zoomInput = document.getElementById('poster-zoom');
    const resetButton = document.getElementById('poster-reset');
    const applyButton = document.getElementById('poster-apply');
    const status = document.getElementById('poster-crop-status');

    if (!form || !input || !editor || !frame || !image) return;

    let imageReady = false;
    let cropApplied = false;
    let naturalWidth = 0;
    let naturalHeight = 0;
    let baseScale = 1;
    let zoom = 1;
    let offsetX = 0;
    let offsetY = 0;
    let renderedWidth = 0;
    let renderedHeight = 0;
    let pointerStartX = 0;
    let pointerStartY = 0;
    let offsetStartX = 0;
    let offsetStartY = 0;
    let dragging = false;
    let selectedFileName = 'poster.jpg';

    function setStatus(message, type = '') {
        status.textContent = message;
        status.className = 'poster-crop-status' + (type ? ' ' + type : '');
    }

    function clampOffsets() {
        const frameWidth = frame.clientWidth;
        const frameHeight = frame.clientHeight;
        const minX = frameWidth - renderedWidth;
        const minY = frameHeight - renderedHeight;

        offsetX = Math.min(0, Math.max(minX, offsetX));
        offsetY = Math.min(0, Math.max(minY, offsetY));
    }

    function renderImage() {
        if (!imageReady) return;

        const frameWidth = frame.clientWidth;
        const frameHeight = frame.clientHeight;

        baseScale = Math.max(frameWidth / naturalWidth, frameHeight / naturalHeight);
        renderedWidth = naturalWidth * baseScale * zoom;
        renderedHeight = naturalHeight * baseScale * zoom;

        const centeredX = (frameWidth - renderedWidth) / 2;
        const centeredY = (frameHeight - renderedHeight) / 2;

        if (offsetX === null || offsetY === null) {
            offsetX = centeredX;
            offsetY = centeredY;
        }

        clampOffsets();

        image.style.width = renderedWidth + 'px';
        image.style.height = renderedHeight + 'px';
        image.style.left = offsetX + 'px';
        image.style.top = offsetY + 'px';
    }

    function resetCrop() {
        zoom = 1;
        offsetX = null;
        offsetY = null;
        zoomInput.value = '1';
        renderImage();
        cropApplied = false;
        setStatus('Posisi crop direset. Klik Terapkan Crop jika sudah sesuai.');
    }

    input.addEventListener('change', function () {
        const file = input.files && input.files[0];

        cropApplied = false;
        imageReady = false;

        if (!file) {
            editor.classList.remove('active');
            setStatus('Pilih gambar untuk mulai mengatur crop.');
            return;
        }

        if (!file.type.startsWith('image/')) {
            editor.classList.remove('active');
            setStatus('File yang dipilih bukan gambar.', 'error');
            return;
        }

        selectedFileName = file.name.replace(/\.[^.]+$/, '') + '.jpg';
        const objectUrl = URL.createObjectURL(file);

        image.onload = function () {
            naturalWidth = image.naturalWidth;
            naturalHeight = image.naturalHeight;
            imageReady = true;
            zoom = 1;
            offsetX = null;
            offsetY = null;
            zoomInput.value = '1';
            editor.classList.add('active');
            renderImage();
            setStatus('Atur posisi gambar, lalu klik Terapkan Crop.');
            URL.revokeObjectURL(objectUrl);
        };

        image.onerror = function () {
            editor.classList.remove('active');
            setStatus('Gambar tidak dapat dibaca. Coba pilih file gambar lain.', 'error');
            URL.revokeObjectURL(objectUrl);
        };

        image.src = objectUrl;
    });

    zoomInput.addEventListener('input', function () {
        if (!imageReady) return;

        const oldZoom = zoom;
        const centerX = frame.clientWidth / 2;
        const centerY = frame.clientHeight / 2;

        zoom = Number(zoomInput.value);
        const ratio = zoom / oldZoom;

        offsetX = centerX - (centerX - offsetX) * ratio;
        offsetY = centerY - (centerY - offsetY) * ratio;

        renderImage();
        cropApplied = false;
        setStatus('Pengaturan berubah. Klik Terapkan Crop setelah selesai.');
    });

    resetButton.addEventListener('click', resetCrop);

    frame.addEventListener('pointerdown', function (event) {
        if (!imageReady) return;
        dragging = true;
        pointerStartX = event.clientX;
        pointerStartY = event.clientY;
        offsetStartX = offsetX;
        offsetStartY = offsetY;
        frame.setPointerCapture(event.pointerId);
    });

    frame.addEventListener('pointermove', function (event) {
        if (!dragging || !imageReady) return;

        offsetX = offsetStartX + (event.clientX - pointerStartX);
        offsetY = offsetStartY + (event.clientY - pointerStartY);
        clampOffsets();
        image.style.left = offsetX + 'px';
        image.style.top = offsetY + 'px';
        cropApplied = false;
    });

    function stopDragging() {
        dragging = false;
    }

    frame.addEventListener('pointerup', stopDragging);
    frame.addEventListener('pointercancel', stopDragging);
    frame.addEventListener('lostpointercapture', stopDragging);

    applyButton.addEventListener('click', function () {
        if (!imageReady) {
            setStatus('Pilih gambar terlebih dahulu.', 'error');
            return;
        }

        const outputWidth = 1200;
        const outputHeight = 900;
        const frameWidth = frame.clientWidth;
        const frameHeight = frame.clientHeight;
        const scale = baseScale * zoom;

        const sourceX = Math.max(0, -offsetX / scale);
        const sourceY = Math.max(0, -offsetY / scale);
        const sourceWidth = Math.min(naturalWidth - sourceX, frameWidth / scale);
        const sourceHeight = Math.min(naturalHeight - sourceY, frameHeight / scale);

        const canvas = document.createElement('canvas');
        canvas.width = outputWidth;
        canvas.height = outputHeight;

        const context = canvas.getContext('2d');
        context.drawImage(
            image,
            sourceX,
            sourceY,
            sourceWidth,
            sourceHeight,
            0,
            0,
            outputWidth,
            outputHeight
        );

        canvas.toBlob(function (blob) {
            if (!blob) {
                setStatus('Crop gagal diproses. Silakan coba lagi.', 'error');
                return;
            }

            const croppedFile = new File([blob], selectedFileName, {
                type: 'image/jpeg',
                lastModified: Date.now()
            });

            const transfer = new DataTransfer();
            transfer.items.add(croppedFile);
            input.files = transfer.files;

            cropApplied = true;
            setStatus('Crop berhasil diterapkan. Poster hasil crop akan dikirim saat perubahan disimpan.', 'success');
        }, 'image/jpeg', 0.92);
    });

    form.addEventListener('submit', function (event) {
        if (input.files && input.files.length > 0 && !cropApplied) {
            event.preventDefault();
            setStatus('Klik Terapkan Crop terlebih dahulu sebelum menyimpan perubahan.', 'error');
            editor.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
});
</script>

</body>
</html>
