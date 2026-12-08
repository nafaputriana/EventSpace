<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | EventSpace</title>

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
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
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

        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 17px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            background: white;
            color: #1E3A8A;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
            white-space: nowrap;
        }

        .back-button:hover {
            background: #EFF6FF;
            border-color: #1E3A8A;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-success {
            background: #DCFCE7;
            color: #166534;
            border-left: 4px solid #16A34A;
        }

        .alert-error {
            background: #FFE4E6;
            color: #BE123C;
            border-left: 4px solid #E11D48;
        }

        .alert ul {
            margin: 8px 0 0 18px;
        }

        .card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04);
            min-width: 0;
        }

        .card-heading {
            border-left: 5px solid #E11D48;
            padding-left: 13px;
            margin-bottom: 22px;
        }

        .card-heading h2 {
            color: #1E3A8A;
            font-size: 19px;
            margin-bottom: 6px;
        }

        .card-heading p {
            color: #64748B;
            font-size: 13px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .form-group input,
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
        .form-group textarea:focus {
            border-color: #1E3A8A;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.08);
        }

        .form-group textarea {
            min-height: 95px;
            resize: vertical;
            line-height: 1.6;
        }

        .field-error {
            color: #E11D48;
            font-size: 12px;
            margin-top: 7px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #1E3A8A;
            color: white;
            border: none;
            padding: 12px 19px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-primary:hover {
            background: #E11D48;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        thead {
            background: #1E3A8A;
            color: white;
        }

        th {
            padding: 15px 14px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #E2E8F0;
            font-size: 13px;
            color: #475569;
            vertical-align: middle;
            line-height: 1.5;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #FFF8F9;
        }

        .category-name {
            color: #1E3A8A;
            font-weight: bold;
        }

        .description-text {
            max-width: 350px;
            overflow-wrap: anywhere;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
        }

        .action-buttons form {
            margin: 0;
        }

        .btn-edit,
        .btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-edit {
            background: #DBEAFE;
            color: #1D4ED8;
            border: none;
        }

        .btn-edit:hover {
            background: #BFDBFE;
        }

        .btn-delete {
            background: #FFE4E6;
            color: #BE123C;
            border: none;
        }

        .btn-delete:hover {
            background: #FECDD3;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #64748B;
            font-size: 13px;
        }

        .pagination-wrapper {
            margin-top: 20px;
        }

        .pagination-wrapper nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pagination-wrapper nav > div:last-child {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .pagination-wrapper a,
        .pagination-wrapper span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            min-height: 34px;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 12px;
            text-decoration: none;
        }

        .pagination-wrapper a {
            background: white;
            color: #1E3A8A;
            border: 1px solid #E2E8F0;
        }

        .pagination-wrapper a:hover {
            background: #EFF6FF;
        }

        .pagination-wrapper span[aria-current="page"] span {
            background: #1E3A8A;
            color: white;
        }

        .pagination-wrapper svg {
            width: 16px;
            height: 16px;
        }

        /* POPUP EDIT */
        .overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            z-index: 100;
        }

        .edit-card {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: calc(100% - 30px);
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            background: white;
            padding: 25px;
            border-radius: 13px;
            z-index: 101;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.2);
        }

        .edit-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-cancel {
            background: #E2E8F0;
            color: #475569;
            border: none;
            padding: 12px 19px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-cancel:hover {
            background: #CBD5E1;
        }

        @media (max-width: 900px) {
            .main {
                margin-left: 220px;
                padding: 24px 18px;
            }

            .card {
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            .main {
                margin-left: 0;
                padding: 20px 14px;
            }

            .header {
                align-items: flex-start;
            }

            .header h1 {
                font-size: 23px;
            }

            .back-button {
                width: 100%;
            }

            .card {
                padding: 17px;
            }

            .action-buttons {
                flex-wrap: wrap;
            }

            .edit-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <header class="header">
        <div>
            <div class="header-label">PENGELOLAAN EVENTSPACE</div>
            <h1>Kelola Kategori Acara</h1>
            <p>
                Atur kategori untuk mengelompokkan acara
                yang tersedia di EventSpace.
            </p>
        </div>

        <a href="{{ route('admin.event.index') }}" class="back-button">
            ← Kembali ke Manajemen Acara
        </a>
    </header>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM TAMBAH KATEGORI -->
    <section class="card">

        <div class="card-heading">
            <h2>Tambah Kategori</h2>
            <p>Masukkan informasi kategori acara baru.</p>
        </div>

        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nama_kategori">Nama Kategori</label>

                <input
                    type="text"
                    id="nama_kategori"
                    name="nama_kategori"
                    value="{{ old('nama_kategori') }}"
                    placeholder="Masukkan nama kategori"
                    required
                >

                @error('nama_kategori')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>

                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    placeholder="Masukkan deskripsi kategori"
                >{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-primary">
                Simpan Kategori
            </button>
        </form>

    </section>

    <!-- DAFTAR KATEGORI -->
    <section class="card">

        <div class="card-heading">
            <h2>Daftar Kategori</h2>
            <p>Daftar kategori acara yang telah tersedia.</p>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kategori as $item)
                        <tr>
                            <td>
                                {{ $kategori->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="category-name">
                                    {{ $item->nama_kategori }}
                                </span>
                            </td>

                            <td>
                                <div class="description-text">
                                    {{ $item->deskripsi ?: '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <button
                                        type="button"
                                        class="btn-edit"
                                        onclick="editKategori(
                                            {{ $item->id }},
                                            {{ Js::from($item->nama_kategori) }},
                                            {{ Js::from($item->deskripsi ?? '') }}
                                        )"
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
                            <td colspan="4" class="empty-state">
                                Belum ada kategori acara.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $kategori->onEachSide(1)->links() }}
        </div>

    </section>

</main>

<!-- POPUP EDIT KATEGORI -->
<div
    class="overlay"
    id="editOverlay"
    onclick="tutupEdit()"
></div>

<section class="edit-card" id="editCard">

    <div class="card-heading">
        <h2>Edit Kategori</h2>
        <p>Ubah informasi kategori acara.</p>
    </div>

    <form id="editForm" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="editNama">Nama Kategori</label>

            <input
                type="text"
                id="editNama"
                name="nama_kategori"
                required
            >
        </div>

        <div class="form-group">
            <label for="editDeskripsi">Deskripsi</label>

            <textarea
                id="editDeskripsi"
                name="deskripsi"
            ></textarea>
        </div>

        <div class="edit-buttons">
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
        </div>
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
