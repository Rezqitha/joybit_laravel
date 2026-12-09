<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk {{ $produk->nama_produk }} - JoyBite</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color: #231F20;
            background: #FFFDF5;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
        }

        a {
            color: inherit;
        }

        .page {
            width: min(100% - 32px, 1000px);
            margin: 0 auto;
            padding: 28px 0 56px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #856500;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .product-panel,
        .reviews-panel {
            padding: 24px;
            border: 1px solid #F2ECE1;
            border-radius: 20px;
            background: #FFFFFF;
            box-shadow: 0 8px 26px rgba(180, 140, 20, 0.08);
        }

        .product-panel {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
            gap: 28px;
        }

        .product-image {
            width: 100%;
            min-height: 280px;
            max-height: 440px;
            border-radius: 16px;
            background: #FFF8D6;
            object-fit: cover;
        }

        .store-name {
            margin: 0 0 5px;
            font-size: 14px;
            font-weight: 800;
        }

        .store-address,
        .description {
            color: #6F6A60;
            line-height: 1.7;
        }

        .store-address {
            margin: 0 0 18px;
            font-size: 13px;
        }

        .category {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            background: #FFF2B2;
            color: #735600;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }

        h1 {
            margin: 12px 0 8px;
            font-size: clamp(24px, 4vw, 34px);
            line-height: 1.25;
        }

        .rating {
            margin: 0 0 16px;
            color: #856500;
            font-size: 13px;
            font-weight: 700;
        }

        .price {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
        }

        .stock {
            margin: 6px 0 14px;
            color: #6F6A60;
            font-size: 13px;
        }

        .description {
            margin: 0 0 20px;
            white-space: pre-line;
        }

        .cart-form {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 10px;
        }

        .quantity-field {
            display: grid;
            gap: 6px;
            color: #6F6A60;
            font-size: 12px;
            font-weight: 700;
        }

        .quantity-field input {
            width: 100px;
            height: 44px;
            padding: 0 10px;
            border: 1px solid #DED7C8;
            border-radius: 10px;
            font: inherit;
        }

        .cart-button {
            min-height: 44px;
            padding: 0 18px;
            border: 0;
            border-radius: 10px;
            background: #F4C430;
            color: #231F20;
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            font-weight: 800;
        }

        .cart-button:disabled {
            background: #E8E4DA;
            color: #8A8478;
            cursor: not-allowed;
        }

        .cart-message {
            min-height: 20px;
            margin: 12px 0 0;
            color: #386641;
            font-size: 13px;
        }

        .cart-error {
            color: #B42318;
        }

        .reviews-panel {
            margin-top: 24px;
        }

        .reviews-panel h2 {
            margin: 0 0 16px;
            font-size: 19px;
        }

        .review {
            padding: 14px 0;
            border-top: 1px solid #F2ECE1;
        }

        .review:first-of-type {
            border-top: 0;
        }

        .review-heading {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
        }

        .review-rating {
            color: #856500;
            font-weight: 700;
            white-space: nowrap;
        }

        .review p {
            margin: 8px 0 0;
            color: #6F6A60;
            font-size: 13px;
            line-height: 1.6;
        }

        @media (max-width: 700px) {
            .product-panel {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 18px;
            }

            .product-image {
                min-height: 220px;
                max-height: 340px;
            }

            .reviews-panel {
                padding: 18px;
            }
        }
    </style>
</head>
<body>
<main class="page">
    <a class="back-link" href="{{ route('pembeli.menu') }}">← Kembali ke katalog</a>

    <article class="product-panel">
        <img
            class="product-image"
            src="{{ $produk->gambar ? asset('images/' . $produk->gambar) : asset('images/strawberrycheesecake.jpg') }}"
            alt="{{ $produk->nama_produk }}"
        >
        <div>
            <p class="store-name">🏪 {{ $produk->toko?->nama_toko ?? 'Toko JoyBite' }}</p>
            <p class="store-address">{{ $produk->toko?->alamat_toko ?? 'Alamat toko belum tersedia' }}</p>
            <span class="category">{{ $produk->kategori }}</span>
            <h1>{{ $produk->nama_produk }}</h1>
            <p class="rating">★ {{ number_format((float) $produk->rating, 1) }} · {{ $produk->jumlah_ulasan }} ulasan</p>
            <p class="price">Rp {{ number_format((int) $produk->harga, 0, ',', '.') }}</p>
            <p class="stock">Sisa stok: {{ $produk->stok }}</p>
            <p class="description">{{ $produk->deskripsi }}</p>

            @if (session('success'))
                <p class="cart-message" role="status">{{ session('success') }}</p>
            @endif
            @if (session('error'))
                <p class="cart-message cart-error" role="alert">{{ session('error') }}</p>
            @endif
            @if ($errors->any())
                <p class="cart-message cart-error" role="alert">{{ $errors->first() }}</p>
            @endif

            <form class="cart-form" action="{{ route('pembeli.keranjang.tambah') }}" method="POST">
                @csrf
                <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                <label class="quantity-field" for="quantity">
                    Jumlah
                    <input
                        id="quantity"
                        name="qty"
                        type="number"
                        min="1"
                        max="{{ $produk->stok }}"
                        value="{{ old('qty', $produk->stok > 0 ? 1 : 0) }}"
                        required
                        {{ $produk->stok < 1 ? 'disabled' : '' }}
                    >
                </label>
                <button type="submit" class="cart-button" {{ $produk->stok < 1 ? 'disabled' : '' }}>
                    Tambah ke Keranjang
                </button>
            </form>
        </div>
    </article>

    <section class="reviews-panel" aria-labelledby="reviews-title">
        <h2 id="reviews-title">Ulasan Pembeli ({{ $ulasan->count() }})</h2>
        @forelse ($ulasan as $review)
            <article class="review">
                <div class="review-heading">
                    <strong>{{ $review->nama_pembeli }}</strong>
                    <span class="review-rating">★ {{ $review->rating }}/5</span>
                </div>
                <p>{{ $review->komentar }}</p>
            </article>
        @empty
            <p class="description">Belum ada ulasan untuk produk ini.</p>
        @endforelse
    </section>
</main>
</body>
</html>
