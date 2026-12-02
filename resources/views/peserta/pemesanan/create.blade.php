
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
            font-family: Arial, sans-serif;
        }

        body {
            background: #F1F5F9;
            color: #111827;
        }

        .navbar {
            background: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .brand {
            color: #1E3A8A;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .main {
            max-width: 1050px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 22px;
            color: #1E3A8A;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .page-title {
            color: #1E3A8A;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748B;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 22px;
            align-items: start;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .card h2 {
            color: #1E3A8A;
            font-size: 19px;
            margin-bottom: 18px;
        }

        .event-name {
            color: #1E3A8A;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .event-info {
            color: #64748B;
            font-size: 14px;
            line-height: 1.9;
        }

        .ticket-item {
            border: 1px solid #E2E8F0;
            border-radius: 9px;
            padding: 18px;
            margin-bottom: 15px;
        }

        .ticket-header {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .ticket-header h3 {
            color: #1E3A8A;
            font-size: 16px;
        }

        .ticket-price {
            color: #E11D48;
            font-weight: bold;
            font-size: 15px;
        }

        .ticket-description {
            color: #64748B;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 14px;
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
            max-width: 130px;
            padding: 10px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-size: 14px;
        }

        .holder-fields {
            margin-top: 16px;
        }

        .holder-field {
            margin-bottom: 12px;
        }

        .holder-field input {
            width: 100%;
            padding: 11px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-size: 14px;
        }

        .holder-field input:focus,
        .quantity-input:focus {
            outline: none;
            border-color: #1E3A8A;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            color: #64748B;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .summary-total {
            border-top: 1px solid #E2E8F0;
            padding-top: 18px;
            margin-top: 18px;
            color: #1E3A8A;
            font-size: 17px;
            font-weight: bold;
        }

        .payment-button {
            width: 100%;
            border: none;
            background: #E11D48;
            color: white;
            padding: 14px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .payment-button:hover {
            background: #BE123C;
        }

        .payment-button:disabled {
            background: #94A3B8;
            cursor: not-allowed;
        }

        .empty-state {
            background: #F8FAFC;
            color: #64748B;
            padding: 20px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.7;
        }

        .notice {
            background: #FFF1F2;
            color: #9F1239;
            padding: 13px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
            margin-top: 15px;
        }

        .footer {
            margin-top: 50px;
            padding: 25px;
            background: #1E3A8A;
            color: white;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 750px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 18px 5%;
            }

            .main {
                padding: 0 15px;
            }

            .card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="{{ route('home') }}" class="brand">EventSpace</a>
</nav>

<main class="main">

    <a href="{{ route('event.detail', $event->id) }}" class="back-link">
        &larr; Kembali ke Detail Acara
    </a>

    <h1 class="page-title">Checkout Tiket</h1>

    <p class="subtitle">
        Pilih tiket dan isi nama setiap pemegang tiket sebelum melanjutkan pembayaran.
    </p>

    <form method="POST"
          action="{{ route('peserta.pemesanan.store', $event->id) }}"
          id="checkout-form">

        @csrf

        <div class="checkout-layout">

            <div>

                <section class="card">
                    <h2>Informasi Acara</h2>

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

                <section class="card">
                    <h2>Pilih Jenis Tiket</h2>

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
                                    {{ $ticket->kuota_tersedia }} tiket<br>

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

            <aside class="card">
                <h2>Ringkasan Pemesanan</h2>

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

                <p class="ticket-description" style="margin-top: 12px;">
                Pembayaran dilakukan menggunakan QRIS.
                Selesaikan pembayaran dalam waktu 15 menit agar pemesanan tidak kedaluwarsa.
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
