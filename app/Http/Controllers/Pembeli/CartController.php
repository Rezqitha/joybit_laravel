<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display cart page.
     */
    public function index(): View
    {
        return view('pembeli.keranjang');
    }

    /**
     * API: Get cart items.
     */
    public function apiGet(Request $request): JsonResponse
    {
        $userId = $this->buyerId($request);
        if ($userId === null) {
            return response()->json(['message' => 'Silakan login sebagai pembeli.'], 401);
        }

        $cartItems = Keranjang::with(['produk.toko'])
            ->where('id_user', $userId)
            ->get();
        $items = [];

        foreach ($cartItems as $item) {
            $product = $item->produk;
            $namaDessert = $item->nama_dessert;
            $gambar = null;
            $namaToko = null;

            if ($product !== null) {
                $namaDessert = $product->nama_produk;
                $gambar = $product->gambar;

                if ($product->toko !== null) {
                    $namaToko = $product->toko->nama_toko;
                }
            }

            $items[] = [
                'id' => $item->id,
                'id_produk' => $item->id_produk,
                'nama_dessert' => $namaDessert,
                'harga' => (int) $item->harga,
                'jumlah' => (int) $item->jumlah,
                'gambar' => $gambar,
                'nama_toko' => $namaToko,
                'subtotal' => (int) $item->harga * (int) $item->jumlah,
            ];
        }

        return response()->json($items);
    }

    /**
     * API: Add item to cart.
     */
    public function apiStore(Request $request): JsonResponse
    {
        $userId = $this->buyerId($request);
        if ($userId === null) {
            return response()->json(['message' => 'Silakan login sebagai pembeli.'], 401);
        }

        $validated = $request->validate([
            'id_produk' => ['required', 'integer', 'exists:produk,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $product = Produk::find($validated['id_produk']);
        if ($product === null) {
            return response()->json(['message' => 'Produk tidak ditemukan.'], 404);
        }

        $item = Keranjang::where('id_user', $userId)
            ->where('id_produk', $product->id)
            ->first();
        $jumlahBaru = (int) $validated['jumlah'];

        if ($item !== null) {
            $jumlahBaru += (int) $item->jumlah;
        }

        if ((int) $product->stok < $jumlahBaru) {
            return response()->json(['message' => 'Stok tidak mencukupi.'], 422);
        }

        if ($item !== null) {
            $item->jumlah = $jumlahBaru;
            $item->save();
            $message = 'Jumlah dessert berhasil ditambah';
        } else {
            Keranjang::create([
                'id_user' => $userId,
                'id_produk' => $product->id,
                'nama_dessert' => $product->nama_produk,
                'harga' => $product->harga,
                'jumlah' => $validated['jumlah'],
            ]);
            $message = 'Dessert baru berhasil dimasukkan ke keranjang';
        }

        return response()->json(['message' => $message]);
    }

    /**
     * Add a product to the signed-in buyer's cart from a regular form.
     */
    public function store(Request $request): RedirectResponse
    {
        $userId = $this->buyerId($request);
        if ($userId === null) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'produk_id' => ['required', 'integer', 'exists:produk,id'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $product = Produk::find($validated['produk_id']);
        if ($product === null) {
            return back()->with('error', 'Produk tidak ditemukan.');
        }

        $item = Keranjang::where('id_user', $userId)
            ->where('id_produk', $product->id)
            ->first();
        $jumlahBaru = (int) $validated['qty'];

        if ($item !== null) {
            $jumlahBaru += (int) $item->jumlah;
        }

        if ((int) $product->stok < $jumlahBaru) {
            return back()->withInput()->with('error', 'Stok tidak mencukupi.');
        }

        if ($item !== null) {
            $item->jumlah = $jumlahBaru;
            $item->save();
        } else {
            Keranjang::create([
                'id_user' => $userId,
                'id_produk' => $product->id,
                'nama_dessert' => $product->nama_produk,
                'harga' => $product->harga,
                'jumlah' => $validated['qty'],
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    /**
     * API: Update item quantity in cart.
     */
    public function apiUpdate(Request $request): JsonResponse
    {
        $userId = $this->buyerId($request);
        if ($userId === null) {
            return response()->json(['message' => 'Silakan login sebagai pembeli.'], 401);
        }

        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $item = Keranjang::with('produk')
            ->where('id_user', $userId)
            ->find($validated['id']);

        if ($item === null) {
            return response()->json(['message' => 'Item keranjang tidak ditemukan.'], 404);
        }

        if ($item->produk === null) {
            return response()->json(['message' => 'Produk sudah tidak tersedia.'], 409);
        }

        if ((int) $validated['jumlah'] > (int) $item->produk->stok) {
            return response()->json(['message' => 'Jumlah melebihi stok yang tersedia.'], 422);
        }

        $item->update(['jumlah' => $validated['jumlah']]);

        return response()->json(['message' => 'Jumlah berhasil diperbarui']);
    }

    /**
     * API: Delete item from cart.
     */
    public function apiDestroy(Request $request, ?int $id = null): JsonResponse
    {
        $userId = $this->buyerId($request);
        if ($userId === null) {
            return response()->json(['message' => 'Silakan login sebagai pembeli.'], 401);
        }

        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);
        $cartItem = Keranjang::where('id_user', $userId)
            ->find($id ?? $validated['id']);

        if ($cartItem === null) {
            return response()->json(['message' => 'Item keranjang tidak ditemukan.'], 404);
        }

        $cartItem->delete();

        return response()->json(['message' => 'Item berhasil dihapus']);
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
