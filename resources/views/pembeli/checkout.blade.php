<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - JoyBite</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --canvas: #FFFDF5;
            --surface: #FFFFFF;
            --text: #231F20;
            --muted: #817B70;
            --border: #F0E9DA;
            --yellow: #F4C430;
            --orange: #E98928;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: var(--text);
            background: var(--canvas);
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
        }

        a {
            color: inherit;
        }

        .page {
            width: min(100% - 32px, 1080px);
            margin: 0 auto;
            padding: 30px 0 56px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #856500;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        h1 {
            margin: 0 0 22px;
            font-size: clamp(24px, 4vw, 32px);
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(300px, 0.8fr);
            align-items: start;
            gap: 22px;
        }

        .panel {
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: var(--surface);
            box-shadow: 0 6px 24px rgba(147, 112, 23, 0.07);
        }

        .panel h2 {
            margin: 0 0 18px;
            font-size: 18px;
        }

        .form-grid {
            display: grid;
            gap: 15px;
        }

        .field {
            display: grid;
            gap: 7px;
            color: #4B463E;
            font-size: 13px;
            font-weight: 700;
        }

        .field input,
        .field textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #DED7C8;
            border-radius: 10px;
            background: #FFFEFA;
            color: var(--text);
            font: inherit;
            font-size: 14px;
        }

        .field textarea {
            min-height: 100px;
            resize: vertical;
        }

        .payment-options {
            display: grid;
            gap: 9px;
        }

        .payment-option {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
        }

        .payment-option input {
            width: 18px;
            height: 18px;
            flex: 0 0 18px;
            margin: 0;
            accent-color: var(--orange);
        }

        .error-list {
            margin: 0 0 18px;
            padding: 12px 16px 12px 34px;
            border-radius: 10px;
            background: #FEF2F2;
            color: #B42318;
            font-size: 13px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }

        .item-info {
            display: grid;
            gap: 4px;
        }

        .item-info span,
        .item-amount small {
            color: var(--muted);
            font-size: 11px;
        }

        .item-amount {
            display: grid;
            align-content: center;
            justify-items: end;
            gap: 4px;
            white-space: nowrap;
        }

        .summary-row,
        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding-top: 14px;
            color: var(--muted);
            font-size: 13px;
        }

        .total-row {
            margin-top: 8px;
            padding-top: 16px;
            border-top: 1px dashed var(--border);
            color: var(--text);
            font-size: 16px;
            font-weight: 800;
        }

        .total-row strong {
            color: #A87800;
        }

        .submit-button {
            width: 100%;
            min-height: 48px;
            margin-top: 20px;
            border: 0;
            border-radius: 11px;
            background: var(--orange);
            color: #FFFFFF;
            cursor: pointer;
            font: inherit;
            font-size: 14px;
            font-weight: 800;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .submit-button:hover {
            transform: translateY(-1px);
            background: #D9771F;
        }

        @media (max-width: 760px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .panel {
                padding: 19px;
            }
        }
    </style>
</head>
<body>
<main class="page">
    <a class="back-link" href="{{ route('pembeli.keranjang') }}">← Kembali ke keranjang</a>
    <h1>Checkout Pesanan</h1>

    @if (session('error'))
        <p class="error-list" role="alert">{{ session('error') }}</p>
    @endif

    @if ($errors->any())
        <ul class="error-list" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form class="checkout-layout" method="POST" action="{{ route('checkout.store') }}">
        @csrf
        <section class="panel">
            <h2>Informasi Pengiriman</h2>
            <div class="form-grid">
                <label class="field" for="nama_penerima">
                    Nama penerima
                    <input
                        id="nama_penerima"
                        name="nama_penerima"
                        type="text"
                        value="{{ old('nama_penerima', session('username')) }}"
                        maxlength="255"
                        autocomplete="name"
                        required
                    >
                </label>

                <label class="field" for="no_telepon">
                    Nomor telepon
                    <input
                        id="no_telepon"
                        name="no_telepon"
                        type="tel"
                        value="{{ old('no_telepon') }}"
                        maxlength="30"
                        autocomplete="tel"
                        required
                    >
                </label>

                <label class="field" for="alamat_pengiriman">
                    Alamat pengiriman
                    <textarea
                        id="alamat_pengiriman"
                        name="alamat_pengiriman"
                        maxlength="2000"
                        autocomplete="street-address"
                        required
                    >{{ old('alamat_pengiriman') }}</textarea>
                </label>

                <fieldset class="field" style="border: 0; padding: 0; margin: 0;">
                    <legend style="margin-bottom: 8px;">Metode pembayaran</legend>
                    <div class="payment-options">
                        <label class="payment-option">
                            <input type="radio" name="metode_pembayaran" value="transfer_bca" @checked(old('metode_pembayaran', 'transfer_bca') === 'transfer_bca') required>
                            Transfer Bank BCA
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="metode_pembayaran" value="qris" @checked(old('metode_pembayaran') === 'qris')>
                            QRIS
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="metode_pembayaran" value="cod" @checked(old('metode_pembayaran') === 'cod')>
                            COD (Bayar di tempat)
                        </label>
                    </div>
                </fieldset>
            </div>
        </section>

        <aside class="panel">
            <h2>Ringkasan Pesanan</h2>
            @foreach ($items as $item)
                @php
                    $namaProduk = $item->produk?->nama_produk ?? $item->nama_dessert;
                    $namaToko = $item->produk?->toko?->nama_toko ?? 'Toko JoyBite';
                    $subtotalItem = (int) $item->harga * (int) $item->jumlah;
                @endphp
                <div class="order-item">
                    <div class="item-info">
                        <strong>{{ $namaProduk }}</strong>
                        <span>{{ $namaToko }} · {{ $item->jumlah }} × Rp {{ number_format((int) $item->harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="item-amount">
                        <small>Subtotal</small>
                        <strong>Rp {{ number_format($subtotalItem, 0, ',', '.') }}</strong>
                    </div>
                </div>
            @endforeach

            <div class="summary-row">
                <span>Subtotal produk</span>
                <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
            </div>
            <div class="summary-row">
                <span>Ongkos kirim</span>
                <strong>Rp {{ number_format($biayaPengiriman, 0, ',', '.') }}</strong>
            </div>
            <div class="total-row">
                <span>Total bayar</span>
                <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
            </div>
            <button class="submit-button" type="submit">Buat Pesanan</button>
        </aside>
    </form>
</main>
</body>
</html>
