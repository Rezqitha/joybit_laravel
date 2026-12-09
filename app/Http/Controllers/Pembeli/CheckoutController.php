<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Keranjang;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    private const SHIPPING_COST = 15000;

    public function index(Request $request): View|RedirectResponse
    {
        $userId = $this->buyerId($request);
        if ($userId === null) {
            return redirect()->route('login');
        }

        $items = Keranjang::with(['produk.toko'])
            ->where('id_user', $userId)
            ->get();

        if ($items->isEmpty()) {
            return redirect()
                ->route('pembeli.keranjang')
                ->with('warning', 'Keranjang Anda masih kosong.');
        }

        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += (int) $item->harga * (int) $item->jumlah;
        }

        $biayaPengiriman = self::SHIPPING_COST;

        return view('pembeli.checkout', [
            'items' => $items,
            'subtotal' => $subtotal,
            'biayaPengiriman' => $biayaPengiriman,
            'total' => $subtotal + $biayaPengiriman,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = $this->buyerId($request);
        if ($userId === null) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'nama_penerima' => ['required', 'string', 'max:255'],
            'no_telepon' => ['required', 'string', 'max:30'],
            'alamat_pengiriman' => ['required', 'string', 'max:2000'],
            'metode_pembayaran' => ['required', 'in:transfer_bca,qris,cod'],
        ]);

        $items = Keranjang::with(['produk.toko'])
            ->where('id_user', $userId)
            ->get();

        if ($items->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'Keranjang Anda sudah kosong.');
        }

        $subtotal = 0;

        foreach ($items as $item) {
            $product = $item->produk;

            if ($product === null) {
                return back()
                    ->withInput()
                    ->with('error', "Produk {$item->nama_dessert} sudah tidak tersedia.");
            }

            if ((int) $product->stok < (int) $item->jumlah) {
                return back()->withInput()->with('error', 'Stok tidak mencukupi.');
            }

            $subtotal += (int) $item->harga * (int) $item->jumlah;
        }

        $biayaPengiriman = self::SHIPPING_COST;
        $pesanan = Pesanan::create([
            'id_user' => $userId,
            'nama_pembeli' => $validated['nama_penerima'],
            'no_telepon' => $validated['no_telepon'],
            'alamat_pengiriman' => $validated['alamat_pengiriman'],
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'total_harga' => $subtotal + $biayaPengiriman,
            'biaya_pengiriman' => $biayaPengiriman,
            'status' => 'Menunggu Konfirmasi',
            'tanggal' => now()->toDateString(),
        ]);

        foreach ($items as $item) {
            $product = $item->produk;
            $lineSubtotal = (int) $item->harga * (int) $item->jumlah;
            $storeName = 'Toko JoyBite';

            if ($product->toko !== null) {
                $storeName = $product->toko->nama_toko;
            }

            DetailPesanan::create([
                'id_pesanan' => $pesanan->id,
                'id_produk' => $product->id,
                'nama_produk' => $product->nama_produk,
                'nama_toko' => $storeName,
                'jumlah' => $item->jumlah,
                'harga' => $item->harga,
                'subtotal' => $lineSubtotal,
            ]);

            $product->stok = (int) $product->stok - (int) $item->jumlah;
            $product->save();
            $item->delete();
        }

        return redirect()
            ->route('pesanan.index')
            ->with('status', 'Pesanan berhasil dibuat dan menunggu konfirmasi.');
    }

    private function buyerId(Request $request): ?int
    {
        if ($request->session()->get('role') !== 'pembeli') {
            return null;
        }

        $userId = (int) $request->session()->get('id_user');

        return $userId > 0 ? $userId : null;
    }
}
