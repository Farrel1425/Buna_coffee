@extends('layouts.pembeli')

@push('styles')
<style>
    :root {
        --primary-brown: #8B4513;
        --secondary-brown: #A0522D;
        --light-brown: #DEB887;
        --cream: #F5F5DC;
        --dark-brown: #654321;
        --coffee-gradient: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
        --success-color: #8B4513;
        --success-hover: #8B4513;
        --danger-color: #ef4444;
        --text-primary: #2d1810;
        --text-secondary: #6b4423;
        --bg-card: #ffffff;
        --shadow-soft: 0 4px 20px rgba(139, 69, 19, 0.1);
        --shadow-md: 0 8px 25px rgba(139, 69, 19, 0.15);
        --shadow-hover: 0 12px 35px rgba(139, 69, 19, 0.25);
        --border-radius: 15px;
        --coffee-light: rgba(139, 69, 19, 0.1);
        --coffee-border: rgba(139, 69, 19, 0.2);
    }

    body {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 100vh;
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .hero-section {
        background: var(--coffee-gradient);
        padding: 3rem 0;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        border-radius: 0 0 30px 30px;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        right: -100px;
        width: 300px;
        height: 300px;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/><circle cx="50" cy="50" r="30" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1.5"/><circle cx="50" cy="50" r="20" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></svg>') center/contain no-repeat;
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .hero-title {
        color: white;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 0 3px 6px rgba(0, 0, 0, 0.3);
        position: relative;
        z-index: 2;
    }

    .hero-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.1rem;
        font-weight: 400;
        position: relative;
        z-index: 2;
    }

    .card-img-container {
        position: relative;
        overflow: hidden;
        height: 220px;
        border-radius: var(--border-radius) var(--border-radius) 0 0;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .img-fixed {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        border-radius: 0;
        transition: transform 0.3s ease;
        display: block;
    }

    .img-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--cream) 0%, var(--light-brown) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--dark-brown);
        font-size: 1.2rem;
        font-weight: 500;
        flex-direction: column;
        gap: 0.5rem;
    }

    .img-placeholder i {
        font-size: 2rem;
        color: var(--primary-brown);
    }

    .card {
        border: none;
        border-radius: var(--border-radius);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        background: var(--bg-card);
        box-shadow: var(--shadow-soft);
        overflow: hidden;
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-hover);
        border-color: var(--coffee-border);
    }

    .card:hover .img-fixed {
        transform: scale(1.08);
    }

    .card-body {
        padding: 1.75rem;
        position: relative;
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 1rem;
    }

    .card-title {
        font-size: 1.35rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
        line-height: 1.3;
        min-height: 2.6em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .card-text {
        color: var(--text-secondary);
        line-height: 1.6;
        margin: 0;
        font-size: 0.95rem;
        flex: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 4.5em;
    }

    .card-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary-brown);
        margin: 0;
        text-align: center;
        padding: 0.75rem 0;
        background: linear-gradient(135deg, var(--coffee-light) 0%, rgba(160, 82, 45, 0.1) 100%);
        border-radius: 10px;
        border: 1px solid var(--coffee-border);
        position: relative;
        overflow: hidden;
    }

    .card-price::before {
        content: '☕';
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.2rem;
        opacity: 0.6;
    }

    .btn-fav {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid var(--coffee-border);
        border-radius: 50%;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        backdrop-filter: blur(15px);
        z-index: 5;
        box-shadow: 0 3px 15px rgba(139, 69, 19, 0.2);
    }

    .btn-fav:hover {
        background: rgba(255, 255, 255, 1);
        transform: scale(1.15);
        box-shadow: 0 6px 20px rgba(139, 69, 19, 0.3);
        border-color: var(--primary-brown);
    }

    .btn-fav i {
        font-size: 1.3rem;
        transition: all 0.3s ease;
    }

    .order-form {
        margin-top: auto;
        padding-top: 1.25rem;
        border-top: 2px solid var(--coffee-light);
    }

    .form-row {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .quantity-group {
        flex: 0 0 110px;
    }

    .notes-group {
        flex: 1;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.85rem;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label::before {
        content: '';
        width: 3px;
        height: 15px;
        background: var(--coffee-gradient);
        border-radius: 2px;
    }

    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        background: #f8f9fa;
        font-size: 0.95rem;
        font-weight: 500;
    }

    .form-control:focus {
        border-color: var(--primary-brown);
        box-shadow: 0 0 0 3px var(--coffee-light);
        background: white;
        outline: none;
    }

    .form-control-sm {
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
    }

    .btn-keranjang {
        background: var(--coffee-gradient);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 1rem 1.5rem;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 1rem;
        box-shadow: 0 4px 15px rgba(139, 69, 19, 0.3);
    }

    .btn-keranjang:hover {
        background: linear-gradient(135deg, var(--dark-brown) 0%, var(--primary-brown) 100%);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(139, 69, 19, 0.4);
        color: white;
    }

    .btn-keranjang:before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .btn-keranjang:hover:before {
        left: 100%;
    }

    .btn-keranjang::after {
        content: '🛒';
        margin-left: 0.5rem;
    }

    .alert-success {
        border: none;
        border-radius: var(--border-radius);
        padding: 1.25rem 1.75rem;
        margin-bottom: 2rem;
        background: var(--coffee-gradient);
        color: white;
        box-shadow: var(--shadow-soft);
        position: relative;
        overflow: hidden;
    }

    .alert-success::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: rgba(255, 255, 255, 0.4);
    }

    .alert-success::after {
        content: '✓';
        position: absolute;
        right: 1.5rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.5rem;
        font-weight: bold;
    }

    .container {
        max-width: 1400px;
        padding: 0 2rem;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 2.5rem;
        padding: 1.5rem 0;
    }

    /* Tablet Responsiveness */
    @media (max-width: 992px) {
        .menu-grid {
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .hero-title {
            font-size: 2.2rem;
        }

        .container {
            padding: 0 1.5rem;
        }
    }

    /* Mobile Tablet */
    @media (max-width: 768px) {
        .container {
            padding: 0 1rem;
        }

        .menu-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
            padding: 1rem 0;
        }

        .hero-title {
            font-size: 1.8rem;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1rem;
            padding: 0 1rem;
        }

        .hero-section {
            padding: 2rem 0;
            margin-bottom: 1.5rem;
        }

        .card-body {
            padding: 1.25rem;
            gap: 0.75rem;
        }

        .card-title {
            font-size: 1.2rem;
            min-height: auto;
        }

        .card-text {
            font-size: 0.9rem;
            -webkit-line-clamp: 2;
            min-height: 3em;
        }

        .card-price {
            font-size: 1.3rem;
            padding: 0.6rem 0;
        }

        .form-row {
            flex-direction: column;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .quantity-group {
            flex: none;
        }

        .form-label {
            font-size: 0.8rem;
            margin-bottom: 0.4rem;
        }

        .form-control {
            padding: 0.6rem 0.8rem;
            font-size: 0.9rem;
        }

        .btn-keranjang {
            padding: 0.8rem 1rem;
            font-size: 0.85rem;
            margin-top: 0.75rem;
        }

        .btn-fav {
            width: 40px;
            height: 40px;
            top: 0.75rem;
            right: 0.75rem;
        }

        .btn-fav i {
            font-size: 1.1rem;
        }

        .card-img-container {
            height: 200px;
        }

        .order-form {
            padding-top: 1rem;
        }

        .alert-success {
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }
    }

    /* Mobile Phone */
    @media (max-width: 480px) {
        .container {
            padding: 0 0.75rem;
        }

        .menu-grid {
            gap: 1.25rem;
            padding: 0.75rem 0;
        }

        .hero-section {
            padding: 1.5rem 0;
            margin-bottom: 1rem;
        }

        .hero-title {
            font-size: 1.6rem;
            margin-bottom: 0.4rem;
        }

        .hero-subtitle {
            font-size: 0.9rem;
            padding: 0 0.5rem;
        }

        .card {
            margin: 0 0.25rem;
        }

        .card-body {
            padding: 1rem;
            gap: 0.6rem;
        }

        .card-title {
            font-size: 1.1rem;
            line-height: 1.3;
        }

        .card-text {
            font-size: 0.85rem;
            line-height: 1.4;
            -webkit-line-clamp: 2;
            min-height: 2.5em;
        }

        .card-price {
            font-size: 1.2rem;
            padding: 0.5rem 0;
        }

        .card-price::before {
            font-size: 1rem;
            left: 0.75rem;
        }

        .card-img-container {
            height: 180px;
        }

        .img-placeholder {
            font-size: 1rem;
            gap: 0.4rem;
        }

        .img-placeholder i {
            font-size: 1.5rem;
        }

        .form-row {
            gap: 0.6rem;
            margin-bottom: 0.8rem;
        }

        .form-label {
            font-size: 0.75rem;
            margin-bottom: 0.3rem;
        }

        .form-label::before {
            width: 2px;
            height: 12px;
        }

        .form-control {
            padding: 0.5rem 0.7rem;
            font-size: 0.85rem;
        }

        .btn-keranjang {
            padding: 0.7rem 1rem;
            font-size: 0.8rem;
            margin-top: 0.6rem;
            letter-spacing: 0.3px;
        }

        .btn-fav {
            width: 36px;
            height: 36px;
            top: 0.6rem;
            right: 0.6rem;
        }

        .btn-fav i {
            font-size: 1rem;
        }

        .order-form {
            padding-top: 0.8rem;
        }

        .alert-success {
            padding: 0.8rem 1rem;
            margin-bottom: 1rem;
            font-size: 0.85rem;
        }

        .alert-success::after {
            font-size: 1.2rem;
            right: 1rem;
        }
    }

    /* Very Small Phones */
    @media (max-width: 360px) {
        .container {
            padding: 0 0.5rem;
        }

        .hero-title {
            font-size: 1.4rem;
        }

        .hero-subtitle {
            font-size: 0.8rem;
        }

        .card-body {
            padding: 0.8rem;
        }

        .card-title {
            font-size: 1rem;
        }

        .card-text {
            font-size: 0.8rem;
        }

        .card-price {
            font-size: 1.1rem;
        }

        .card-img-container {
            height: 160px;
        }

        .form-control {
            padding: 0.4rem 0.6rem;
            font-size: 0.8rem;
        }

        .btn-keranjang {
            padding: 0.6rem 0.8rem;
            font-size: 0.75rem;
        }

        .menu-grid {
            gap: 1rem;
        }
    }

    /* Landscape Mobile */
    @media (max-width: 768px) and (orientation: landscape) {
        .hero-section {
            padding: 1rem 0;
        }

        .hero-title {
            font-size: 1.6rem;
        }

        .hero-subtitle {
            font-size: 0.9rem;
        }

        .card-img-container {
            height: 160px;
        }

        .menu-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.25rem;
        }
    }

    /* Utility classes */
    .mb-2 { margin-bottom: 0.5rem; }
    .mb-4 { margin-bottom: 1.5rem; }
    .mt-4 { margin-top: 1.5rem; }
    .mt-auto { margin-top: auto; }
    .w-100 { width: 100%; }
    .d-flex { display: flex; }
    .flex-column { flex-direction: column; }
    .h-100 { height: 100%; }
    .text-center { text-align: center; }
    .text-danger { color: var(--danger-color) !important; }
    .text-muted { color: var(--text-secondary) !important; }
    .fa-solid { font-weight: 900; }
    .fa-regular { font-weight: 400; }

    /* Coffee-themed animations */
    .menu-card {
        opacity: 0;
        transform: translateY(30px);
        animation: coffeeRise 0.8s ease forwards;
    }

    .menu-card:nth-child(1) { animation-delay: 0.1s; }
    .menu-card:nth-child(2) { animation-delay: 0.2s; }
    .menu-card:nth-child(3) { animation-delay: 0.3s; }
    .menu-card:nth-child(4) { animation-delay: 0.4s; }
    .menu-card:nth-child(5) { animation-delay: 0.5s; }
    .menu-card:nth-child(6) { animation-delay: 0.6s; }

    @keyframes coffeeRise {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Coffee steam animation for hover */
    .card:hover::before {
        content: '';
        position: absolute;
        top: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 20px;
        height: 20px;
        background: radial-gradient(circle, rgba(255,255,255,0.6) 0%, transparent 70%);
        border-radius: 50%;
        animation: steam 2s ease-in-out infinite;
        z-index: 10;
    }

    @keyframes steam {
        0%, 100% { opacity: 0; transform: translateX(-50%) translateY(0px) scale(1); }
        50% { opacity: 1; transform: translateX(-50%) translateY(-15px) scale(1.5); }
    }

    /* Loading animation dengan tema coffee */
    .loading-coffee {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid var(--coffee-light);
        border-radius: 50%;
        border-top-color: var(--primary-brown);
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Touch-friendly improvements for mobile */
    @media (max-width: 768px) {
        .btn-fav {
            min-width: 44px;
            min-height: 44px;
            touch-action: manipulation;
        }

        .form-control {
            min-height: 44px;
            touch-action: manipulation;
        }

        .btn-keranjang {
            min-height: 48px;
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }

        .btn-keranjang:active {
            transform: translateY(-1px);
        }
    }

    /* Prevent zoom on input focus (iOS Safari) */
    @media (max-width: 768px) {
        .form-control {
            font-size: 16px;
        }
    }

    /* Fix for iOS Safari bottom padding */
    @media (max-width: 768px) {
        .container {
            padding-bottom: env(safe-area-inset-bottom, 0);
        }
    }

    /* Smooth scrolling for mobile */
    @media (max-width: 768px) {
        html {
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }
    }
</style>
@endpush

@section('content')

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="hero-section">
    <div class="container">
        <div class="text-center">
            <h1 class="hero-title">Menu Tersedia</h1>
            <p class="hero-subtitle">Pilih menu favorit Anda dan nikmati cita rasa kopi terbaik dari BUNA COFFEE</p>
        </div>
    </div>
</div>

<div class="container mt-4">
    <div class="menu-grid">
        @foreach ($menus as $menu)
        <div class="menu-card">
            <div class="card h-100">
                <div class="card-img-container">
                    @if ($menu->gambar && file_exists(storage_path('app/public/' . $menu->gambar)))
                        <img src="{{ asset('storage/' . $menu->gambar) }}"
                            class="img-fixed"
                            alt="{{ $menu->nama_menu }}"
                            loading="lazy">
                    @else
                        <div class="img-placeholder">
                            <i class="fas fa-coffee"></i>
                            <span>{{ $menu->nama_menu }}</span>
                        </div>
                    @endif

                    {{-- Tombol favorit --}}
                    <button class="btn-fav" data-menu-id="{{ $menu->id }}">
                        @php
                            $isFavorit = $menu->favorit()->where('user_id', auth()->id())->exists();
                        @endphp
                        <i class="{{ $isFavorit ? 'fa-solid text-danger' : 'fa-regular text-muted' }} fa-heart"></i>
                    </button>
                </div>

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $menu->nama_menu }}</h5>
                    <p class="card-text">{{ $menu->deskripsi }}</p>
                    <div class="card-price">Rp{{ number_format($menu->harga) }}</div>

                    <form action="{{ route('pembeli.keranjang.tambah') }}" method="POST" class="order-form">
                        @csrf
                        <input type="hidden" name="id_menu" value="{{ $menu->id }}">

                        <div class="form-row">
                            <div class="quantity-group">
                                <label for="jumlah-{{ $menu->id }}" class="form-label">
                                    <i class="fas fa-sort-numeric-up"></i>
                                    Jumlah
                                </label>
                                <input type="number" name="jumlah" id="jumlah-{{ $menu->id }}" value="1" min="1" class="form-control form-control-sm" required>
                            </div>
                            <div class="notes-group">
                                <label for="catatan-{{ $menu->id }}" class="form-label">
                                    <i class="fas fa-sticky-note"></i>
                                    Catatan
                                </label>
                                <input type="text" name="catatan" id="catatan-{{ $menu->id }}" class="form-control form-control-sm" placeholder="Tambahkan catatan khusus...">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-keranjang btn-sm w-100">Tambah ke Keranjang</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){

    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    /* ======================
       1. Toggle Favorit
    ====================== */
    $(document).on('click', '.btn-fav', function(e) {
        e.preventDefault();
        let btn = $(this);
        let menuId = btn.data('menu-id');

        $.ajax({
            url: "{{ route('pembeli.favorit.toggle') }}", // pastikan route sudah benar
            type: 'POST',
            data: {
                _token: csrfToken,
                menu_id: menuId
            },
            beforeSend: function(){
                btn.prop('disabled', true);
            },
            success: function(response){
                if(response.status === 'added'){
                    btn.find('i').removeClass('fa-regular text-muted')
                                 .addClass('fa-solid text-danger');
                    showToast('Menu ditambahkan ke favorit ❤️');
                } else {
                    btn.find('i').removeClass('fa-solid text-danger')
                                 .addClass('fa-regular text-muted');
                    showToast('Menu dihapus dari favorit 💔');
                }
            },
            error: function(){
                showToast('Terjadi kesalahan. Coba lagi.');
            },
            complete: function(){
                btn.prop('disabled', false);
            }
        });
    });

    /* ======================
       2. Tambah ke Keranjang
    ====================== */
    $(document).on('submit', '.order-form', function(e){
        e.preventDefault();
        let form = $(this);

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            beforeSend: function(){
                $('#loadingOverlay').removeClass('d-none');
            },
            success: function(response){
                // Update badge keranjang
                updateCartBadge();

                showToast('Menu berhasil ditambahkan ke keranjang 🛒');
                form.trigger('reset');
            },
            error: function(xhr){
                if(xhr.status === 422){
                    let errors = xhr.responseJSON.errors;
                    let msg = Object.values(errors).map(err => err.join('<br>')).join('<br>');
                    showToast(msg);
                } else {
                    showToast('Terjadi kesalahan saat menambahkan ke keranjang.');
                }
            },
            complete: function(){
                $('#loadingOverlay').addClass('d-none');
            }
        });
    });

    /* ======================
       3. Fungsi Update Badge Keranjang
    ====================== */
    function updateCartBadge(){
        $.ajax({
            url: "{{ route('pembeli.keranjang.tambah') }}", // route ini harus mengembalikan jumlah item di keranjang (JSON)
            type: 'GET',
            success: function(response){
                let count = response.count || 0;
                let badge = $('#cartBadge');
                if(count > 0){
                    badge.text(count).show();
                } else {
                    badge.hide();
                }
            }
        });
    }

    /* ======================
       4. Fungsi Toast
    ====================== */
    function showToast(message){
        $('#toastMessage').html(message);
        let toastEl = new bootstrap.Toast($('#liveToast'));
        toastEl.show();
    }

    // Load awal jumlah keranjang saat halaman dibuka
    updateCartBadge();

});
</script>
@endpush
