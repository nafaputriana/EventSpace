# EventSpace

**EventSpace** adalah aplikasi berbasis web untuk manajemen dan pemesanan tiket acara. Aplikasi ini menyediakan fasilitas bagi pengelola untuk mengelola acara dan transaksi, serta bagi peserta untuk melihat acara, memesan tiket, melakukan pembayaran QRIS, dan memperoleh e-ticket dengan QR Code.

## Fitur Utama

### Pengunjung dan Peserta
- Melihat daftar dan detail acara.
- Mencari acara.
- Registrasi dan login akun.
- Melakukan pemesanan tiket.
- Memasukkan nama setiap pemegang tiket.
- Melakukan pembayaran melalui QRIS menggunakan Midtrans.
- Melihat riwayat pemesanan dan status pembayaran.
- Mengakses e-ticket dengan QR Code.

### Admin
- Mengelola kategori acara.
- Mengelola acara dan gambar.
- Mengelola pengguna.
- Melihat data pemesanan dan pembayaran.
- Mengelola jenis tiket.
- Melihat dashboard dan ringkasan transaksi.
- Melihat grafik penjualan tiket dan pendapatan.
- Melihat prediksi penjualan menggunakan Moving Average serta evaluasi MAE dan MAPE.
- Melihat dan mengekspor laporan transaksi ke CSV.

## Teknologi yang Digunakan

- PHP 8.3 atau lebih baru
- Laravel 13
- MySQL
- Composer
- Node.js dan npm
- Vite
- Tailwind CSS 4
- Midtrans PHP SDK untuk pembayaran QRIS
- Endroid QR Code untuk pembuatan QR Code e-ticket

## Persyaratan Instalasi

Pastikan perangkat telah memiliki:
- PHP 8.3 atau lebih baru.
- Composer.
- MySQL atau MariaDB.
- Node.js dan npm.
- Git (opsional).

## Cara Instalasi

### 1. Clone Repository

```bash
git clone <URL_REPOSITORY>
cd EventSpace
```

### 2. Instal Dependensi PHP

```bash
composer install
```

### 3. Siapkan File Environment

```bash
cp .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi Database

Buat database MySQL terlebih dahulu, kemudian sesuaikan konfigurasi berikut pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nama database, username, dan password dengan konfigurasi MySQL masing-masing.

### 5. Jalankan Migration

```bash
php artisan migrate
```

Perintah ini membuat tabel-tabel yang diperlukan oleh aplikasi.

### 6. Instal Dependensi Frontend

```bash
npm install
npm run build
```

### 7. Buat Symbolic Link Storage

```bash
php artisan storage:link
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Buka alamat berikut pada browser:

```text
http://127.0.0.1:8000
```

## Konfigurasi Midtrans Sandbox

EventSpace menggunakan Midtrans untuk pembayaran QRIS.

Tambahkan konfigurasi berikut pada file `.env`:

```env
MIDTRANS_SERVER_KEY=isi_server_key_sandbox
MIDTRANS_CLIENT_KEY=isi_client_key_sandbox
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_SIGNATURE_KEY=isi_signature_key
```

Gunakan kredensial Sandbox dari akun Midtrans masing-masing. Jangan menggunakan kredensial produksi untuk pengujian.

Webhook atau Payment Notification URL perlu diarahkan ke endpoint aplikasi:

```text
/midtrans/webhook
```

Untuk pengujian webhook dari lingkungan lokal, diperlukan alamat publik sementara atau konfigurasi tunnel.

## Konfigurasi Email

Aplikasi menyediakan fitur pengiriman tautan reset password melalui email. Konfigurasikan layanan SMTP pada file `.env` sesuai akun email dan penyedia SMTP yang digunakan.

Jangan membagikan password email atau kredensial SMTP.

## Catatan Keamanan

- Jangan mengunggah file `.env` ke repository.
- Jangan membagikan APP_KEY, database password, maupun Midtrans Server Key.
- Gunakan Midtrans Sandbox untuk pengujian.
- Jangan menjalankan transaksi produksi saat pengembangan.
- File `.env.example` hanya berisi contoh konfigurasi tanpa kredensial asli.

## Pengembang

Project ini dikembangkan sebagai bagian dari tugas proyek mata kuliah Pemrograman Web.
