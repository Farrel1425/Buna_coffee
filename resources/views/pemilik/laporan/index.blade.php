@extends('layouts.pemilik')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, var(--primary-brown, #8B4513) 0%, var(--secondary-brown, #A0522D) 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(139, 69, 19, 0.3);
    }

    .page-header h1 {
        margin: 0;
        font-weight: 700;
        font-size: 2.2rem;
        display: flex;
        align-items: center;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .page-header h1 i {
        margin-right: 1rem;
        font-size: 2rem;
    }

    .page-header .subtitle {
        opacity: 0.9;
        font-size: 1rem;
        margin-top: 0.5rem;
    }

    .filter-container {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(139, 69, 19, 0.1);
        border: 1px solid rgba(139, 69, 19, 0.1);
        margin-bottom: 2rem;
    }

    .filter-title {
        color: var(--primary-brown, #8B4513);
        font-weight: 700;
        font-size: 1.3rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        border-bottom: 2px solid rgba(139, 69, 19, 0.1);
        padding-bottom: 0.5rem;
    }

    .filter-title i {
        margin-right: 0.5rem;
        color: var(--secondary-brown, #A0522D);
    }

    .form-label {
        font-weight: 600;
        color: var(--dark-brown, #654321);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        font-size: 0.95rem;
    }

    .form-label i {
        margin-right: 0.5rem;
        color: var(--primary-brown, #8B4513);
        width: 16px;
    }

    .form-control {
        border: 2px solid rgba(139, 69, 19, 0.2);
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background-color: #fff;
        color: var(--dark-brown, #654321);
    }

    .form-control:focus {
        border-color: var(--primary-brown, #8B4513);
        box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25);
        outline: none;
    }

    .form-control:hover {
        border-color: var(--secondary-brown, #A0522D);
    }

    .filter-actions {
        display: flex;
        gap: 1rem;
        align-items: flex-end;
    }

    .btn-filter {
        background: linear-gradient(135deg, var(--primary-brown, #8B4513) 0%, var(--secondary-brown, #A0522D) 100%);
        border: none;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(139, 69, 19, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        cursor: pointer;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(139, 69, 19, 0.4);
        color: white;
    }

    .btn-filter i {
        margin-right: 0.5rem;
    }

    .btn-cetak {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(40, 167, 69, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-cetak:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        color: white;
    }

    .btn-cetak i {
        margin-right: 0.5rem;
    }

    .summary-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .summary-card {
        background: white;
        padding: 1.5rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(139, 69, 19, 0.1);
        border: 1px solid rgba(139, 69, 19, 0.1);
        text-align: center;
        transition: all 0.3s ease;
    }

    .summary-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(139, 69, 19, 0.2);
    }

    .summary-card .icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .summary-card.total-penjualan .icon {
        color: var(--primary-brown, #8B4513);
    }

    .summary-card.total-pesanan .icon {
        color: var(--secondary-brown, #A0522D);
    }

    .summary-card.rata-rata .icon {
        color: #28a745;
    }

    .summary-card h3 {
        color: var(--dark-brown, #654321);
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .summary-card .value {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.3rem;
    }

    .summary-card.total-penjualan .value {
        color: var(--primary-brown, #8B4513);
    }

    .summary-card.total-pesanan .value {
        color: var(--secondary-brown, #A0522D);
    }

    .summary-card.rata-rata .value {
        color: #28a745;
    }

    .summary-card .label {
        font-size: 0.9rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table-container {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(139, 69, 19, 0.1);
        border: 1px solid rgba(139, 69, 19, 0.1);
    }

    .table {
        margin: 0;
        border-radius: 0;
    }

    .table thead th {
        background: linear-gradient(135deg, var(--light-brown, #DEB887) 0%, var(--cream, #F5F5DC) 100%);
        color: var(--dark-brown, #654321);
        font-weight: 700;
        padding: 1.2rem 1rem;
        border: none;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
    }

    .table tbody td {
        padding: 1rem;
        border-bottom: 1px solid rgba(139, 69, 19, 0.1);
        vertical-align: middle;
        color: var(--dark-brown, #654321);
    }

    .table tbody tr {
        transition: all 0.3s ease;
    }

    .table tbody tr:hover {
        background-color: rgba(139, 69, 19, 0.05);
        transform: scale(1.01);
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .tanggal-badge {
        background: rgba(139, 69, 19, 0.1);
        color: var(--primary-brown, #8B4513);
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .metode-badge {
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
    }

    .metode-badge.dine-in {
        background: rgba(40, 167, 69, 0.2);
        color: #28a745;
    }

    .metode-badge.takeaway {
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
    }

    .metode-badge.delivery {
        background: rgba(0, 123, 255, 0.2);
        color: #007bff;
    }

    .total-amount {
        font-weight: 700;
        color: var(--primary-brown, #8B4513);
        font-size: 1.1rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #666;
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--light-brown, #DEB887);
        margin-bottom: 1rem;
    }

    .empty-state h4 {
        color: var(--dark-brown, #654321);
        margin-bottom: 0.5rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 1.8rem;
        }

        .filter-container {
            padding: 1.5rem;
        }

        .filter-actions {
            flex-direction: column;
            width: 100%;
        }

        .btn-filter, .btn-cetak {
            width: 100%;
            justify-content: center;
        }

        .summary-cards {
            grid-template-columns: 1fr;
        }

        .table-container {
            overflow-x: auto;
        }

        .table {
            min-width: 600px;
        }
    }
</style>

<div class="page-header">
    <h1>
        <i class="fas fa-chart-line"></i>
        Laporan Penjualan
    </h1>
    <p class="subtitle mb-0">Analisis dan laporan transaksi penjualan</p>
</div>

<div class="filter-container">
    <div class="filter-title">
        <i class="fas fa-filter"></i>
        Filter Laporan
    </div>

    <form action="{{ route('pemilik.laporan.index') }}" method="GET" class="row g-3">
        <div class="col-md-4">
            <label class="form-label">
                <i class="fas fa-calendar-alt"></i>
                Tanggal Mulai
            </label>
            <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">
                <i class="fas fa-calendar-alt"></i>
                Tanggal Selesai
            </label>
            <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label" style="color: transparent;">Action</label>
            <div class="filter-actions">
                <button type="submit" class="btn-filter">
                    <i class="fas fa-search"></i>
                    Filter
                </button>
                <a href="{{ route('pemilik.laporan.cetak', request()->all()) }}" target="_blank" class="btn-cetak">
                    <i class="fas fa-print"></i>
                    Cetak
                </a>
            </div>
        </div>
    </form>
</div>

@php
$totalPenjualan = $pesanans->sum('total');
$totalPesanan = $pesanans->count();
$rataRata = $totalPesanan > 0 ? $totalPenjualan / $totalPesanan : 0;
@endphp

<div class="summary-cards">
    <div class="summary-card total-penjualan">
        <div class="icon">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="value">Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</div>
        <div class="label">Total Penjualan</div>
    </div>

    <div class="summary-card total-pesanan">
        <div class="icon">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="value">{{ $totalPesanan }}</div>
        <div class="label">Total Pesanan</div>
    </div>

    <div class="summary-card rata-rata">
        <div class="icon">
            <i class="fas fa-calculator"></i>
        </div>
        <div class="value">Rp{{ number_format($rataRata, 0, ',', '.') }}</div>
        <div class="label">Rata-rata per Pesanan</div>
    </div>
</div>

<div class="table-container">
    @if($pesanans->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th><i class="fas fa-calendar me-2"></i>Tanggal Pesan</th>
                    <th><i class="fas fa-user me-2"></i>Nama Pelanggan</th>
                    <th><i class="fas fa-utensils me-2"></i>Metode</th>
                    <th><i class="fas fa-money-bill me-2"></i>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pesanans as $pesanan)
                <tr>
                    <td>
                        <span class="tanggal-badge">
                            {{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->format('d-m-Y') }}
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; align-items: center;">
                            <i class="fas fa-user-circle me-2" style="color: var(--primary-brown, #8B4513); font-size: 1.2rem;"></i>
                            {{ $pesanan->user->nama ?? 'Pelanggan Tidak Dikenal' }}
                        </div>
                    </td>
                    <td>
                        @php
                            $metodeClass = match(strtolower($pesanan->metode)) {
                                'dine in' => 'dine-in',
                                'takeaway' => 'takeaway',
                                'delivery' => 'delivery',
                                default => 'dine-in'
                            };
                        @endphp
                        <span class="metode-badge {{ $metodeClass }}">
                            {{ ucfirst($pesanan->metode) }}
                        </span>
                    </td>
                    <td>
                        <span class="total-amount">
                            Rp{{ number_format($pesanan->total, 0, ',', '.') }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <i class="fas fa-chart-line"></i>
            <h4>Tidak Ada Data Penjualan</h4>
            <p>Belum ada transaksi pada periode yang dipilih</p>
        </div>
    @endif
</div>
@endsection
