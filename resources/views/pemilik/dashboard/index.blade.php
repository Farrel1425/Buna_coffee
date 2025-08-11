@extends('layouts.pemilik')

@section('content')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, var(--primary-brown, #8B4513) 0%, var(--secondary-brown, #A0522D) 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(139, 69, 19, 0.3);
    }

    .dashboard-header h1 {
        margin: 0;
        font-weight: 700;
        font-size: 2.5rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .dashboard-header .subtitle {
        opacity: 0.9;
        font-size: 1.1rem;
        margin-top: 0.5rem;
    }

    .chart-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 15px rgba(139, 69, 19, 0.1);
        border: 1px solid rgba(139, 69, 19, 0.1);
        transition: all 0.3s ease;
        height: 100%;
        margin-bottom: 2rem;
    }

    .chart-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(139, 69, 19, 0.2);
    }

    .chart-card h3 {
        color: var(--dark-brown, #654321);
        font-weight: 600;
        font-size: 1.3rem;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--light-brown, #DEB887);
        display: flex;
        align-items: center;
    }

    .chart-card h3 i {
        margin-right: 0.5rem;
        color: var(--primary-brown, #8B4513);
        font-size: 1.1rem;
    }

    .chart-container {
        position: relative;
        height: 300px;
        margin-top: 1rem;
    }

    .chart-container canvas {
        max-height: 100% !important;
    }

    /* Grid Layout yang lebih menarik */
    .chart-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
        gap: 1.5rem;
        margin-top: 1rem;
    }

    /* Responsive untuk mobile */
    @media (max-width: 768px) {
        .chart-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .dashboard-header h1 {
            font-size: 2rem;
        }

        .chart-container {
            height: 250px;
        }
    }

    /* Kategori warna untuk berbagai jenis chart */
    .chart-card.revenue { border-left: 4px solid #28a745; }
    .chart-card.orders { border-left: 4px solid #007bff; }
    .chart-card.status { border-left: 4px solid #ffc107; }
    .chart-card.menu { border-left: 4px solid #dc3545; }
    .chart-card.users { border-left: 4px solid #6f42c1; }
    .chart-card.favorite { border-left: 4px solid #fd7e14; }

    @stack('styles');
</style>

<div class="dashboard-header">
    <h1><i class="fas fa-chart-line me-3"></i>Dashboard Pemilik</h1>
    <p class="subtitle mb-0">Pantau performa bisnis Anda dalam satu tampilan</p>
</div>

<div class="chart-grid">
    <!-- Pesanan Per Bulan -->
    <div class="chart-card orders">
        <h3>
            <i class="fas fa-shopping-cart"></i>
            Pesanan Per Bulan
        </h3>
        <div class="chart-container">
            <canvas id="pesananPerBulan"></canvas>
        </div>
    </div>

    <!-- Pendapatan Per Bulan -->
    <div class="chart-card revenue">
        <h3>
            <i class="fas fa-money-bill-wave"></i>
            Pendapatan Per Bulan
        </h3>
        <div class="chart-container">
            <canvas id="pendapatanPerBulan"></canvas>
        </div>
    </div>

    <!-- Status Pesanan -->
    <div class="chart-card status">
        <h3>
            <i class="fas fa-tasks"></i>
            Status Pesanan
        </h3>
        <div class="chart-container">
            <canvas id="statusPesanan"></canvas>
        </div>
    </div>

    <!-- Menu Terlaris -->
    <div class="chart-card menu">
        <h3>
            <i class="fas fa-fire"></i>
            Menu Terlaris
        </h3>
        <div class="chart-container">
            <canvas id="menuTerlaris"></canvas>
        </div>
    </div>

    <!-- Menu Favorit -->
    <div class="chart-card favorite">
        <h3>
            <i class="fas fa-heart"></i>
            Menu Favorit
        </h3>
        <div class="chart-container">
            <canvas id="menuFavorit"></canvas>
        </div>
    </div>

    <!-- Role User -->
    <div class="chart-card users">
        <h3>
            <i class="fas fa-users"></i>
            Distribusi Pengguna
        </h3>
        <div class="chart-container">
            <canvas id="roleUser"></canvas>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const pesananPerBulan = @json($pesananPerBulan);
    const pendapatanPerBulan = @json($pendapatanPerBulan);
    const statusPesanan = @json($statusPesanan);
    const menuTerlaris = @json($menuTerlaris);
    const menuFavorit = @json($menuFavorit);
    const roleUser = @json($roleUser);

    // Tema warna yang konsisten dengan layout coklat
    const brownTheme = {
        primary: '#8B4513',
        secondary: '#A0522D',
        light: '#DEB887',
        dark: '#654321',
        accent: '#CD853F'
    };

    // Palette warna yang lebih menarik
    const colorPalettes = {
        brown: [
            brownTheme.primary,
            brownTheme.secondary,
            brownTheme.light,
            brownTheme.accent,
            '#D2691E',
            '#BC8F8F'
        ],
        mixed: [
            '#8B4513', '#28a745', '#007bff', '#ffc107', '#dc3545', '#6f42c1'
        ]
    };

    // Fungsi bantu yang diperbaiki
    function createChart(ctxId, type, labels, data, labelName = '', useTheme = 'brown') {
        const ctx = document.getElementById(ctxId);

        new Chart(ctx, {
            type: type,
            data: {
                labels: labels,
                datasets: [{
                    label: labelName,
                    data: data,
                    backgroundColor: type === 'line' ?
                        brownTheme.primary : colorPalettes[useTheme],
                    borderColor: type === 'line' ?
                        brownTheme.primary : colorPalettes[useTheme],
                    borderWidth: type === 'line' ? 3 : 1,
                    fill: type === 'line' ? false : true,
                    tension: type === 'line' ? 0.4 : undefined
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: ['pie', 'doughnut'].includes(type),
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                },
                scales: ['line', 'bar'].includes(type) ? {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(139, 69, 19, 0.1)'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(139, 69, 19, 0.1)'
                        }
                    }
                } : {}
            }
        });
    }

    // Data bulan
    const bulanLabels = Object.keys(pesananPerBulan).map(b => `Bulan ${b}`);

    // Membuat semua chart dengan tema yang konsisten
    createChart('pesananPerBulan', 'line', bulanLabels, Object.values(pesananPerBulan), 'Jumlah Pesanan');
    createChart('pendapatanPerBulan', 'bar', bulanLabels, Object.values(pendapatanPerBulan), 'Pendapatan (Rp)');
    createChart('statusPesanan', 'doughnut', Object.keys(statusPesanan), Object.values(statusPesanan), '', 'mixed');
    createChart('menuTerlaris', 'bar', Object.keys(menuTerlaris), Object.values(menuTerlaris), 'Jumlah Terjual');
    createChart('menuFavorit', 'bar', Object.keys(menuFavorit), Object.values(menuFavorit), 'Rating Favorit');
    createChart('roleUser', 'pie', Object.keys(roleUser), Object.values(roleUser), '', 'mixed');
</script>
@endsection
