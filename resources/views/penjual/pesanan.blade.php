<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Masuk - JoyBite</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 28px 16px; background: #fafaf9; color: #334155; font-family: Arial, sans-serif; }
        .container { max-width: 1000px; margin: 0 auto; }
        header { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; }
        header a { color: #fff; background: #f97316; border-radius: 8px; padding: 10px 14px; text-decoration: none; font-weight: 700; }
        h1 { color: #1f2937; margin: 0; }
        .message { background: #fff; border-radius: 8px; margin-bottom: 16px; padding: 12px 16px; }
        .order-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 18px; }
        .order-heading { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px; }
        .status { display: inline-block; border-radius: 999px; padding: 6px 12px; background: #fef3c7; color: #92400e; font-size: 13px; font-weight: 700; }
        .status-diproses { background: #dbeafe; color: #1d4ed8; }
        .status-dikirim { background: #ede9fe; color: #6d28d9; }
        .status-selesai { background: #dcfce7; color: #15803d; }
        .order-items { padding: 0; list-style: none; }
        .order-items li { display: flex; justify-content: space-between; gap: 14px; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
        .order-footer { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-top: 16px; flex-wrap: wrap; }
        .button { color: #fff; background: #f97316; border: 0; border-radius: 8px; padding: 10px 14px; font-weight: 700; cursor: pointer; }
        .empty { background: #fff; padding: 24px; border-radius: 12px; text-align: center; }
        @media (max-width: 520px) { .order-items li { display: block; } header { align-items: flex-start; flex-direction: column; } }
    </style>
    <link rel="stylesheet" href="{{ asset('css/joybite-theme.css') }}">
</head>
<body>
<main class="container">
    <header>
        <h1>Pesanan Masuk</h1>
        <a href="{{ route('penjual.index') }}">Kembali ke Dashboard</a>
    </header>

    @if (session('success'))
        <div class="message" role="status">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="message" role="alert">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="message" role="alert">{{ $errors->first() }}</div>
    @endif

    @forelse ($orders as $order)
        @php
            $statusClass = '';
            if ($order->status === 'Diproses') {
                $statusClass = 'status-diproses';
            } elseif ($order->status === 'Dikirim') {
                $statusClass = 'status-dikirim';
            } elseif ($order->status === 'Selesai') {
                $statusClass = 'status-selesai';
            }
        @endphp
        <section class="order-card">
            <div class="order-heading">
                <div>
                    <strong>Pesanan #{{ $order->id }}</strong>
                    <div>{{ $order->nama_pembeli }} · {{ $order->tanggal }}</div>
                    <div>{{ $order->no_telepon }}</div>
                    <div>{{ $order->alamat_pengiriman }}</div>
                </div>
                <span class="status {{ $statusClass }}">{{ $order->status }}</span>
            </div>

            <ul class="order-items">
                @foreach ($order->detail as $item)
                    <li>
                        <span>{{ $item->nama_produk }} — {{ $item->nama_toko }} × {{ $item->jumlah }}</span>
                        <strong>Rp {{ number_format((int) $item->subtotal, 0, ',', '.') }}</strong>
                    </li>
                @endforeach
            </ul>

            <div class="order-footer">
                <strong>Total: Rp {{ number_format((int) $order->total_harga, 0, ',', '.') }}</strong>
                @if ($order->status === 'Menunggu Konfirmasi')
                    <form action="{{ route('penjual.pesanan.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="Diproses">
                        <button class="button" type="submit">Konfirmasi & Proses</button>
                    </form>
                @elseif ($order->status === 'Diproses')
                    <form action="{{ route('penjual.pesanan.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="Dikirim">
                        <button class="button" type="submit">Tandai Dikirim</button>
                    </form>
                @endif
            </div>
        </section>
    @empty
        <div class="empty">Belum ada pesanan masuk.</div>
    @endforelse
</main>
</body>
</html>
