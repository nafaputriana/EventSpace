<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - {{ $event->nama_event }} | EventSpace</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #F1F5F9;
            color: #1E293B;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            min-height: 78px;
            padding: 12px 7%;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.06);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #1E3A8A;
            font-size: 23px;
            font-weight: bold;
            text-decoration: none;
        }

        .brand-icon {
            width: 34px;
            height: 42px;
            flex-shrink: 0;
        }

        .brand-icon svg {
            width: 100%;
            height: 100%;
        }

        /* KONTEN UTAMA */
        .main {
            max-width: 1250px;
            margin: 35px auto 60px;
            padding: 0 25px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 25px;
            color: #1E3A8A;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.2s;
        }

        .back-link:hover {
            color: #E11D48;
        }

        /* HEADER HALAMAN */
        .page-header {
            margin-bottom: 27px;
            padding-bottom: 20px;
            border-bottom: 2px solid #FBCFE8;
        }

        .header-label {
            display: inline-block;
            background: #FFE4E6;
            color: #E11D48;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.8px;
            margin-bottom: 12px;
        }

        .page-title {
            color: #1E3A8A;
            font-size: 29px;
            margin-bottom: 9px;
        }

        .subtitle {
            color: #64748B;
            font-size: 14px;
            line-height: 1.7;
        }

        /* LAYOUT CHECKOUT */
        .checkout-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(320px, 1fr);
            gap: 22px;
            align-items: start;
        }

        .checkout-left {
            min-width: 0;
        }

        /* CARD */
        .card {
            background: white;
            padding: 26px;
            border-radius: 13px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
            margin-bottom: 22px;
            min-width: 0;
        }

        .card-heading {
            border-left: 5px solid #E11D48;
            padding-left: 13px;
            margin-bottom: 21px;
        }

        .card h2 {
            color: #1E3A8A;
            font-size: 19px;
            margin-bottom: 18px;
        }

        .card-heading h2 {
            margin-bottom: 6px;
        }

        .card-heading p {
            color: #64748B;
            font-size: 13px;
            line-height: 1.6;
        }

        /* INFORMASI ACARA */
        .event-name {
            color: #1E3A8A;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 13px;
            line-height: 1.4;
        }

        .event-info {
            color: #64748B;
            font-size: 14px;
            line-height: 1.9;
        }

        .event-info p {
            margin-bottom: 3px;
        }

        /* PILIHAN TIKET */
        .ticket-item {
            border: 1px solid #DCE5F1;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 16px;
            transition: 0.2s;
            background: white;
        }

        .ticket-item:last-child {
            margin-bottom: 0;
        }

        .ticket-item:hover {
            border-color: #93C5FD;
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.06);
        }

        .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 11px;
        }

        .ticket-header h3 {
            color: #1E3A8A;
            font-size: 17px;
            line-height: 1.4;
        }

        .ticket-price {
            color: #E11D48;
            font-weight: bold;
            font-size: 16px;
            white-space: nowrap;
        }

        .ticket-description {
            color: #64748B;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .quantity-label,
        .holder-label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .quantity-input {
            width: 100%;
            max-width: 160px;
            padding: 12px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            font-size: 14px;
            color: #1E293B;
            background: white;
            transition: 0.2s;
        }

        .holder-fields {
            margin-top: 17px;
        }

        .holder-field {
            margin-bottom: 13px;
        }

        .holder-field input {
            width: 100%;
            padding: 12px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            font-size: 14px;
            color: #1E293B;
            background: white;
            transition: 0.2s;
        }

        .holder-field input::placeholder {
            color: #94A3B8;
        }

        .holder-field input:focus,
        .quantity-input:focus {
            outline: none;
            border-color: #1E3A8A;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.09);
        }

        /* RINGKASAN PEMESANAN */
        .summary-card {
            position: sticky;
            top: 100px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            color: #64748B;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .summary-row span:last-child {
            text-align: right;
            white-space: nowrap;
        }

        .summary-total {
            border-top: 1px solid #E2E8F0;
            padding-top: 19px;
            margin-top: 19px;
            margin-bottom: 18px;
            color: #1E3A8A;
            font-size: 17px;
            font-weight: bold;
        }

        .summary-total span:last-child {
            font-size: 19px;
        }

        /* NOTIFIKASI */
        .notice {
            background: #FFF1F2;
            color: #9F1239;
            padding: 14px 15px;
            border-radius: 9px;
            border-left: 4px solid #E11D48;
            font-size: 13px;
            line-height: 1.7;
            margin-top: 17px;
            margin-bottom: 15px;
        }

        /* TOMBOL PEMBAYARAN */
        .payment-button {
            width: 100%;
            border: none;
            background: #E11D48;
            color: white;
            padding: 14px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 2px;
            transition: 0.2s;
        }

        .payment-button:hover:not(:disabled) {
            background: #BE123C;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(225, 29, 72, 0.18);
        }

        .payment-button:disabled {
            background: #94A3B8;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .payment-info {
            color: #64748B;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 14px;
        }

        /* DATA KOSONG */
        .empty-state {
            background: #F8FAFC;
            color: #64748B;
            padding: 22px;
            border-radius: 9px;
            border: 1px dashed #CBD5E1;
            font-size: 14px;
            line-height: 1.7;
            text-align: center;
        }

        /* FOOTER */
        .footer {
            margin-top: 55px;
            padding: 25px;
            background: #172554;
            color: #DBEAFE;
            text-align: center;
            font-size: 13px;
        }

        /* TABLET */
        @media (max-width: 900px) {
            .checkout-layout {
                grid-template-columns: minmax(0, 1.2fr) minmax(280px, 0.9fr);
                gap: 16px;
            }

            .card {
                padding: 21px;
            }
        }

        /* HP */
        @media (max-width: 750px) {
            .navbar {
                min-height: 70px;
                padding: 12px 5%;
            }

            .brand {
                font-size: 21px;
            }

            .main {
                margin-top: 25px;
                padding: 0 16px;
            }

            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .summary-card {
                position: static;
            }

            .page-title {
                font-size: 25px;
            }

            .card {
                padding: 20px;
            }
        }

        @media (max-width: 400px) {
            .ticket-header {
                flex-direction: column;
                gap: 6px;
            }

            .ticket-price {
                font-size: 15px;
            }

            .summary-row {
                font-size: 13px;
            }

            .summary-total {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="{{ route('home') }}" class="brand">
        <span class="brand-icon">
            <svg viewBox="0 0 48 58" xmlns="http://www.w3.org/2000/svg">
                <path d="M24 55 C19 47 4 31 4 20 A20 20 0 1 1 44 20 C44 31 29 47 24 55Z"
                    fill="#1E3A8A"/>
                <circle cx="24" cy="20" r="12" fill="white"/>
                <path d="M24 12 L26.5 17.5 L32.5 18.2 L28 22.3 L29.2 28.2 L24 25.2 L18.8 28.2 L20 22.3 L15.5 18.2 L21.5 17.5Z"
                    fill="#E11D48"/>
            </svg>
        </span>
        <span>EventSpace</span>
    </a>
</nav>

<main class="main">

    <a href="{{ route('event.detail', $event->id) }}" class="back-link">
        &larr; Kembali ke Detail Acara
    </a>

    <header class="page-header">
        <span class="header-label">PEMESANAN TIKET</span>

        <h1 class="page-title">Checkout Tiket</h1>

        <p class="subtitle">
            Pilih tiket dan isi nama setiap pemegang tiket sebelum melanjutkan pembayaran.
        </p>
    </header>

    <form method="POST"
          action="{{ route('peserta.pemesanan.store', $event->id) }}"
          id="checkout-form">

        @csrf

        <div class="checkout-layout">

            <div class="checkout-left">

                <!-- INFORMASI ACARA -->
                <section class="card">

                    <div class="card-heading">
                        <h2>Informasi Acara</h2>
                        <p>Periksa kembali informasi acara sebelum memesan tiket.</p>
                    </div>

                    <div class="event-name">
                        {{ $event->nama_event }}
                    </div>

                    <div class="event-info">
                        <p>
                            Tanggal:
                            {{ \Carbon\Carbon::parse($event->tanggal_event)->format('d-m-Y') }}
                        </p>

                        <p>
                            Waktu:
                            {{ \Carbon\Carbon::parse($event->waktu_mulai)->format('H:i') }}
                            -
                            {{ \Carbon\Carbon::parse($event->waktu_selesai)->format('H:i') }}
                        </p>

                        <p>Lokasi: {{ $event->lokasi }}</p>
                    </div>

                </section>

                <!-- PILIH JENIS TIKET -->
                <section class="card">

                    <div class="card-heading">
                        <h2>Pilih Jenis Tiket</h2>
                        <p>Tentukan jumlah tiket dan masukkan nama setiap pemegang tiket.</p>
                    </div>

                    @if($jenisTiket->isNotEmpty())

                        @foreach($jenisTiket as $ticket)

                            <div class="ticket-item"
                                 data-ticket
                                 data-price="{{ $ticket->harga }}"
                                 data-name="{{ $ticket->nama_tiket }}"
                                 data-id="{{ $ticket->id }}">

                                <div class="ticket-header">
                                    <h3>{{ $ticket->nama_tiket }}</h3>

                                    <span class="ticket-price">
                                        Rp{{ number_format($ticket->harga, 0, ',', '.') }}
                                    </span>
                                </div>

                                <p class="ticket-description">
                                    Kuota tersedia:
                                    {{ $ticket->kuota_tersedia }} tiket
                                    <br>

                                    Maksimal pembelian:
                                    {{ min($ticket->maksimal_pembelian, $ticket->kuota_tersedia) }}
                                    tiket
                                </p>

                                <label class="quantity-label">
                                    Jumlah Tiket
                                </label>

                                <input
                                    type="number"
                                    name="jumlah_tiket[{{ $ticket->id }}]"
                                    class="quantity-input"
                                    min="0"
                                    max="{{ min($ticket->maksimal_pembelian, $ticket->kuota_tersedia) }}"
                                    value="0"
                                    data-quantity
                                >

                                <div class="holder-fields" data-holders></div>

                            </div>

                        @endforeach

                    @else

                        <div class="empty-state">
                            Belum ada jenis tiket yang tersedia untuk acara ini.
                            Silakan kembali lagi nanti.
                        </div>

                    @endif

                </section>

            </div>

            <!-- RINGKASAN PEMESANAN -->
            <aside class="card summary-card">

                <div class="card-heading">
                    <h2>Ringkasan Pemesanan</h2>
                    <p>Periksa jumlah tiket dan total pembayaran.</p>
                </div>

                <div id="summary-items">
                    <p class="summary-row">
                        <span>Belum ada tiket dipilih</span>
                        <span>Rp0</span>
                    </p>
                </div>

                <div class="summary-row summary-total">
                    <span>Total Pembayaran</span>
                    <span id="total-price">Rp0</span>
                </div>

                <div class="notice">
                    Setelah pemesanan dibuat, kamu memiliki waktu 15 menit
                    untuk menyelesaikan pembayaran.
                </div>

                <button
                    type="submit"
                    class="payment-button"
                    id="payment-button"
                    disabled
                >
                    Lanjut ke Pembayaran
                </button>

                <p class="payment-info">
                    Pembayaran dilakukan menggunakan QRIS.
                    Selesaikan pembayaran dalam waktu 15 menit
                    agar pemesanan tidak kedaluwarsa.
                </p>

            </aside>

        </div>

    </form>

</main>

<footer class="footer">
    &copy; {{ date('Y') }} EventSpace. All Rights Reserved.
</footer>

<script>
    const ticketCards = document.querySelectorAll('[data-ticket]');
    const summaryItems = document.getElementById('summary-items');
    const totalPrice = document.getElementById('total-price');
    const paymentButton = document.getElementById('payment-button');

    function formatRupiah(value) {
        return 'Rp' + Number(value).toLocaleString('id-ID');
    }

    function updateCheckout() {
        let total = 0;
        let selectedCount = 0;
        let summaryHTML = '';

        ticketCards.forEach(card => {
            const price = Number(card.dataset.price);
            const quantityInput = card.querySelector('[data-quantity]');
            const holdersContainer = card.querySelector('[data-holders]');
            const quantity = Number(quantityInput.value) || 0;
            const max = Number(quantityInput.max);

            if (quantity < 0 || quantity > max) {
                quantityInput.setCustomValidity(
                    'Jumlah tiket melebihi batas yang tersedia.'
                );
            } else {
                quantityInput.setCustomValidity('');
            }

            const validQuantity = Math.max(0, Math.min(quantity, max));
            holdersContainer.innerHTML = '';

            for (let i = 0; i < validQuantity; i++) {
                const field = document.createElement('div');
                field.className = 'holder-field';

                const label = document.createElement('label');
                label.className = 'holder-label';
                label.textContent = 'Nama Pemegang Tiket ' + (i + 1);

                const input = document.createElement('input');
                input.type = 'text';
                input.placeholder = 'Masukkan nama pemegang tiket';
                input.required = true;
                input.maxLength = 150;
                input.name = 'nama_pemegang[' + card.dataset.id + '][]';

                field.appendChild(label);
                field.appendChild(input);
                holdersContainer.appendChild(field);
            }

            if (validQuantity > 0) {
                const subtotal = price * validQuantity;

                total += subtotal;
                selectedCount += validQuantity;

                summaryHTML += `
                    <div class="summary-row">
                        <span>${card.dataset.name} (${validQuantity} tiket)</span>
                        <span>${formatRupiah(subtotal)}</span>
                    </div>
                `;
            }
        });

        summaryItems.innerHTML = summaryHTML || `
            <p class="summary-row">
                <span>Belum ada tiket dipilih</span>
                <span>Rp0</span>
            </p>
        `;

        totalPrice.textContent = formatRupiah(total);
        paymentButton.disabled = selectedCount === 0;
    }

    ticketCards.forEach(card => {
        const quantityInput = card.querySelector('[data-quantity]');

        quantityInput.addEventListener('input', updateCheckout);
        quantityInput.addEventListener('change', updateCheckout);
    });

    document.getElementById('checkout-form').addEventListener('submit', function (event) {
        let hasSelection = false;

        ticketCards.forEach(card => {
            const quantity = Number(
                card.querySelector('[data-quantity]').value
            ) || 0;

            if (quantity > 0) {
                hasSelection = true;
            }
        });

        if (!hasSelection) {
            event.preventDefault();
            alert('Silakan pilih minimal satu tiket.');
        }
    });

    updateCheckout();
</script>

</body>
</html>
