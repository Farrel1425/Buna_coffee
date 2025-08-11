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
        --success-color: #8B4513;
        --success-hover: #8B4513;
        --text-primary: #2d1810;
        --text-secondary: #6b4423;
        --bg-card: #ffffff;
        --shadow-soft: 0 4px 15px rgba(139, 69, 19, 0.08);
        --shadow-hover: 0 8px 25px rgba(139, 69, 19, 0.15);
        --border-radius: 12px;
        --coffee-light: rgba(139, 69, 19, 0.08);
        --cart-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    body {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 100vh;
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .page-header {
        background: var(--coffee-gradient);
        padding: 2.5rem 0;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        border-radius: 0 0 25px 25px;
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
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    .page-title i {
        font-size: 2rem;
        animation: bounce 2s ease-in-out infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    .page-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1rem;
        font-weight: 400;
        text-align: center;
    }

    .checkout-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    .alert {
        border-radius: var(--border-radius);
        padding: 1.25rem 1.5rem;
        margin-bottom: 2rem;
        border: none;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 500;
        box-shadow: var(--shadow-soft);
    }

    .alert-success {
        background: linear-gradient(135deg, var(--success-color) 0%, var(--success-hover) 100%);
        color: white;
    }

    .alert-danger {
        background: linear-gradient(135deg, var(--danger-color) 0%, var(--danger-hover) 100%);
        color: white;
    }

    .alert-info {
        background: var(--coffee-gradient);
        color: white;
    }

    .alert i {
        font-size: 1.2rem;
    }

    .btn-close {
        filter: brightness(0) invert(1);
        opacity: 0.8;
    }

    .btn-close:hover {
        opacity: 1;
    }

    .checkout-form-wrapper {
        background: var(--bg-card);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-soft);
        overflow: hidden;
        margin-bottom: 2rem;
        padding: 2rem;
    }

    /* Fixed Total Belanja Section */
    .total-section {
        background: var(--coffee-gradient);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        color: white;
        text-align: center;
        box-shadow: var(--shadow-soft);
    }

    .total-section h4 {
        font-weight: 600;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .total-amount {
        font-size: 1.8rem;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .form-group {
        margin-bottom: 2rem;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 1.1rem;
        margin-bottom: 0.75rem;
        display: block;
    }

    .form-control, .form-select {
        border: 2px solid rgba(139, 69, 19, 0.2);
        border-radius: 8px;
        padding: 0.875rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: var(--bg-card);
        width: 100%;
        color: var(--text-primary);
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-brown);
        box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        outline: none;
    }

    .form-control::placeholder {
        color: var(--text-secondary);
        opacity: 0.7;
    }

    .form-textarea {
        min-height: 120px;
        resize: vertical;
    }

    .rekening-info {
        background: var(--coffee-light);
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        border: 2px solid rgba(139, 69, 19, 0.1);
    }

    .rekening-info h4 {
        color: var(--text-primary);
        font-weight: 600;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .rekening-number {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary-brown);
        letter-spacing: 1px;
        padding: 0.5rem 0;
    }

    .file-upload-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }

    .file-upload-input {
        position: absolute;
        left: -9999px;
    }

    .file-upload-label {
        background: var(--coffee-light);
        border: 2px dashed var(--primary-brown);
        border-radius: 10px;
        padding: 2rem 1.5rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        display: block;
        width: 100%;
    }

    .file-upload-label:hover {
        background: rgba(139, 69, 19, 0.15);
        border-color: var(--dark-brown);
    }

    .file-upload-icon {
        font-size: 2.5rem;
        color: var(--primary-brown);
        margin-bottom: 0.75rem;
    }

    .file-upload-text {
        color: var(--text-primary);
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .file-upload-hint {
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    .poin-section {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: var(--shadow-soft);
    }

    .poin-section h4 {
        font-weight: 600;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-check {
        margin-bottom: 0;
    }

    .form-check-input {
        width: 1.25rem;
        height: 1.25rem;
        margin-right: 0.75rem;
        margin-top: 0.125rem;
        vertical-align: top;
        background-color: rgba(255, 255, 255, 0.2);
        background-image: none;
        border: 2px solid rgba(255, 255, 255, 0.5);
        appearance: none;
        border-radius: 4px;
        transition: all 0.15s ease-in-out;
    }

    .form-check-input:checked {
        background-color: white;
        border-color: white;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23f59e0b' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M6 10l3 3l6-6'/%3e%3c/svg%3e");
    }

    .form-check-label {
        font-weight: 500;
        font-size: 1rem;
        cursor: pointer;
    }

    .poin-value {
        font-weight: 700;
        font-size: 1.1rem;
    }

    .discount-amount {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.95rem;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        justify-content: space-between;
        margin-top: 2rem;
    }

    .btn-submit {
        background: var(--coffee-gradient);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 1rem 2.5rem;
        font-size: 1.1rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        box-shadow: var(--shadow-soft);
        flex: 1;
        justify-content: center;
    }

    .btn-submit:hover {
        background: linear-gradient(135deg, var(--dark-brown) 0%, var(--primary-brown) 100%);
        transform: translateY(-3px);
        box-shadow: var(--shadow-hover);
        color: white;
        text-decoration: none;
    }

    .btn-back {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 1rem 2rem;
        font-size: 1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        box-shadow: var(--shadow-soft);
    }

    .btn-back:hover {
        background: linear-gradient(135deg, #4b5563 0%, #374151 100%);
        transform: translateY(-3px);
        box-shadow: var(--shadow-hover);
        color: white;
        text-decoration: none;
    }

    .alamat-section {
        background: var(--coffee-light);
        border-radius: 10px;
        padding: 1.5rem;
        margin-top: 1rem;
        border: 2px solid rgba(139, 69, 19, 0.1);
        display: none;
        animation: slideDown 0.3s ease;
    }

    .alamat-section.show {
        display: block;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .required-field::after {
        content: ' *';
        color: var(--danger-color);
        font-weight: 700;
    }

    /* Loading states */
    .btn-loading {
        opacity: 0.7;
        pointer-events: none;
    }

    .loading-spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .checkout-container {
            padding: 0 1rem;
        }

        .page-title {
            font-size: 1.8rem;
            flex-direction: column;
            gap: 0.5rem;
        }

        .page-title i {
            font-size: 1.5rem;
        }

        .page-header {
            padding: 2rem 0;
            margin-bottom: 1.5rem;
        }

        .checkout-form-wrapper {
            padding: 1.5rem;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-submit,
        .btn-back {
            width: 100%;
            justify-content: center;
        }

        .file-upload-label {
            padding: 1.5rem 1rem;
        }

        .file-upload-icon {
            font-size: 2rem;
        }

        .total-amount {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .checkout-container {
            padding: 0 0.75rem;
        }

        .page-title {
            font-size: 1.6rem;
        }

        .page-header {
            padding: 1.5rem 0;
        }

        .checkout-form-wrapper {
            padding: 1rem;
        }

        .form-control, .form-select {
            padding: 0.75rem;
            font-size: 0.9rem;
        }

        .rekening-info,
        .poin-section,
        .alamat-section,
        .total-section {
            padding: 1rem;
        }

        .total-amount {
            font-size: 1.3rem;
        }
    }

    /* Animations */
    .checkout-form-wrapper {
        opacity: 0;
        transform: translateY(20px);
        animation: slideUp 0.6s ease forwards;
    }

    @keyframes slideUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Toastr customization */
    .toast-success {
        background-color: var(--success-color) !important;
    }

    .toast-error {
        background-color: var(--danger-color) !important;
    }

    /* Enhanced Mobile Responsive Design */
@media (max-width: 768px) {
    body {
        font-size: 14px;
    }

    .checkout-container {
        padding: 0 1rem;
        max-width: 100%;
    }

    .page-header {
        padding: 1.5rem 0;
        margin-bottom: 1rem;
    }

    .page-title {
        font-size: 1.6rem;
        text-align: center;
    }

    .page-title i {
        font-size: 1.4rem;
    }

    .page-subtitle {
        font-size: 0.9rem;
    }

    /* Total Section Mobile */
    .total-section {
        padding: 1rem;
        margin-bottom: 1.5rem;
    }

    .total-amount {
        font-size: 1.4rem;
        word-break: break-all;
    }

    /* Form Wrapper Mobile */
    .checkout-form-wrapper {
        padding: 1rem;
        margin-bottom: 1rem;
    }

    /* Form Elements Mobile */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        font-size: 1rem;
        margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
        padding: 0.75rem;
        font-size: 0.9rem;
        border-width: 1px;
    }

    .form-textarea {
        min-height: 100px;
    }

    /* Info Sections Mobile */
    .rekening-info, .poin-section, .alamat-section {
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .rekening-number {
        font-size: 1rem;
        word-break: break-all;
        letter-spacing: 0.5px;
    }

    /* File Upload Mobile */
    .file-upload-label {
        padding: 1.5rem 1rem;
    }

    .file-upload-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .file-upload-text {
        font-size: 0.9rem;
    }

    .file-upload-hint {
        font-size: 0.8rem;
    }

    /* Buttons Mobile */
    .action-buttons {
        flex-direction: column;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    .btn-submit, .btn-back {
        width: 100%;
        padding: 1rem;
        font-size: 0.95rem;
        justify-content: center;
    }

    .btn-submit i, .btn-back i {
        font-size: 1rem;
    }

    /* Poin Section Mobile */
    .form-check-input {
        width: 1.1rem;
        height: 1.1rem;
    }

    .form-check-label {
        font-size: 0.9rem;
        line-height: 1.4;
    }

    .poin-value {
        font-size: 1rem;
    }

    .discount-amount {
        font-size: 0.85rem;
        margin-top: 0.25rem;
        display: block;
    }

    /* Alert Mobile */
    .alert {
        padding: 1rem;
        margin-bottom: 1rem;
        font-size: 0.9rem;
    }

    .alert i {
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    body {
        font-size: 13px;
    }

    .checkout-container {
        padding: 0 0.75rem;
    }

    .page-header {
        padding: 1.25rem 0;
    }

    .page-title {
        font-size: 1.4rem;
        line-height: 1.2;
    }

    .page-title i {
        font-size: 1.2rem;
    }

    .page-subtitle {
        font-size: 0.85rem;
    }

    /* Compact spacing for small screens */
    .total-section, .checkout-form-wrapper {
        padding: 0.75rem;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-label {
        font-size: 0.95rem;
    }

    .form-control, .form-select {
        padding: 0.65rem;
        font-size: 0.85rem;
    }

    .total-amount {
        font-size: 1.2rem;
        line-height: 1.2;
    }

    .rekening-info, .poin-section, .alamat-section {
        padding: 0.75rem;
    }

    .rekening-number {
        font-size: 0.9rem;
        line-height: 1.3;
    }

    .file-upload-label {
        padding: 1.25rem 0.75rem;
    }

    .file-upload-icon {
        font-size: 1.8rem;
    }

    .file-upload-text {
        font-size: 0.85rem;
    }

    .file-upload-hint {
        font-size: 0.75rem;
    }

    .btn-submit, .btn-back {
        padding: 0.875rem;
        font-size: 0.9rem;
    }

    .form-check-label {
        font-size: 0.85rem;
    }

    .poin-value {
        font-size: 0.95rem;
    }

    .discount-amount {
        font-size: 0.8rem;
    }
}

@media (max-width: 360px) {
    .checkout-container {
        padding: 0 0.5rem;
    }

    .page-title {
        font-size: 1.3rem;
    }

    .total-section, .checkout-form-wrapper {
        padding: 0.6rem;
    }

    .form-control, .form-select {
        padding: 0.6rem;
        font-size: 0.8rem;
    }

    .total-amount {
        font-size: 1.1rem;
    }

    .btn-submit, .btn-back {
        padding: 0.8rem;
        font-size: 0.85rem;
    }

    .file-upload-label {
        padding: 1rem 0.5rem;
    }

    .rekening-number {
        font-size: 0.85rem;
    }
}

/* Landscape orientation for mobile */
@media (max-width: 768px) and (orientation: landscape) {
    .page-header {
        padding: 1rem 0;
    }

    .page-title {
        font-size: 1.5rem;
    }

    .total-section {
        margin-bottom: 1rem;
    }

    .checkout-form-wrapper {
        padding: 1rem;
    }

    .action-buttons {
        flex-direction: row;
        gap: 1rem;
    }

    .btn-submit, .btn-back {
        width: auto;
        flex: 1;
    }
}

/* Touch-friendly improvements */
@media (pointer: coarse) {
    .form-control, .form-select, .btn-submit, .btn-back {
        min-height: 44px;
    }

    .form-check-input {
        min-width: 24px;
        min-height: 24px;
    }

    .file-upload-label {
        min-height: 80px;
    }
}

/* High DPI screens */
@media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
    .page-title, .total-amount {
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }
}

/* iOS Safari specific fixes */
@supports (-webkit-appearance: none) {
    @media (max-width: 768px) {
        .form-control, .form-select {
            -webkit-appearance: none;
            border-radius: 8px;
        }

        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b4423' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 16px 12px;
            padding-right: 2.5rem;
        }
    }
}

/* Accessibility improvements for mobile */
@media (max-width: 768px) {
    .form-label {
        font-weight: 600;
        color: var(--text-primary);
    }

    .required-field::after {
        content: ' *';
        color: var(--danger-color);
        font-weight: 700;
        font-size: 1.1em;
    }

    .form-control:focus, .form-select:focus {
        outline: 2px solid var(--primary-brown);
        outline-offset: 2px;
    }

    /* Better contrast for mobile */
    .file-upload-hint, .discount-amount {
        color: rgba(107, 68, 35, 0.8);
    }
}

</style>
@endpush

@section('content')

<div class="page-header">
    <div class="checkout-container">
        <div class="text-center">
            <h1 class="page-title">
                <i class="fas fa-credit-card"></i>
                Checkout
            </h1>
            <p class="page-subtitle">Selesaikan pesanan Anda dengan aman</p>
        </div>
    </div>
</div>

<div class="checkout-container">
    <!-- Fixed Total Belanja Section -->
    <div class="total-section">
        <h4>
            <i class="fas fa-shopping-cart"></i>
            Total Belanja
        </h4>
        <div class="total-amount">Rp{{ number_format($totalBelanja, 0, ',', '.') }}</div>
    </div>

    <div class="checkout-form-wrapper">
        <form action="{{ route('pembeli.checkout.proses') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="metode" class="form-label required-field">Metode Pengambilan</label>
                <select name="metode" id="metode" class="form-select" required onchange="toggleAlamat()">
                    <option value="">-- Pilih Metode Pengambilan --</option>
                    <option value="ambil">🏪 Ambil Sendiri di Toko</option>
                    <option value="antar">🚗 Diantar ke Alamat</option>
                </select>
            </div>

            <div class="alamat-section" id="alamat-form">
                <label for="alamat" class="form-label required-field">Alamat Pengiriman</label>
                <textarea name="alamat" id="alamat" class="form-control form-textarea" rows="4"
                          placeholder="Masukkan alamat lengkap untuk pengiriman...&#10;Contoh: Jl. Merdeka No. 123, RT 01/RW 02, Kelurahan ABC, Kecamatan XYZ"></textarea>
                <small class="text-muted">Pastikan alamat yang Anda masukkan lengkap dan jelas</small>
            </div>

            <div class="form-group">
                <div class="rekening-info">
                    <h4>
                        <i class="fas fa-university"></i>
                        Informasi Rekening
                    </h4>
                    <p class="mb-2">Silakan transfer ke nomor rekening berikut:</p>
                    <div class="rekening-number">{{ $norek }}</div>
                    <small class="text-muted">Pastikan transfer sesuai dengan total pesanan</small>
                </div>
            </div>

            <div class="form-group">
                <label for="bukti_transfer" class="form-label required-field">Bukti Transfer</label>
                <div class="file-upload-wrapper">
                    <input type="file" name="bukti_transfer" id="bukti_transfer" class="file-upload-input"
                           accept="image/*,.pdf" required onchange="updateFileName(this)">
                    <label for="bukti_transfer" class="file-upload-label">
                        <div class="file-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="file-upload-text">Klik untuk upload bukti transfer</div>
                        <div class="file-upload-hint">Format yang didukung: JPG, PNG, PDF (Max: 5MB)</div>
                        <div class="file-name-display" style="display: none; margin-top: 0.5rem; font-weight: 600; color: var(--success-color);"></div>
                    </label>
                </div>
            </div>

            @if ($poin > 0)
                <div class="poin-section">
                    <h4>
                        <i class="fas fa-star"></i>
                        Gunakan Poin Reward
                    </h4>
                    <div class="form-check">
                        <input type="checkbox" name="pakai_poin" id="pakai_poin" class="form-check-input">
                        <label for="pakai_poin" class="form-check-label">
                            Gunakan <span class="poin-value">{{ $poin }} poin</span> Anda
                            <div class="discount-amount">Hemat Rp{{ number_format($poin * 100, 0, ',', '.') }} untuk pesanan ini</div>
                        </label>
                    </div>
                </div>
            @endif

            <div class="action-buttons">
                <a href="{{ route('pembeli.keranjang.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Keranjang
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i>
                    Kirim Pesanan
                </button>
            </div>
        </form>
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

function toggleAlamat() {
    const metode = document.getElementById('metode').value;
    const alamatForm = document.getElementById('alamat-form');
    const alamatInput = document.getElementById('alamat');

    if (metode === 'antar') {
        alamatForm.style.display = 'block';
        alamatForm.classList.add('show');
        alamatInput.required = true;
    } else {
        alamatForm.style.display = 'none';
        alamatForm.classList.remove('show');
        alamatInput.required = false;
        alamatInput.value = '';
    }
}

function updateFileName(input) {
    const fileName = input.files[0]?.name;
    const fileDisplay = input.parentElement.querySelector('.file-name-display');
    const uploadIcon = input.parentElement.querySelector('.file-upload-icon i');
    const uploadText = input.parentElement.querySelector('.file-upload-text');

    if (fileName) {
        fileDisplay.style.display = 'block';
        fileDisplay.innerHTML = `<i class="fas fa-check-circle"></i> ${fileName}`;
        uploadIcon.className = 'fas fa-check-circle';
        uploadText.textContent = 'File berhasil dipilih';

        // Show success toast
        toastr.success('File berhasil dipilih', 'Berhasil!');
    } else {
        fileDisplay.style.display = 'none';
        uploadIcon.className = 'fas fa-cloud-upload-alt';
        uploadText.textContent = 'Klik untuk upload bukti transfer';
    }
}

$(document).ready(function() {
    // Form validation
    $('form').on('submit', function(e) {
        const metode = $('#metode').val();
        const alamat = $('#alamat').val();
        const buktiTransfer = $('#bukti_transfer')[0].files.length;

        // Validate metode
        if (!metode) {
            e.preventDefault();
            toastr.error('Silakan pilih metode pengambilan', 'Error!');
            $('#metode').focus();
            return false;
        }

        // Validate alamat if antar is selected
        if (metode === 'antar' && !alamat.trim()) {
            e.preventDefault();
            toastr.error('Silakan masukkan alamat pengiriman', 'Error!');
            $('#alamat').focus();
            return false;
        }

        // Validate bukti transfer
        if (!buktiTransfer) {
            e.preventDefault();
            toastr.error('Silakan upload bukti transfer', 'Error!');
            $('#bukti_transfer').focus();
            return false;
        }

        // Add loading state
        const $submitBtn = $('.btn-submit');
        $submitBtn.addClass('btn-loading');
        const originalHTML = $submitBtn.html();
        $submitBtn.html('<span class="loading-spinner"></span> Memproses pesanan...');
        $submitBtn.prop('disabled', true);

        // Show processing toast
        toastr.info('Sedang memproses pesanan Anda...', 'Mohon Tunggu');

        return true;
    });

    // File size validation
    $('#bukti_transfer').on('change', function() {
        const file = this.files[0];
        if (file) {
            const fileSize = file.size / 1024 / 1024; // Convert to MB
            if (fileSize > 5) {
                toastr.error('Ukuran file terlalu besar. Maksimal 5MB', 'Error!');
                this.value = '';
                updateFileName(this);
                return false;
            }

            // Validate file type
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
            if (!allowedTypes.includes(file.type)) {
                toastr.error('Format file tidak didukung. Gunakan JPG, PNG, atau PDF', 'Error!');
                this.value = '';
                updateFileName(this);
                return false;
            }
        }
    });

    // Add smooth focus transitions
    $('.form-control, .form-select').on('focus', function() {
        $(this).parent().addClass('focused');
    }).on('blur', function() {
        $(this).parent().removeClass('focused');
    });

    // Poin checkbox interaction
    $('#pakai_poin').on('change', function() {
        if ($(this).is(':checked')) {
            toastr.success('Poin akan digunakan untuk diskon', 'Poin Diaktifkan!');
        } else {
            toastr.info('Poin tidak akan digunakan', 'Poin Dinonaktifkan');
        }
    });
});
</script>
@endpush
