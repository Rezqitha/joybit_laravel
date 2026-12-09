<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('role') !== 'pembeli') {
            return redirect()->route('login');
        }

        $userId = (int) $request->session()->get('id_user');
        if ($userId < 1) {
            return redirect()->route('login');
        }

        $pesanan = Pesanan::with('detail')
            ->where('id_user', $userId)
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('pembeli.pesanan', [
            'pesanan' => $pesanan,
        ]);
    }

    public function selesai(Request $request, int $id): RedirectResponse
    {
        if ($request->session()->get('role') !== 'pembeli') {
            return redirect()->route('login');
        }

        $userId = (int) $request->session()->get('id_user');
        if ($userId < 1) {
            return redirect()->route('login');
        }

        $pesanan = Pesanan::where('id_user', $userId)->find($id);
        if ($pesanan === null) {
            return redirect()
                ->route('pesanan.index')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($pesanan->status !== 'Dikirim') {
            return redirect()
                ->route('pesanan.index')
                ->with('error', 'Pesanan hanya bisa diselesaikan setelah dikirim.');
        }

        $pesanan->status = 'Selesai';
        $pesanan->save();

        return redirect()
            ->route('pesanan.index')
            ->with('success', 'Pesanan telah dikonfirmasi selesai.');
    }
}
