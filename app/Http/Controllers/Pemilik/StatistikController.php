<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StatistikController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->from;
        $to = $request->to;

        $query = Transaksi::with('user')->orderBy('created_at', 'desc');

        if ($from && $to) {
            $query->whereBetween('created_at', [$from, $to]);
        }

        $transaksis = $query->get();

        return view('pemilik.statistik.index', compact('transaksis', 'from', 'to'));
    }

    public function exportPdf(Request $request)
    {
        $from = $request->from;
        $to = $request->to;

        $query = Transaksi::with('user');

        if ($from && $to) {
            $query->whereBetween('created_at', [$from, $to]);
        }

        $transaksis = $query->get();

        $pdf = PDF::loadView('pemilik.statistik.pdf', compact('transaksis', 'from', 'to'));
        return $pdf->download('laporan-transaksi.pdf');
    }
}
