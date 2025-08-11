<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
   public function index(Request $request)
    {
        $query = Pesanan::with('user')
            ->where('status', 'selesai');

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('tanggal_pesan', [
                $request->tanggal_mulai,
                $request->tanggal_selesai
            ]);
        }

        $pesanans = $query->latest()->get();

        return view('pemilik.laporan.index', compact('pesanans'));
    }

    public function cetak(Request $request)
    {
        $query = Pesanan::with(['user', 'detailPesanan.menu'])
            ->where('status', 'selesai');

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('tanggal_pesan', [
                $request->tanggal_mulai,
                $request->tanggal_selesai
            ]);
        }

        $pesanans = $query->get();

        return view('pemilik.laporan.pdf', compact('pesanans'));
    }
}
