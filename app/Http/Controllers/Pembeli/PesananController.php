<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Models\Poin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    public function form()
    {
        $keranjangs = Keranjang::with('menu')->where('id_user', Auth::id())->get();
        $total = $keranjangs->sum(function ($item) {
            return $item->menu->harga * $item->jumlah;
        });

        $bulan = Carbon::now()->format('Y-m');
        $poin = Poin::where('user_id', Auth::id())->where('bulan', $bulan)->first();
        $jumlahPoin = $poin ? $poin->jumlah_poin : 0;

        return view('pembeli.keranjang.checkout', [
            'keranjangs' => $keranjangs,
            'totalBelanja' => $total,
            'poin' => $jumlahPoin,
            'norek' => '1234567890 (Bank XYZ)'
        ]);
    }


    public function proses(Request $request)
    {
        $request->validate([
            'metode' => 'required|in:antar,ambil',
            'alamat' => 'required_if:metode,diantar',
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $userId = Auth::id();

        // Upload bukti transfer
        $buktiPath = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

        $keranjangs = Keranjang::with('menu')->where('id_user', $userId)->get();
        if ($keranjangs->isEmpty()) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $totalAwal = $keranjangs->sum(function ($item) {
            return $item->menu->harga * $item->jumlah;
        });

        $bulan = Carbon::now()->format('Y-m');
        $poin = Poin::where('user_id', $userId)->where('bulan', $bulan)->first();
        $jumlahPoin = $poin ? $poin->jumlah_poin : 0;

        $pakaiPoin = $request->has('pakai_poin');
        $potongan = 0;

        if ($pakaiPoin && $jumlahPoin > 0) {
            $potongan = min($jumlahPoin * 100, $totalAwal);
            $totalAkhir = $totalAwal - $potongan;
        } else {
            $totalAkhir = $totalAwal;
        }

        // Buat pesanan
        $pesanan = Pesanan::create([
            'user_id' => $userId,
            'metode' => $request->metode,
            'alamat_pengiriman' => $request->alamat,
            'bukti_transfer' => $buktiPath,
            'status' => 'menunggu',
            'total' => $totalAkhir,
        ]);

        // Buat detail pesanan
        foreach ($keranjangs as $item) {
            DetailPesanan::create([
                'pesanan_id' => $pesanan->id,
                'menu_id' => $item->id_menu,
                'jumlah' => $item->jumlah,
                'catatan' => $item->catatan,
                'subtotal' => $item->menu->harga,
            ]);
        }

        // Kosongkan keranjang
        Keranjang::where('id_user', $userId)->delete();

        // Tambah poin dari jumlah item
        $totalItem = $keranjangs->sum('jumlah');
        if ($poin) {
            $poin->jumlah_poin += $totalItem;
        } else {
            $poin = new Poin([
                'user_id' => $userId,
                'bulan' => $bulan,
                'jumlah_poin' => $totalItem,
            ]);
        }

        // Jika pakai poin, kurangi sesuai diskon
        if ($pakaiPoin && $potongan > 0) {
            $poin->jumlah_poin -= floor($potongan / 100);
            if ($poin->jumlah_poin < 0) {
                $poin->jumlah_poin = 0;
            }
        }

        $poin->save();

        return redirect()->route('pembeli.keranjang.index')->with('success', 'Pesanan berhasil dibuat!');
    }


    public function riwayat()
    {
        $userId = Auth::id();
        $pesanans = Pesanan::with('DetailPesanan')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pembeli.pesanan.index', compact('pesanans'));
    }

    public function show($id)
    {
       $pesanan = Pesanan::with('detailPesanan.menu')->findOrFail($id);

        // Tambahkan properti harga di setiap detail (ambil dari kolom subtotal)
        $pesanan->detailPesanan->transform(function ($detail) {
            // asumsikan 'subtotal' di DB adalah harga per unit
            $detail->harga = (float) $detail->subtotal;
            return $detail;
        });

        // Hitung subtotal dari detail_pesanans (harga * jumlah)
        $subtotal = $pesanan->detailPesanan->sum(function ($detail) {
            return $detail->harga * $detail->jumlah;
        });

        // Total yang dipakai customer di tabel pesanan
        $totalBayar = (float) $pesanan->total;

        // Diskon = selisih subtotal dan total bayar
        $diskon = $subtotal - $totalBayar;
        if ($diskon < 0) {
            $diskon = 0;
        }

        return view('pembeli.pesanan.show', compact('pesanan', 'subtotal', 'diskon', 'totalBayar'));
    }


}

