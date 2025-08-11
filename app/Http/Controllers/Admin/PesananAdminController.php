<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PesananAdminController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with(['user', 'detailPesanan.menu'])->latest()->get();

        return view('admin.pesanan.index', compact('pesanans'));
    }

    public function show($id)
    {
        $pesanan = Pesanan::with(['user', 'detailPesanan.menu'])->findOrFail($id);

        // Hitung subtotal keseluruhan dari harga_satuan * jumlah
        $subtotal = $pesanan->detailPesanan->sum(function ($detail) {
            return $detail->subtotal * $detail->jumlah;
        });

        // Ambil total bayar dari tabel pesanan
        $totalBayar = (float) $pesanan->total;

        // Hitung diskon
        $diskon = $subtotal - $totalBayar;
        if ($diskon < 0) {
            $diskon = 0;
        }

        return view('admin.pesanan.show', compact('pesanan', 'subtotal', 'diskon', 'totalBayar'));
    }

    public function updateStatus($id)
    {
        $pesanan = Pesanan::findOrFail($id);

        if ($pesanan->status === 'menunggu') {
            $pesanan->status = 'dikonfirmasi';
        } elseif ($pesanan->status === 'dikonfirmasi') {
            $pesanan->status = 'selesai';
        }

        $pesanan->save();

        return redirect()->back()->with('success', 'Status pesanan diperbarui.');
    }

    public function destroy($id)
    {
        $pesanan = Pesanan::with('detailPesanan')->findOrFail($id);

        // Hapus bukti transfer jika ada
        if ($pesanan->bukti_transfer && Storage::disk('public')->exists($pesanan->bukti_transfer)) {
            Storage::disk('public')->delete($pesanan->bukti_transfer);
        }

        // Hapus detail pesanan terkait
        $pesanan->detailPesanan()->delete();

        // Hapus pesanan
        $pesanan->delete();

        return redirect()->route('admin.pesanan.index')->with('success', 'Pesanan berhasil dihapus.');
    }

}
