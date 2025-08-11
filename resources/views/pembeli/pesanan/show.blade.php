@extends('layouts.pembeli')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
<style>
    :root {
        --primary-brown: #8B4513;
        --secondary-brown: #A0522D;
        --light-brown: #DEB887;
        --cream: #F5F5DC;
        --dark-brown: #654321;
        --coffee-gradient: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
        --danger-color: #ef4444;
        --danger-hover: #dc2626;
        --success-color: #10b981;
        --success-hover: #059669;
        --warning-color: #f59e0b;
        --warning-hover: #d97706;
        --info-color: #3b82f6;
        --info-hover: #2563eb;
        --text-primary: #2d1810;
        --text-secondary: #6b4423;
        --bg-card: #ffffff;
        --shadow-soft: 0 4px 15px rgba(139, 69, 19, 0.08);
        --shadow-hover: 0 8px 25px rgba(139, 69, 19, 0.15);
        --border-radius: 12px;
        --coffee-light: rgba(139, 69, 19, 0.08);
    }

    body {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 100vh;
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .page-header {
        background: var(--coffee-gradient);
        padding: 2rem 0;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        border-radius: 0 0 20px 20px;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50px;
        left: -50px;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }

    .page-title {
        color: white;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .page-title i {
        font-size: 1.8rem;
    }

    .page-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1rem;
        text-align: center;
    }

    .detail-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    .back-btn {
        background: white;
        color: var(--primary-brown);
        border: 2px solid var(--primary-brown);
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        margin-bottom: 2rem;
        font-size: 0.9rem;
        box-shadow: var(--shadow-soft);
    }

    .back-btn:hover {
        background: var(--coffee-gradient);
        color: white;
        transform: translateY(-2px);
        text-decoration: none;
        box-shadow: var(--shadow-hover);
    }

    .info-card {
        background: var(--bg-card);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-soft);
        margin-bottom: 1.5rem;
        overflow: hidden;
        border: 1px solid rgba(139, 69, 19, 0.1);
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-hover);
    }

    .card-header {
        background: var(--coffee-light);
        padding: 1rem 1.5rem;
        border-bottom: 1px solid rgba(139, 69, 19, 0.1);
    }

    .card-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--primary-brown);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .card-body {
        padding: 1.5rem;
    }

    .info-row {
        display: flex;
        margin-bottom: 1rem;
        align-items: flex-start;
    }

    .info-row:last-child {
        margin-bottom: 0;
    }

    .info-label {
        font-weight: 600;
        color: var(--text-primary);
        width: 140px;
        flex-shrink: 0;
        font-size: 0.95rem;
    }

    .info-value {
        flex: 1;
        color: var(--text-secondary);
        font-size: 0.95rem;
    }

    .total-amount {
        font-weight: 700;
        color: var(--primary-brown);
        font-size: 1.1rem;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.8rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-menunggu {
        background: linear-gradient(135deg, var(--warning-color) 0%, var(--warning-hover) 100%);
        color: white;
    }

    .status-dikonfirmasi {
        background: linear-gradient(135deg, var(--info-color) 0%, var(--info-hover) 100%);
        color: white;
    }

    .status-selesai {
        background: linear-gradient(135deg, var(--success-color) 0%, var(--success-hover) 100%);
        color: white;
    }

    .method-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        background: var(--coffee-light);
        color: var(--primary-brown);
        padding: 0.3rem 0.8rem;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .bukti-transfer {
        margin-top: 0.5rem;
    }

    .transfer-thumbnail {
        max-width: 220px;
        max-height: 140px;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: var(--shadow-soft);
        border: 2px solid rgba(139, 69, 19, 0.1);
    }

    .transfer-thumbnail:hover {
        transform: scale(1.05);
        box-shadow: var(--shadow-hover);
        border-color: var(--primary-brown);
    }

    .click-hint {
        font-size: 0.8rem;
        color: var(--text-secondary);
        margin-top: 0.3rem;
        font-style: italic;
    }

    .order-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    .order-table th {
        background: var(--coffee-light);
        color: var(--primary-brown);
        font-weight: 600;
        padding: 0.75rem;
        text-align: left;
        border: none;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .order-table th:first-child { border-radius: 8px 0 0 0; }
    .order-table th:last-child {
        border-radius: 0 8px 0 0;
        text-align: right;
    }

    .order-table td {
        padding: 0.75rem;
        border-bottom: 1px solid rgba(139, 69, 19, 0.1);
        font-size: 0.9rem;
    }

    .order-table td:last-child {
        text-align: right;
        font-weight: 600;
        color: var(--primary-brown);
    }

    .order-table tr:hover {
        background: rgba(139, 69, 19, 0.02);
    }

    .summary-section {
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 2px solid var(--coffee-light);
    }

    .summary-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--primary-brown);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .summary-table {
        width: 100%;
        border: 2px solid var(--coffee-light);
        border-radius: 10px;
        overflow: hidden;
        background: white;
    }

    .summary-table td {
        padding: 0.75rem 1rem;
        border-bottom: 1px solid rgba(139, 69, 19, 0.1);
        font-size: 0.95rem;
    }

    .summary-table tr:last-child td {
        border-bottom: none;
    }

    .summary-label {
        font-weight: 600;
        color: var(--text-primary);
        width: 150px;
    }

    .summary-value {
        color: var(--text-secondary);
    }

    .summary-total {
        background: var(--coffee-light) !important;
        font-weight: 700 !important;
        color: var(--primary-brown) !important;
        font-size: 1.1rem !important;
    }

    .summary-total td {
        font-weight: 700 !important;
        color: var(--primary-brown) !important;
        font-size: 1.1rem !important;
    }

    .discount-value {
        color: var(--success-color);
        font-weight: 600;
    }

    .quantity-display {
        background: var(--coffee-gradient);
        color: white;
        padding: 0.2rem 0.6rem;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.2rem;
    }

    /* Modal Styles */
    .image-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        animation: fadeIn 0.3s ease;
    }

    .modal-content {
        position: relative;
        margin: auto;
        padding: 0;
        width: 90%;
        max-width: 700px;
        top: 50%;
        transform: translateY(-50%);
    }

    .modal-image {
        width: 100%;
        height: auto;
        border-radius: 8px;
    }

    .close-modal {
        position: absolute;
        top: 15px;
        right: 25px;
        color: white;
        font-size: 30px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .close-modal:hover {
        color: var(--warning-color);
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .detail-container {
            padding: 0 1rem;
        }

        .page-title {
            font-size: 1.7rem;
            flex-direction: column;
            gap: 0.3rem;
        }

        .card-body {
            padding: 1rem;
        }

        .info-row {
            flex-direction: column;
            gap: 0.3rem;
        }

        .info-label {
            width: auto;
            font-size: 0.9rem;
        }

        .order-table th,
        .order-table td {
            padding: 0.5rem;
            font-size: 0.85rem;
        }

        .summary-table td {
            padding: 0.6rem;
            font-size: 0.9rem;
        }

        .summary-label {
            width: 120px;
        }

        .transfer-thumbnail {
            max-width: 180px;
            max-height: 120px;
        }
    }

    @media (max-width: 480px) {
        .page-header {
            padding: 1.5rem 0;
        }

        .page-title {
            font-size: 1.5rem;
        }

        .card-header {
            padding: 0.75rem 1rem;
        }

        .card-title {
            font-size: 1.1rem;
        }

        .back-btn {
            padding: 0.6rem 1.2rem;
            font-size: 0.85rem;
        }

        .order-table th,
        .order-table td {
            padding: 0.4rem;
            font-size: 0.8rem;
        }

        .summary-table td {
            padding: 0.5rem;
        }
    }

    /* Animations */
    .info-card {
        opacity: 0;
        transform: translateY(20px);
        animation: slideUp 0.5s ease forwards;
    }

    .info-card:nth-child(2) { animation-delay: 0.1s; }
    .info-card:nth-child(3) { animation-delay: 0.2s; }

    @keyframes slideUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ================================
   🖥️ DESKTOP-SPECIFIC STYLES
   Optimized for screens ≥ 1024px
   ================================ */

@media (min-width: 1024px) {
    /* ================================
       📐 LAYOUT & SPACING
       ================================ */
    .detail-container {
        max-width: 1200px;
        padding: 0 3rem;
    }

    .page-header {
        padding: 3rem 0;
        margin-bottom: 3rem;
    }

    .page-title {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .page-subtitle {
        font-size: 1.2rem;
    }

    /* ================================
       🎨 ENHANCED VISUAL EFFECTS
       ================================ */
    .page-header::before {
        width: 300px;
        height: 300px;
        top: -100px;
        left: -100px;
    }

    .page-header::after {
        content: '';
        position: absolute;
        top: 20px;
        right: -50px;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite reverse;
    }

    /* ================================
       📋 CARD LAYOUTS
       ================================ */
    .cards-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .info-card {
        margin-bottom: 0;
    }

    .info-card.full-width {
        grid-column: 1 / -1;
    }

    .card-header {
        padding: 1.5rem 2rem;
    }

    .card-title {
        font-size: 1.4rem;
    }

    .card-body {
        padding: 2rem;
    }

    /* ================================
       📊 INFORMATION ROWS
       ================================ */
    .info-row {
        margin-bottom: 1.5rem;
        padding: 0.75rem 0;
        border-bottom: 1px solid rgba(139, 69, 19, 0.05);
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        width: 180px;
        font-size: 1rem;
        font-weight: 700;
    }

    .info-value {
        font-size: 1rem;
        line-height: 1.6;
    }

    /* ================================
       🏷️ ENHANCED BADGES
       ================================ */
    .status-badge {
        padding: 0.6rem 1.2rem;
        font-size: 0.9rem;
        border-radius: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .method-badge {
        padding: 0.5rem 1rem;
        font-size: 0.95rem;
        border-radius: 15px;
        box-shadow: var(--shadow-soft);
    }

    /* ================================
       🖼️ ENHANCED IMAGE DISPLAY
       ================================ */
    .bukti-transfer {
        margin-top: 1rem;
    }

    .transfer-thumbnail {
        max-width: 300px;
        max-height: 200px;
        border-radius: 12px;
        border: 3px solid rgba(139, 69, 19, 0.1);
        box-shadow: 0 8px 25px rgba(139, 69, 19, 0.1);
    }

    .transfer-thumbnail:hover {
        transform: scale(1.08);
        border-color: var(--primary-brown);
        box-shadow: 0 15px 35px rgba(139, 69, 19, 0.2);
    }

    .click-hint {
        font-size: 0.9rem;
        margin-top: 0.75rem;
    }

    /* ================================
       📝 TABLE ENHANCEMENTS
       ================================ */
    .order-table {
        font-size: 1rem;
        margin-top: 1.5rem;
    }

    .order-table th {
        padding: 1.2rem 1.5rem;
        font-size: 1rem;
        font-weight: 700;
    }

    .order-table td {
        padding: 1.2rem 1.5rem;
        font-size: 0.95rem;
    }

    .order-table tr:hover {
        background: rgba(139, 69, 19, 0.03);
        transform: translateX(5px);
        transition: all 0.3s ease;
    }

    /* ================================
       💰 SUMMARY SECTION
       ================================ */
    .summary-section {
        margin-top: 3rem;
        padding-top: 2rem;
    }

    .summary-title {
        font-size: 1.3rem;
        margin-bottom: 1.5rem;
    }

    .summary-table {
        border-radius: 15px;
        border: 3px solid var(--coffee-light);
        box-shadow: var(--shadow-soft);
    }

    .summary-table td {
        padding: 1.2rem 1.5rem;
        font-size: 1rem;
    }

    .summary-label {
        width: 200px;
        font-weight: 700;
    }

    .summary-total td {
        padding: 1.5rem;
        font-size: 1.3rem;
    }

    /* ================================
       🎯 INTERACTIVE ELEMENTS
       ================================ */
    .back-btn {
        padding: 1rem 2rem;
        font-size: 1rem;
        border-radius: 15px;
        margin-bottom: 3rem;
        box-shadow: 0 6px 20px rgba(139, 69, 19, 0.15);
    }

    .back-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(139, 69, 19, 0.25);
    }

    .quantity-display {
        padding: 0.4rem 0.8rem;
        font-size: 0.9rem;
        border-radius: 15px;
    }

    /* ================================
       🖼️ MODAL ENHANCEMENTS
       ================================ */
    .modal-content {
        max-width: 900px;
        width: 85%;
    }

    .modal-image {
        border-radius: 12px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
    }

    .close-modal {
        font-size: 40px;
        top: 20px;
        right: 35px;
        background: rgba(0, 0, 0, 0.7);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .close-modal:hover {
        background: var(--danger-color);
        transform: scale(1.1);
    }

    /* ================================
       ⚡ ADVANCED ANIMATIONS
       ================================ */
    .info-card {
        animation: slideUpDesktop 0.6s ease forwards;
    }

    .info-card:nth-child(1) { animation-delay: 0s; }
    .info-card:nth-child(2) { animation-delay: 0.1s; }
    .info-card:nth-child(3) { animation-delay: 0.2s; }

    @keyframes slideUpDesktop {
        from {
            opacity: 0;
            transform: translateY(30px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* Parallax effect for page header */
    .page-header {
        background-attachment: fixed;
        background-size: cover;
    }

    /* ================================
       🎨 ENHANCED HOVER STATES
       ================================ */
    .info-card:hover {
        transform: translateY(-5px) scale(1.01);
        box-shadow: 0 20px 40px rgba(139, 69, 19, 0.15);
    }

    .status-badge:hover {
        transform: scale(1.05);
        cursor: default;
    }

    .method-badge:hover {
        transform: scale(1.05);
        background: var(--primary-brown);
        color: white;
        cursor: default;
    }

    /* ================================
       📱 TOOLTIP ENHANCEMENTS
       ================================ */
    .info-label::after {
        content: '';
        position: relative;
    }

    [data-tooltip]:hover::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: var(--dark-brown);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.8rem;
        white-space: nowrap;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }

    /* ================================
       🎯 FOCUS STATES FOR ACCESSIBILITY
       ================================ */
    .back-btn:focus,
    .transfer-thumbnail:focus,
    .close-modal:focus {
        outline: 3px solid var(--info-color);
        outline-offset: 3px;
    }

    /* ================================
       💎 GLASSMORPHISM EFFECTS
       ================================ */
    .info-card {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .page-header {
        backdrop-filter: blur(5px);
    }

    /* ================================
       🌟 PREMIUM VISUAL ENHANCEMENTS
       ================================ */
    .total-amount {
        background: linear-gradient(135deg, var(--primary-brown), var(--secondary-brown));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 1.3rem;
    }

    .discount-value {
        background: linear-gradient(135deg, var(--success-color), var(--success-hover));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* ================================
       🎨 SUBTLE GRADIENTS & SHADOWS
       ================================ */
    .card-header {
        background: linear-gradient(135deg, var(--coffee-light), rgba(139, 69, 19, 0.12));
    }

    .order-table th {
        background: linear-gradient(135deg, var(--coffee-light), rgba(139, 69, 19, 0.15));
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2);
    }

    .summary-total {
        background: linear-gradient(135deg, var(--coffee-light), rgba(139, 69, 19, 0.2)) !important;
        box-shadow: inset 0 2px 4px rgba(139, 69, 19, 0.1);
    }
}

/* ================================
   🖥️ ULTRA WIDE SCREENS (≥ 1440px)
   ================================ */
@media (min-width: 1440px) {
    .detail-container {
        max-width: 1400px;
        padding: 0 4rem;
    }

    .page-header {
        padding: 4rem 0;
    }

    .page-title {
        font-size: 3rem;
    }

    .page-subtitle {
        font-size: 1.3rem;
    }

    .card-body {
        padding: 3rem;
    }

    .cards-grid {
        gap: 3rem;
    }

    .transfer-thumbnail {
        max-width: 400px;
        max-height: 250px;
    }
}

/* ================================
   🎯 DESKTOP-ONLY UTILITIES
   ================================ */
@media (min-width: 1024px) {
    .desktop-only {
        display: block !important;
    }

    .mobile-only {
        display: none !important;
    }

    /* Smooth scroll behavior */
    html {
        scroll-behavior: smooth;
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: var(--cream);
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: var(--coffee-gradient);
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--dark-brown);
    }
}
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="detail-container">
        <h1 class="page-title">
            <i class="fas fa-file-invoice-dollar"></i>
            Detail Pesanan #{{ $pesanan->id }}
        </h1>
        <p class="page-subtitle">Informasi lengkap pesanan Anda</p>
    </div>
</div>

<div class="detail-container">
    <a href="{{ route('pembeli.pesanan.riwayat') }}" class="back-btn">
        <i class="fas fa-arrow-left"></i>
        Kembali
    </a>

    <!-- Informasi Pesanan -->
    <div class="info-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-info-circle"></i>
                Informasi Pesanan
            </h3>
        </div>
        <div class="card-body">
            <div class="info-row">
                <div class="info-label">Metode:</div>
                <div class="info-value">
                    <span class="method-badge">
                        @if($pesanan->metode === 'diantar')
                            <i class="fas fa-truck"></i> Diantar
                        @else
                            <i class="fas fa-store"></i> Ambil di Tempat
                        @endif
                    </span>
                </div>
            </div>

            @if($pesanan->metode === 'diantar')
            <div class="info-row">
                <div class="info-label">Alamat:</div>
                <div class="info-value">{{ $pesanan->alamat_pengiriman }}</div>
            </div>
            @endif

            <div class="info-row">
                <div class="info-label">Status:</div>
                <div class="info-value">
                    @if($pesanan->status === 'menunggu')
                        <span class="status-badge status-menunggu">
                            <i class="fas fa-clock"></i>
                            Menunggu Konfirmasi
                        </span>
                    @elseif($pesanan->status === 'dikonfirmasi')
                        <span class="status-badge status-dikonfirmasi">
                            <i class="fas fa-check-circle"></i>
                            Dikonfirmasi
                        </span>
                    @elseif($pesanan->status === 'selesai')
                        <span class="status-badge status-selesai">
                            <i class="fas fa-check-double"></i>
                            Selesai
                        </span>
                    @endif
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Tanggal:</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->format('d F Y, H:i') }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Total:</div>
                <div class="info-value total-amount">Rp{{ number_format($totalBayar, 0, ',', '.') }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Bukti Transfer:</div>
                <div class="info-value">
                    <div class="bukti-transfer">
                        <img src="{{ asset('storage/' . $pesanan->bukti_transfer) }}"
                             alt="Bukti Transfer"
                             class="transfer-thumbnail"
                             id="transferImage">
                        <div class="click-hint">
                            <i class="fas fa-hand-pointer"></i> Klik untuk memperbesar
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Pesanan -->
    <div class="info-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list-alt"></i>
                Detail Pesanan
            </h3>
        </div>
        <div class="card-body">
            <table class="order-table">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesanan->detailPesanan as $detail)
                        <tr>
                            <td>{{ $detail->menu->nama_menu }}</td>
                            <td>Rp{{ number_format($detail->harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="quantity-display">
                                    <i class="fas fa-times"></i>
                                    {{ $detail->jumlah }}
                                </span>
                            </td>
                            <td>Rp{{ number_format($detail->harga * $detail->jumlah, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="summary-section">
                <h5 class="summary-title">
                    <i class="fas fa-calculator"></i>
                    Ringkasan Pembayaran
                </h5>
                <table class="summary-table">
                    <tr>
                        <td class="summary-label">Subtotal</td>
                        <td class="summary-value">Rp{{ number_format($subtotal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="summary-label">Diskon</td>
                        <td class="summary-value discount-value">- Rp{{ number_format($diskon, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="summary-total">
                        <td class="summary-label">Total Pembayaran</td>
                        <td class="summary-value">Rp{{ number_format($totalBayar, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="image-modal">
    <span class="close-modal">&times;</span>
    <div class="modal-content">
        <img id="modalImage" class="modal-image" src="" alt="Bukti Transfer">
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
// Configure toastr
toastr.options = {
    "closeButton": true,
    "progressBar": true,
    "timeOut": "3000",
    "extendedTimeOut": "1000",
    "showEasing": "swing",
    "hideEasing": "linear",
    "showMethod": "fadeIn",
    "hideMethod": "fadeOut"
};

$(document).ready(function() {
    // ================================
    // ✅ Image Modal Functionality
    // ================================
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const thumbnail = document.getElementById('transferImage');
    const closeModal = document.querySelector('.close-modal');

    // Open modal when thumbnail is clicked
    thumbnail.addEventListener('click', function() {
        modal.style.display = 'block';
        modalImage.src = this.src;
        document.body.style.overflow = 'hidden';

        toastr.info('Bukti transfer diperbesar', 'Gambar Dibuka');
    });

    // Close modal when close button is clicked
    closeModal.addEventListener('click', function() {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    });

    // Close modal when clicking outside the image
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });

    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.style.display === 'block') {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });

    // ================================
    // ✅ Back button loading state
    // ================================
    $('.back-btn').on('click', function() {
        const $button = $(this);
        const originalHTML = $button.html();
        $button.html('<i class="fas fa-spinner fa-spin"></i> Kembali...');

        setTimeout(() => {
            $button.html(originalHTML);
        }, 2000);
    });

    // ================================
    // ✅ Welcome toast
    // ================================
    setTimeout(function() {
        const status = '{{ ucfirst($pesanan->status) }}';
        const itemCount = '{{ $pesanan->detailPesanan->count() }}';
        @if($diskon > 0)
            toastr.success(`${itemCount} item | Hemat Rp{{ number_format($diskon, 0, ",", ".") }}`, 'Detail Dimuat');
        @else
            toastr.success(`${itemCount} item pesanan dimuat`, 'Detail Dimuat');
        @endif
    }, 500);

    // ================================
    // ✅ Table row hover effects
    // ================================
    $('.order-table tbody tr').on('mouseenter', function() {
        $(this).css('background', 'var(--coffee-light)');
    }).on('mouseleave', function() {
        $(this).css('background', '');
    });

    // ================================
    // ✅ Summary table hover
    // ================================
    $('.summary-table tr:not(.summary-total)').on('mouseenter', function() {
        $(this).css('background', 'rgba(139, 69, 19, 0.02)');
    }).on('mouseleave', function() {
        $(this).css('background', '');
    });

    // ================================
    // ✅ Animate numbers on load
    // ================================
    $('.total-amount, .summary-value').each(function() {
        $(this).css({
            'opacity': '0',
            'transform': 'translateX(10px)'
        }).animate({
            'opacity': '1'
        }, 600).css('transform', 'translateX(0)');
    });
});
</script>
@endpush
