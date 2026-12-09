<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\UlasanProduk;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    /**
     * Display buyer menu page.
     */
    public function index(Request $request): View
    {
        $search = $request->search;
        $kategori = $request->kategori;
        $query = Produk::with('toko');

        if ($search != '') {
            $query->where('nama_produk', 'like', '%'.$search.'%');
        }

        if ($kategori != '' && $kategori != 'Semua Menu') {
            $query->where('kategori', $kategori);
        }

        return view('pembeli.menu', [
            'produk' => $query->get(),
        ]);
    }

    /**
     * Display a product and its reviews.
     */
    public function show(int $id): View
    {
        $produk = Produk::with('toko')->findOrFail($id);
        $ulasan = UlasanProduk::where('id_produk', $produk->id)
            ->orderByDesc('id')
            ->get();

        return view('pembeli.detail_produk', compact('produk', 'ulasan'));
    }

    /**
     * API: Get or search products.
     */
    public function apiGetOrSearch(Request $request): JsonResponse
    {
        $keyword = $request->input('keyword');

        if (! empty($keyword)) {
            $products = Produk::with('toko')
                ->where(function (Builder $query) use ($keyword): void {
                    $query->where('nama_produk', 'like', "%{$keyword}%")
                        ->orWhere('deskripsi', 'like', "%{$keyword}%");
                })
                ->get();
        } else {
            $products = Produk::with('toko')->get();
        }

        return response()->json($products);
    }
}
