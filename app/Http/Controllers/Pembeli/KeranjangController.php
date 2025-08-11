<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $keranjangs = Keranjang::with('menu')->where('id_user', $userId)->get();
        return view('pembeli.keranjang.index', compact('keranjangs'));
    }

    public function destroy($id)
    {
        $item = Keranjang::where('id_user', Auth::id())->findOrFail($id);
        $item->delete();

        return redirect()->route('pembeli.keranjang.index')->with('success', 'Item berhasil dihapus dari keranjang!');
    }

    public function tambah(Request $request)
    {
        // Validasi inputan
        $request->validate([
            'id_menu' => 'required|exists:menus,id',
            'jumlah' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:255',
        ]);

        // Ambil data menu berdasarkan ID
        $menu = Menu::findOrFail($request->id_menu);

        // Hitung total harga
        $totalHarga = $menu->harga * $request->jumlah;

        // Cek apakah menu sudah ada di keranjang user
        $keranjangLama = Keranjang::where('id_user', Auth::id())
            ->where('id_menu', $request->id_menu)
            ->first();

        if ($keranjangLama) {
            // Jika sudah ada, update jumlah dan total harga
            $keranjangLama->jumlah += $request->jumlah;


            $keranjangLama->total_harga = $menu->harga * $keranjangLama->jumlah;
            if ($request->filled('catatan')) {$keranjangLama->catatan = $request->catatan;}
            $keranjangLama->save();
        } else {
            // Jika belum ada, buat entri baru
            Keranjang::create([
                'id_user' => Auth::id(),
                'id_menu' => $menu->id,
                'jumlah' => $request->jumlah,
                'catatan' => $request->catatan,
                'total_harga' => $totalHarga,
            ]);
        }


        return redirect()->route('pembeli.menu.index')->with('success', 'Menu berhasil ditambahkan ke keranjang!');
    }


    public function update(Request $request, $id)
    {
        $keranjang = Keranjang::findOrFail($id);

        if ($request->has('jumlah')) {
            $keranjang->jumlah = $request->jumlah;
        }
        // Hitung ulang total_harga
        if ($keranjang->menu) {
            $keranjang->total_harga = $keranjang->jumlah * $keranjang->menu->harga;
        }

        $keranjang->save();

        return response()->json(['message' => 'Berhasil diperbarui']);
    }

    public function updateCatatan(Request $request, $id)
    {
         $request->validate([
            'catatan' => 'nullable|string',
        ]);

        $keranjang = Keranjang::findOrFail($id);
        $keranjang->catatan = $request->catatan;
        $keranjang->save();

        return response()->json(['success' => true]);
    }

    

}
