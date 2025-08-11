<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\User;
use App\Models\Favorit;
use Illuminate\Support\Facades\DB;

class PemilikDashboardController extends Controller
{
    public function index()
    {
        // Pesanan per bulan
        $pesananPerBulan = Pesanan::selectRaw('MONTH(tanggal_pesan) as bulan, COUNT(*) as total')
            ->groupByRaw('MONTH(tanggal_pesan)')
            ->pluck('total', 'bulan');

        // Pendapatan per bulan
        $pendapatanPerBulan = Pesanan::where('status', 'selesai')
            ->selectRaw('MONTH(tanggal_pesan) as bulan, SUM(total) as total')
            ->groupByRaw('MONTH(tanggal_pesan)')
            ->pluck('total', 'bulan');

        // Status pesanan
        $statusPesanan = Pesanan::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Menu paling laris
        $menuTerlaris = DetailPesanan::join('menus', 'detail_pesanans.menu_id', '=', 'menus.id')
            ->select('menus.nama_menu', DB::raw('SUM(detail_pesanans.jumlah) as total'))
            ->groupBy('menus.nama_menu')
            ->orderByDesc('total')
            ->take(5)
            ->pluck('total', 'menus.nama_menu');

        // Menu paling difavoritkan
        $menuFavorit = Favorit::join('menus', 'favorits.menu_id', '=', 'menus.id')
            ->select('menus.nama_menu', DB::raw('COUNT(favorits.id) as total'))
            ->groupBy('menus.nama_menu')
            ->orderByDesc('total')
            ->take(5)
            ->pluck('total', 'menus.nama_menu');

        // Role user
        $roleUser = User::selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        return view('pemilik.dashboard.index', compact(
            'pesananPerBulan',
            'pendapatanPerBulan',
            'statusPesanan',
            'menuTerlaris',
            'menuFavorit',
            'roleUser'
        ));
    }
}
