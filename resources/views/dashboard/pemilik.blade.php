<div class="card mb-3">
    <div class="card-header bg-primary text-white">Dashboard Pemilik</div>
    <div class="card-body">
        <p>Selamat datang, Pemilik!</p>
        <ul>
            <li>Lihat Laporan Penjualan</li>
            <li>Kelola Admin</li>
            <li>Statistik Harian</li>
            <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
        </ul>
    </div>
</div>
