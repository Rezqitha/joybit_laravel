<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesananController extends Controller
{
    /**
     * Display incoming orders for the seller.
     */
    public function halamanWeb(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('role') !== 'penjual') {
            return redirect()->route('login');
        }

        $orders = Pesanan::with('detail')
            ->orderBy('id', 'desc')
            ->get();

        return view('penjual.pesanan', [
            'orders' => $orders,
        ]);
    }

    /**
     * Move an order to its next seller status.
     */
    public function updateStatusWeb(Request $request, int $id): RedirectResponse
    {
        if ($request->session()->get('role') !== 'penjual') {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:Diproses,Dikirim'],
        ]);

        $order = Pesanan::find($id);
        if ($order === null) {
            return back()->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order->status === 'Menunggu Konfirmasi' && $validated['status'] === 'Diproses') {
            $order->status = 'Diproses';
        } elseif ($order->status === 'Diproses' && $validated['status'] === 'Dikirim') {
            $order->status = 'Dikirim';
        } else {
            return back()->with('error', 'Perubahan status pesanan tidak sesuai urutan.');
        }

        $order->save();

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * API: Get all orders.
     */
    public function index(): JsonResponse
    {
        $orders = Pesanan::orderBy('id', 'desc')->get();

        return response()->json([
            'status' => 'success',
            'data' => $orders,
        ]);
    }

    /**
     * API: Create new order.
     */
    public function store(Request $request): JsonResponse
    {
        $nama = $request->input('nama_pembeli');
        $total = $request->input('total_harga');

        if (! empty($nama) && ! empty($total)) {
            Pesanan::create([
                'nama_pembeli' => $nama,
                'total_harga' => $total,
                'status' => 'Menunggu',
                'tanggal' => now()->toDateString(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Pesanan berhasil ditambahkan',
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Data tidak lengkap',
        ]);
    }

    /**
     * API: Update order status.
     */
    public function update(Request $request): JsonResponse
    {
        $id = $request->input('id');
        $status = $request->input('status');

        if (! empty($id) && ! empty($status)) {
            $order = Pesanan::find($id);
            if ($order === null) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Pesanan tidak ditemukan',
                ]);
            }

            if ($order->status === 'Menunggu Konfirmasi' && $status === 'Diproses') {
                $order->status = 'Diproses';
            } elseif ($order->status === 'Diproses' && $status === 'Dikirim') {
                $order->status = 'Dikirim';
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Perubahan status pesanan tidak sesuai urutan',
                ]);
            }

            $updated = $order->save();

            if ($updated) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Status pesanan diperbarui',
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui pesanan',
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'ID atau status kosong',
        ]);
    }

    /**
     * API: Delete order.
     */
    public function destroy(Request $request, $id = null): JsonResponse
    {
        $delId = $id ?? $request->query('id') ?? $request->input('id');

        if (! empty($delId)) {
            $deleted = Pesanan::where('id', $delId)->delete();

            if ($deleted) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Pesanan berhasil dihapus',
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus pesanan',
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'ID diperlukan',
        ]);
    }
}
