<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BUNA COFFEE - Dashboard Pembeli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        :root {
            --primary-brown: #8B4513;
            --secondary-brown: #A0522D;
            --light-brown: #DEB887;
            --cream: #F5F5DC;
            --dark-brown: #654321;
            --coffee-gradient: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            --shadow-soft: 0 4px 20px rgba(139, 69, 19, 0.1);
            --shadow-hover: 0 8px 30px rgba(139, 69, 19, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            color: #333;
        }

        /* Modern Navbar */
        .navbar-custom {
            background: var(--coffee-gradient);
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-soft);
            padding: 0.5rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            border: none;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            text-decoration: none;
            padding: 0.5rem 0;
        }

        .navbar-brand:hover {
            color: white !important;
            text-decoration: none;
            transform: translateY(-2px);
        }

        .navbar-brand::before {
            content: '☕';
            font-size: 1.5rem;
            animation: steam 2s ease-in-out infinite alternate;
        }

        @keyframes steam {
            0% { transform: translateY(0px) rotate(0deg); }
            100% { transform: translateY(-3px) rotate(5deg); }
        }

        .navbar-toggler {
            border: none !important;
            box-shadow: none !important;
            padding: 0.25rem 0.5rem;
            outline: none !important;
        }

        .navbar-toggler:focus {
            box-shadow: none !important;
            outline: none !important;
        }

        .navbar-toggler-icon {
            background-image: url('data:image/svg+xml,%3csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30"%3e%3cpath stroke="rgba%28255, 255, 255, 0.8%29" stroke-linecap="round" stroke-miterlimit="10" stroke-width="2" d="M4 7h22M4 15h22M4 23h22"/%3e%3c/svg%3e') !important;
        }

        .navbar-nav {
            align-items: center;
        }

        .nav-link-custom {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 0.6rem 1rem !important;
            border-radius: 20px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin: 0.2rem;
            border: none;
            background: transparent;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .nav-link-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transition: left 0.3s ease;
        }

        .nav-link-custom:hover {
            color: white !important;
            background: rgba(255, 255, 255, 0.15);
            text-decoration: none;
            transform: translateY(-2px);
        }

        .nav-link-custom:hover::before {
            left: 100%;
        }

        .logout-btn {
            background: rgba(220, 53, 69, 0.8) !important;
            border: none !important;
            color: white !important;
            font-weight: 500;
            padding: 0.6rem 1rem !important;
            border-radius: 20px;
            transition: all 0.3s ease;
            margin: 0.2rem;
        }

        .logout-btn:hover {
            background: rgba(220, 53, 69, 1) !important;
            color: white !important;
            text-decoration: none !important;
            transform: translateY(-2px);
        }

        /* Cart Badge */
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        /* Main Content */
        .main-content {
            padding: 2rem 0;
            min-height: calc(100vh - 80px);
        }

        /* Welcome Banner */
        .welcome-banner {
            background: var(--coffee-gradient);
            border-radius: 20px;
            padding: 2rem;
            color: white;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-soft);
            position: relative;
            overflow: hidden;
        }

        .welcome-banner::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 200px;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/><circle cx="50" cy="50" r="30" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1.5"/><circle cx="50" cy="50" r="20" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></svg>') center/contain no-repeat;
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .welcome-text h2 {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .welcome-text p {
            opacity: 0.9;
            margin: 0;
        }

        /* Cards */
        .card-modern {
            border: none;
            border-radius: 15px;
            box-shadow: var(--shadow-soft);
            transition: all 0.3s ease;
            overflow: hidden;
            background: white;
        }

        .card-modern:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .card-modern .card-body {
            padding: 1.5rem;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .action-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: var(--shadow-soft);
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            position: relative;
            overflow: hidden;
            border: none;
            cursor: pointer;
        }

        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
            transition: left 0.6s;
        }

        .action-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
            color: inherit;
            text-decoration: none;
        }

        .action-card:hover::before {
            left: 100%;
        }

        .action-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
            background: var(--coffee-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .action-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark-brown);
        }

        .action-desc {
            color: #666;
            font-size: 0.9rem;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.4rem;
            }

            .welcome-banner {
                padding: 1.5rem;
                text-align: center;
            }

            .quick-actions {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1rem;
            }

            .action-card {
                padding: 1rem;
            }

            .action-icon {
                font-size: 2.5rem;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Footer */
        .footer-custom {
            background: var(--dark-brown);
            color: white;
            text-align: center;
            padding: 1rem 0;
            margin-top: 3rem;
        }

        /* Notification Toast */
        .toast-custom {
            background: var(--coffee-gradient);
            color: white;
            border: none;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#">
                BUNA COFFEE
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link-custom" href="#">
                            <i class="fas fa-coffee me-1"></i> Menu
                        </a>
                    </li>
                    <li class="nav-item position-relative">
                        <a class="nav-link-custom" href="#">
                            <i class="fas fa-shopping-cart me-1"></i> Keranjang
                            <span class="cart-badge" id="cartBadge">0</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom" href="#">
                            <i class="fas fa-history me-1"></i> Riwayat
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom" href="#">
                            <i class="fas fa-heart me-1"></i> Favorit
                        </a>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link-custom logout-btn" type="button">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container main-content">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <div class="welcome-text">
                <h2><i class="fas fa-coffee me-2"></i>Selamat Datang di BUNA COFFEE</h2>
                <p>Nikmati pengalaman coffee shop terbaik dengan menu pilihan berkualitas premium</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="#" class="action-card">
                <i class="fas fa-coffee action-icon"></i>
                <h5 class="action-title">Jelajahi Menu</h5>
                <p class="action-desc">Temukan berbagai pilihan kopi dan makanan lezat</p>
            </a>

            <a href="#" class="action-card">
                <i class="fas fa-shopping-cart action-icon"></i>
                <h5 class="action-title">Keranjang Saya</h5>
                <p class="action-desc">Lihat dan kelola pesanan Anda</p>
            </a>

            <a href="#" class="action-card">
                <i class="fas fa-history action-icon"></i>
                <h5 class="action-title">Riwayat Pesanan</h5>
                <p class="action-desc">Lacak status dan histori pemesanan</p>
            </a>

            <a href="#" class="action-card">
                <i class="fas fa-heart action-icon"></i>
                <h5 class="action-title">Menu Favorit</h5>
                <p class="action-desc">Akses cepat ke menu kesukaan Anda</p>
            </a>
        </div>

        <!-- Content Area -->
        <div class="row">
            <div class="col-12">
                <div class="card-modern">
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="container mt-4">
                            <h2 class="mb-4">Menu Tersedia</h2>
                            <div class="row">
                                @foreach ($menus as $menu)
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100">
                                        @if ($menu->gambar)
                                            <img src="{{ asset('storage/' . $menu->gambar) }}" class="card-img-top img-fixed" alt="{{ $menu->nama_menu }}">
                                        @else
                                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSDq3pR0UTAWsqSJu5QHMx-OyFn-quQ5k7kvw&s" alt="No Image">
                                        @endif
                                        <div class="card-body d-flex flex-column">
                                            <h5 class="card-title">{{ $menu->nama_menu }}</h5>
                                            <p class="card-text">{{ $menu->deskripsi }}</p>
                                            <p class="card-text fw-bold">Rp{{ number_format($menu->harga) }}</p>

                                            {{-- Tombol favorit --}}
                                            <button class="btn-fav" data-menu-id="{{ $menu->id }}">
                                                @php
                                                    $isFavorit = $menu->favorit()->where('user_id', auth()->id())->exists();
                                                @endphp
                                                <i class="{{ $isFavorit ? 'fa-solid text-danger' : 'fa-regular text-muted' }} fa-heart"></i>
                                            </button>
                                            <form action="{{ route('pembeli.keranjang.tambah') }}" method="POST" class="mt-auto">
                                                @csrf
                                                <input type="hidden" name="id_menu" value="{{ $menu->id }}">

                                                <div class="mb-2">
                                                    <label for="jumlah-{{ $menu->id }}" class="form-label">Jumlah</label>
                                                    <input type="number" name="jumlah" id="jumlah-{{ $menu->id }}" value="1" min="1" class="form-control form-control-sm" required>
                                                </div>

                                                <div class="mb-2">
                                                    <label for="catatan-{{ $menu->id }}" class="form-label">Catatan (opsional)</label>
                                                    <input type="text" name="catatan" id="catatan-{{ $menu->id }}" class="form-control form-control-sm" placeholder="">
                                                </div>

                                                <button type="submit" class="btn btn-keranjang btn-sm w-100">+ Keranjang</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container">
            <p class="mb-0">&copy; 2024 BUNA COFFEE. Crafted with <i class="fas fa-heart text-danger"></i> for coffee lovers</p>
        </div>
    </footer>

    <!-- Toast Container -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="liveToast" class="toast toast-custom" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-transparent border-0 text-white">
                <i class="fas fa-coffee me-2"></i>
                <strong class="me-auto">BUNA COFFEE</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toastMessage">
                <!-- Toast message will be inserted here -->
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Update cart badge
        function updateCartBadge(count) {
            const badge = document.getElementById('cartBadge');
            if (badge) {
                badge.textContent = count;
                badge.style.display = count > 0 ? 'flex' : 'none';
            }
        }

        // Show toast notification
        function showToast(message, type = 'success') {
            const toastElement = document.getElementById('liveToast');
            const toastMessage = document.getElementById('toastMessage');
            const toast = new bootstrap.Toast(toastElement);

            toastMessage.innerHTML = message;

            if (type === 'error') {
                toastElement.classList.add('bg-danger');
            } else {
                toastElement.classList.remove('bg-danger');
            }

            toast.show();
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Add smooth scrolling
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Add loading animation to buttons on click
            document.querySelectorAll('.action-card, .nav-link-custom').forEach(element => {
                element.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    if (icon && !this.classList.contains('logout-btn')) {
                        const originalClass = icon.className;
                        icon.className = 'fas fa-spinner fa-spin';
                        setTimeout(() => {
                            icon.className = originalClass;
                        }, 1000);
                    }
                });
            });

            // Update cart badge on page load (example)
            updateCartBadge(0); // Replace with actual cart count
        });

        // Add some interactive effects
        document.querySelectorAll('.action-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                const icon = this.querySelector('.action-icon');
                icon.style.transform = 'scale(1.1) rotateY(360deg)';
                icon.style.transition = 'all 0.6s ease';
            });

            card.addEventListener('mouseleave', function() {
                const icon = this.querySelector('.action-icon');
                icon.style.transform = 'scale(1) rotateY(0deg)';
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
