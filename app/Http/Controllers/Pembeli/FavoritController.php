<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Favorit;
use App\Models\Keranjang;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoritController extends Controller
{
    public function index()
    {
        $favorits = Favorit::with('menu')->where('user_id', Auth::id())->get();
        return view('pembeli.favorit.index', compact('favorits'));
    }

    public function store($menu_id)
    {
        Favorit::firstOrCreate([
            'user_id' => Auth::id(),
            'menu_id' => $menu_id,
        ]);

        return redirect()->back()->with('success', 'Menu ditambahkan ke favorit.');
    }

    public function destroy($id)
    {
        $favorit = Favorit::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $favorit->delete();

        return redirect()->back()->with('success', 'Menu dihapus dari favorit.');
    }

    public function tambahKeKeranjang($id)
    {
        $userId = Auth::id();
        $menu = Menu::findOrFail($id); // Pastikan ambil harga dari menu

        // Cek apakah menu sudah ada di keranjang user
        $existing = Keranjang::where('id_user', $userId)
                            ->where('id_menu', $id)
                            ->first();

        if ($existing) {
            $existing->jumlah += 1;
            $existing->total_harga = $menu->harga * $existing->jumlah; // Hitung ulang total
            $existing->save();
        } else {
            Keranjang::create([
                'id_user' => $userId,
                'id_menu' => $id,
                'jumlah' => 1,
                'total_harga' => $menu->harga, // Jumlah 1 × harga menu
            ]);
        }

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan ke keranjang!');
    }


    public function toggle(Request $request)
    {
        $userId = Auth::id();
        $menuId = $request->menu_id;

        $favorit = Favorit::where('user_id', $userId)
            ->where('menu_id', $menuId)
            ->first();

        if ($favorit) {
            $favorit->delete();
            return response()->json(['status' => 'removed']);
        } else {
            Favorit::create([
                'user_id' => $userId,
                'menu_id' => $menuId,
            ]);
            return response()->json(['status' => 'added']);
        }
    }


}
