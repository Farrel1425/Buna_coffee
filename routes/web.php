<?php

use App\Http\Controllers\Admin\MenuAdminController;
use App\Http\Controllers\Admin\PesananAdminController;

use App\Http\Controllers\Auth\AuthenticatedSessionController;

use App\Http\Controllers\Pembeli\DashboardPembeliController;
use App\Http\Controllers\Pembeli\FavoritController;
use App\Http\Controllers\Pembeli\KeranjangController;
use App\Http\Controllers\Pembeli\MenuPembeliController;

use App\Http\Controllers\Pembeli\PesananController;
use App\Http\Controllers\Pemilik\LaporanController;
use App\Http\Controllers\Pemilik\PemilikcreateAdminController;
use App\Http\Controllers\Pemilik\PemilikDashboardController;
use App\Http\Controllers\Pemilik\StatistikController;
use App\Http\Controllers\RegisterPembeliController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;







//==================================================LOGIC LOGIN=============================================================

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    if (Auth::user()->role == 'admin') {
        return view('admin.menu-admin.index',[MenuAdminController::class, 'index']);
    } elseif (Auth::user()->role == 'pemilik') {
        return view('dashboard.pemilik');
    } elseif (Auth::user()->role == 'pembeli') {
        return view('pembeli.dashboard.index', [DashboardPembeliController::class, 'index']);
    } else {
        abort(403);
    }
})->middleware(['auth'])->name('dashboard');

//===========================================================================================================================

//==================================================REGIS PEMBELI============================================================

// ===Form registrasi pembeli====
Route::middleware('guest')->group(function () {
    Route::get('/register-pembeli', [RegisterPembeliController::class, 'create'])->name('register.pembeli');
    Route::post('/register-pembeli', [RegisterPembeliController::class, 'store'])->name('register.pembeli.store');
});

// ===========Form logout==========
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

//=============================================================================================================================

//=========================================================ADMIN===============================================================

Route::middleware(['auth',RoleMiddleware::class . ':admin',])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // ========== MENU ==========
    Route::get('/menu', [MenuAdminController::class, 'index'])->name('menu-admin.index');
    Route::get('/menu/create', [MenuAdminController::class, 'create'])->name('menu-admin.create');
    Route::post('/menu', [MenuAdminController::class, 'store'])->name('menu-admin.store');
    Route::get('/menu/{id}/edit', [MenuAdminController::class, 'edit'])->name('menu-admin.edit');
    Route::put('/menu/{id}', [MenuAdminController::class, 'update'])->name('menu-admin.update');
    Route::delete('/menu/{id}', [MenuAdminController::class, 'destroy'])->name('menu-admin.destroy');

    Route::get('/pesanan', [PesananAdminController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{id}', [PesananAdminController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{id}/status', [PesananAdminController::class, 'updateStatus'])->name('pesanan.updateStatus');
    Route::delete('/pesanan/{id}', [PesananAdminController::class, 'destroy'])->name('pesanan.destroy');
});

//=============================================================================================================================

//===========================================================PEMBELI===========================================================

Route::middleware(['auth', RoleMiddleware::class . ':pembeli'])
    ->prefix('pembeli')
    ->name('pembeli.')
    ->group(function () {

    // ========== DASHBOARD ==========
     Route::get('/dashboard-pembeli', [DashboardPembeliController::class, 'index'])->name('dashboard.index');

    // ========== MENU ==========
    Route::get('/menu', [MenuPembeliController::class, 'index'])->name('menu.index');

    // ========== KERANJANG ==========
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang/tambah', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::delete('/keranjang/{id}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');
    Route::post('/keranjang/update-jumlah/{id}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::post('/keranjang/update-catatan/{id}', [KeranjangController::class, 'updateCatatan'])->name('keranjang.updateCatatan');

    // ========== CHECKOUT ==========
    Route::get('/checkout', [PesananController::class, 'form'])->name('checkout.form');
    Route::post('/checkout', [PesananController::class, 'proses'])->name('checkout.proses');

    // ========== FAVORIT ==========
    Route::get('/favorit', [FavoritController::class, 'index'])->name('favorit.index');
    Route::post('/favorit/{menu_id}', [FavoritController::class, 'store'])->name('favorit.store');
    Route::delete('/favorit/{id}', [FavoritController::class, 'destroy'])->name('favorit.destroy');
    Route::post('/favorit/{id}/tambah-ke-keranjang', [FavoritController::class, 'tambahKeKeranjang'])->name('favorit.tambahKeKeranjang');
    Route::post('/toggle-favorit', [FavoritController::class, 'toggle'])->name('favorit.toggle');


    // ========== PESANAN ==========
    Route::get('/pesanan/riwayat', [PesananController::class, 'riwayat'])->name('pesanan.riwayat');
    Route::get('/pesanan/{id}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{id}/upload-bukti', [PesananController::class, 'uploadBukti'])->name('pesanan.upload_bukti');
});

//==================================================================================================================================

//========================================================PEMILIK===================================================================
Route::middleware(['auth', RoleMiddleware::class . ':pemilik'])
    ->prefix('pemilik')
    ->name('pemilik.')
    ->group(function () {

    // ====Statistik Pembelian====
    Route::get('/statistik', [StatistikController::class, 'index'])->name('statistik.index');
    Route::get('/statistik/pdf', [StatistikController::class, 'exportPdf'])->name('statistik.pdf');

    // =======Kelola Admin========
    Route::get('/admin', [PemilikcreateAdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/create', [PemilikcreateAdminController::class, 'create'])->name('admin.create');
    Route::post('/admin', [PemilikcreateAdminController::class, 'store'])->name('admin.store');
    Route::get('/admin/{id}/edit', [PemilikcreateAdminController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/{id}', [PemilikcreateAdminController::class, 'update'])->name('admin.update');
    Route::delete('/admin/{id}', [PemilikcreateAdminController::class, 'destroy'])->name('admin.destroy');

    // =======Dashboard========
    Route::get('/dashboard', [PemilikDashboardController::class, 'index'])->name('dashboard');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
});
//==================================================================================================================================

require __DIR__.'/auth.php';
