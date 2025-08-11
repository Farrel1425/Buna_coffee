<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardPembeliController extends Controller
{
    public function index()
    {
        $menus = Menu::all(); // Atau tambahkan filter sesuai kebutuhan
        $menus = Menu::with(['favorit' => function ($q) {
            $q->where('user_id', Auth::id());
        }])->get();


        return view('pembeli.dashboard.index', compact('menus'));
    }
}
