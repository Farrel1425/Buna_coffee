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
        --shadow-soft: 0 2px 8px rgba(139, 69, 19, 0.1);
        --shadow-hover: 0 4px 12px rgba(139, 69, 19, 0.15);
        --border-radius: 8px;
        --coffee-light: rgba(139, 69, 19, 0.05);
        --cart-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    body {
        background: #f8f9fa;
        min-height: 100vh;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        padding: 0;
        margin: 0;
    }

    /* Mobile-first header */
    .page-header {
        background: var(--coffee-gradient);
        padding: 1rem 0;
        margin-bottom: 1rem;
        box-shadow: 0 2px 10px rgba(139, 69, 19, 0.3);
    }

    .page-title {
        color: white;
        font-size: 1.5rem;
        font-weight: 600;
        margin: 0;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .page-title i {
        font-size: 1.3rem;
    }

    .page-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.85rem;
        text-align: center;
        margin-top: 0.25rem;
    }

    .keranjang-container {
        padding: 0 0.75rem;
        max-width: 100%;
    }

    /* Alert styles */
    .alert {
        border-radius: var(--border-radius);
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
        border: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .alert-success {
        background: var(--success-color);
        color: white;
    }

    .alert-danger {
        background: var(--danger-color);
        color: white;
    }

    .alert i {
        font-size: 1rem;
    }

    /* Mobile card-based layout instead of table */
    .keranjang-items {
        margin-bottom: 1rem;
    }

    .keranjang-item {
        background: white;
        border-radius: var(--border-radius);
        margin-bottom: 0.75rem;
        padding: 1rem;
        box-shadow: var(--shadow-soft);
        border-left: 4px solid var(--primary-brown);
    }

    .item-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.75rem;
    }

    .menu-name {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 1rem;
        margin: 0;
        flex: 1;
        margin-right: 0.5rem;
    }

    .btn-hapus {
        background: var(--danger-color);
        color: white;
        border: none;
        border-radius: 6px;
        padding: 0.4rem 0.6rem;
        font-size: 0.75rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.3rem;
        transition: background-color 0.2s ease;
        cursor: pointer;
        min-width: auto;
    }

    .btn-hapus:hover {
        background: var(--danger-hover);
        color: white;
    }

    .btn-hapus i {
        font-size: 0.7rem;
    }

    .item-details {
        display: grid;
        gap: 0.75rem;
    }

    .catatan-section {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .catatan-label {
        font-size: 0.8rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .catatan-input {
        border: 1px solid rgba(139, 69, 19, 0.3);
        border-radius: 6px;
        padding: 0.5rem;
        font-size: 0.85rem;
        transition: border-color 0.2s ease;
        background: #fafafa;
        width: 100%;
    }

    .catatan-input:focus {
        border-color: var(--primary-brown);
        outline: none;
        background: white;
    }

    .price-quantity-section {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 0.75rem;
        align-items: center;
        background: var(--coffee-light);
        padding: 0.75rem;
        border-radius: 6px;
        margin-top: 0.5rem;
    }

    .price-info {
        text-align: left;
    }

    .harga-satuan {
        font-weight: 500;
        color: var(--text-secondary);
        font-size: 0.8rem;
        margin: 0;
    }

    .jumlah-section {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.3rem;
    }

    .jumlah-label {
        font-size: 0.75rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .jumlah-input {
        width: 50px;
        border: 1px solid rgba(139, 69, 19, 0.3);
        border-radius: 6px;
        padding: 0.4rem;
        text-align: center;
        font-weight: 600;
        font-size: 0.85rem;
        background: white;
    }

    .jumlah-input:focus {
        border-color: var(--primary-brown);
        outline: none;
    }

    .subtotal-info {
        text-align: right;
    }

    .subtotal-label {
        font-size: 0.75rem;
        color: var(--text-secondary);
        margin: 0;
    }

    .subtotal {
        font-weight: 700;
        color: var(--primary-brown);
        font-size: 0.95rem;
        margin: 0;
    }

    /* Total section */
    .total-section {
        background: white;
        border-radius: var(--border-radius);
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: var(--shadow-soft);
        border: 2px solid var(--primary-brown);
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .total-label {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .total-harga {
        color: var(--primary-brown);
        font-size: 1.3rem;
        font-weight: 700;
    }

    /* Checkout button */
    .checkout-section {
        padding: 0 0 1rem 0;
    }

    .btn-checkout {
        background: var(--coffee-gradient);
        color: white;
        border: none;
        border-radius: var(--border-radius);
        padding: 0.875rem 1.5rem;
        font-size: 1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.2s ease;
        cursor: pointer;
        text-decoration: none;
        width: 100%;
        box-shadow: var(--shadow-soft);
    }

    .btn-checkout:hover {
        background: linear-gradient(135deg, var(--dark-brown) 0%, var(--primary-brown) 100%);
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
    }

    .btn-checkout i {
        font-size: 1rem;
    }

    /* Empty cart */
    .empty-cart {
        text-align: center;
        padding: 2.5rem 1.5rem;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-soft);
        margin: 1rem 0;
    }

    .empty-cart i {
        font-size: 3rem;
        color: #f59e0b;
        margin-bottom: 1rem;
        opacity: 0.7;
    }

    .empty-cart h3 {
        color: var(--text-primary);
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
    }

    .empty-cart p {
        color: var(--text-secondary);
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
        line-height: 1.4;
    }

    .btn-browse-menu {
        background: var(--coffee-gradient);
        color: white;
        border: none;
        border-radius: var(--border-radius);
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s ease;
        font-size: 0.9rem;
    }

    .btn-browse-menu:hover {
        background: linear-gradient(135deg, var(--dark-brown) 0%, var(--primary-brown) 100%);
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
    }

    /* Loading states */
    .btn-loading {
        opacity: 0.7;
        pointer-events: none;
    }

    .loading-spinner {
        display: inline-block;
        width: 14px;
        height: 14px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Desktop styles */
    @media (min-width: 768px) {
        .keranjang-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .page-header {
            padding: 2rem 0;
        }

        .page-title {
            font-size: 2rem;
        }

        .page-title i {
            font-size: 1.8rem;
        }

        .keranjang-item {
            padding: 1.5rem;
        }

        .item-details {
            grid-template-columns: 1fr;
        }

        .price-quantity-section {
            grid-template-columns: 1fr auto 1fr;
            gap: 1.5rem;
        }

        .btn-checkout {
            max-width: 300px;
            margin: 0 auto;
        }
    }

    /* Toastr customization */
    .toast-success {
        background-color: var(--success-color) !important;
    }

    .toast-error {
        background-color: var(--danger-color) !important;
    }

    /* Animation for items */
    .keranjang-item {
        opacity: 0;
        transform: translateY(10px);
        animation: slideUp 0.3s ease forwards;
    }

    .keranjang-item:nth-child(1) { animation-delay: 0.05s; }
    .keranjang-item:nth-child(2) { animation-delay: 0.1s; }
    .keranjang-item:nth-child(3) { animation-delay: 0.15s; }
    .keranjang-item:nth-child(4) { animation-delay: 0.2s; }

    @keyframes slideUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Enhanced Desktop Styles for Keranjang */

/* Desktop Layout - 768px and above */
@media (min-width: 768px) {
    .keranjang-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .page-header {
        padding: 3rem 0;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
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
        font-size: 2.5rem;
        font-weight: 700;
        gap: 1rem;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .page-title i {
        font-size: 2.2rem;
        animation: bounce 2s ease-in-out infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    .page-subtitle {
        font-size: 1.1rem;
        margin-top: 0.5rem;
    }

    /* Desktop Card Layout - Single Column */
    .keranjang-items {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .keranjang-item {
        padding: 2rem;
        margin-bottom: 0;
        box-shadow: 0 4px 15px rgba(139, 69, 19, 0.08);
        border-left: 6px solid var(--primary-brown);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .keranjang-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(139, 69, 19, 0.15);
    }

    .keranjang-item::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(139, 69, 19, 0.02) 0%, rgba(160, 82, 45, 0.02) 100%);
        pointer-events: none;
    }

    .item-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        position: relative;
        z-index: 1;
    }

    .menu-name {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        flex: 1;
        margin-right: 1rem;
    }

    .btn-hapus {
        padding: 0.6rem 1rem;
        font-size: 0.9rem;
        border-radius: 8px;
        min-width: 100px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-hapus::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .btn-hapus:hover::before {
        left: 100%;
    }

    .btn-hapus:hover {
        background: var(--danger-hover);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    /* Desktop Grid Layout for Item Details */
    .item-details {
        display: grid;
        grid-template-columns: 2fr 3fr;
        gap: 2rem;
        align-items: start;
        position: relative;
        z-index: 1;
    }

    .catatan-section {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .catatan-label {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .catatan-input {
        padding: 0.875rem;
        font-size: 1rem;
        border: 2px solid rgba(139, 69, 19, 0.2);
        border-radius: 8px;
        transition: all 0.3s ease;
        background: white;
        min-height: 50px;
    }

    .catatan-input:focus {
        border-color: var(--primary-brown);
        box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        transform: translateY(-1px);
    }

    .price-quantity-section {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 2rem;
        align-items: center;
        background: linear-gradient(135deg, var(--coffee-light), rgba(139, 69, 19, 0.08));
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: inset 0 2px 4px rgba(139, 69, 19, 0.05);
    }

    .price-info {
        text-align: left;
    }

    .harga-satuan {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
    }

    .jumlah-section {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
    }

    .jumlah-label {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .jumlah-input {
        width: 70px;
        height: 45px;
        padding: 0.5rem;
        border: 2px solid rgba(139, 69, 19, 0.2);
        border-radius: 8px;
        text-align: center;
        font-size: 1.1rem;
        font-weight: 700;
        background: white;
        transition: all 0.3s ease;
    }

    .jumlah-input:focus {
        border-color: var(--primary-brown);
        box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        transform: scale(1.05);
    }

    .subtotal-info {
        text-align: right;
    }

    .subtotal-label {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 0.25rem 0;
    }

    .subtotal {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--primary-brown);
        margin: 0;
        text-shadow: 0 1px 2px rgba(139, 69, 19, 0.1);
    }

    /* Desktop Total Section */
    .total-section {
        padding: 2rem;
        margin-bottom: 2rem;
        border: 3px solid var(--primary-brown);
        background: linear-gradient(135deg, white 0%, var(--coffee-light) 100%);
        position: relative;
        overflow: hidden;
    }

    .total-section::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(139, 69, 19, 0.05) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .total-row {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .total-label {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .total-label::before {
        content: '💰';
        font-size: 1.3rem;
    }

    .total-harga {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary-brown);
        text-shadow: 0 2px 4px rgba(139, 69, 19, 0.2);
        letter-spacing: 1px;
    }

    /* Desktop Checkout Section */
    .checkout-section {
        display: flex;
        justify-content: center;
        padding: 1rem 0 2rem 0;
    }

    .btn-checkout {
        max-width: 400px;
        padding: 1.25rem 3rem;
        font-size: 1.2rem;
        font-weight: 700;
        border-radius: 12px;
        position: relative;
        overflow: hidden;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
    }

    .btn-checkout::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.6s;
    }

    .btn-checkout:hover::before {
        left: 100%;
    }

    .btn-checkout:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(139, 69, 19, 0.3);
    }

    .btn-checkout i {
        font-size: 1.3rem;
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* Enhanced Empty Cart for Desktop */
    .empty-cart {
        padding: 4rem 3rem;
        text-align: center;
        background: linear-gradient(135deg, white 0%, var(--coffee-light) 100%);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(139, 69, 19, 0.1);
        position: relative;
        overflow: hidden;
    }

    .empty-cart::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(245, 158, 11, 0.1) 0%, transparent 50%);
        animation: rotate 15s linear infinite;
    }

    .empty-cart > * {
        position: relative;
        z-index: 1;
    }

    .empty-cart i {
        font-size: 5rem;
        color: #f59e0b;
        margin-bottom: 1.5rem;
        opacity: 0.8;
        animation: bounce 3s ease-in-out infinite;
    }

    .empty-cart h3 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: var(--text-primary);
    }

    .empty-cart p {
        font-size: 1.1rem;
        margin-bottom: 2rem;
        color: var(--text-secondary);
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.6;
    }

    .btn-browse-menu {
        padding: 1rem 2.5rem;
        font-size: 1.1rem;
        font-weight: 700;
        border-radius: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .btn-browse-menu::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.6s;
    }

    .btn-browse-menu:hover::before {
        left: 100%;
    }

    .btn-browse-menu:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(139, 69, 19, 0.3);
    }

    /* Alert Enhancements for Desktop */
    .alert {
        padding: 1.25rem 2rem;
        font-size: 1.1rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .alert::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, rgba(255,255,255,0.5), transparent, rgba(255,255,255,0.5));
    }

    .alert i {
        font-size: 1.3rem;
        animation: pulse 2s ease-in-out infinite;
    }
}

/* Large Desktop - 1200px and above */
@media (min-width: 1200px) {
    .keranjang-container {
        max-width: 1200px;
        padding: 0 3rem;
    }

    .page-title {
        font-size: 3rem;
    }

    .page-title i {
        font-size: 2.5rem;
    }

    .keranjang-item {
        padding: 2.5rem;
    }

    .menu-name {
        font-size: 1.6rem;
    }

    .item-details {
        gap: 3rem;
    }

    .price-quantity-section {
        padding: 2rem;
        gap: 3rem;
    }

    .total-harga {
        font-size: 2.5rem;
    }

    .btn-checkout {
        max-width: 500px;
        padding: 1.5rem 4rem;
        font-size: 1.4rem;
    }
}

/* Ultra Wide - 1400px and above */
@media (min-width: 1400px) {
    .keranjang-container {
        max-width: 1400px;
    }

    /* Keep single column layout even on ultra-wide */
    .keranjang-items {
        display: flex;
        flex-direction: column;
        gap: 2rem;
        max-width: 1000px;
        margin: 0 auto 2rem auto;
    }
}

/* Dark mode support (optional) */
@media (prefers-color-scheme: dark) {
    :root {
        --bg-card: #1f2937;
        --text-primary: #f3f4f6;
        --text-secondary: #d1d5db;
        --coffee-light: rgba(139, 69, 19, 0.2);
    }

    body {
        background: linear-gradient(135deg, #111827 0%, #1f2937 100%);
    }

    .keranjang-item, .total-section, .empty-cart {
        background: var(--bg-card);
        color: var(--text-primary);
    }

    .catatan-input, .jumlah-input {
        background: #374151;
        color: var(--text-primary);
        border-color: rgba(139, 69, 19, 0.4);
    }
}

</style>
@endpush

@section('content')

<div class="page-header">
    <div class="keranjang-container">
        <div class="text-center">
            <h1 class="page-title">
                <i class="fas fa-shopping-cart"></i>
                Keranjang Saya
            </h1>
            <p class="page-subtitle">Kelola pesanan Anda sebelum checkout</p>
        </div>
    </div>
</div>

<div class="keranjang-container">
    @if($keranjangs->isEmpty())
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h3>Keranjang Kosong</h3>
            <p>Belum ada item dalam keranjang Anda. Mari jelajahi menu lezat kami dan mulai berbelanja!</p>
            <a href="{{ route('pembeli.menu.index') }}" class="btn-browse-menu">
                <i class="fas fa-utensils"></i>
                Jelajahi Menu
            </a>
        </div>
    @else
        <div class="keranjang-items">
            @foreach($keranjangs as $keranjang)
                <div class="keranjang-item" data-id="{{ $keranjang->id }}">
                    <div class="item-header">
                        <h4 class="menu-name">{{ $keranjang->menu->nama_menu }}</h4>
                        <form action="{{ route('pembeli.keranjang.destroy', $keranjang->id) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus item ini dari keranjang?')"
                              style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus">
                                <i class="fas fa-trash"></i>
                                Hapus
                            </button>
                        </form>
                    </div>

                    <div class="item-details">
                        <div class="catatan-section">
                            <label class="catatan-label">Catatan pesanan:</label>
                            <input type="text"
                                   class="catatan-input"
                                   value="{{ $keranjang->catatan }}"
                                   data-id="{{ $keranjang->id }}"
                                   placeholder="Tambahkan catatan khusus...">
                        </div>

                        <div class="price-quantity-section">
                            <div class="price-info">
                                <p class="harga-satuan">
                                    Harga: Rp {{ number_format($keranjang->menu->harga, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="jumlah-section">
                                <label class="jumlah-label">Jumlah</label>
                                <input type="number"
                                       class="jumlah-input"
                                       min="1"
                                       value="{{ $keranjang->jumlah }}"
                                       data-harga="{{ $keranjang->menu->harga }}">
                            </div>

                            <div class="subtotal-info">
                                <p class="subtotal-label">Total:</p>
                                <p class="subtotal">
                                    Rp {{ number_format($keranjang->menu->harga * $keranjang->jumlah, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="total-section">
            <div class="total-row">
                <span class="total-label">Total Keseluruhan:</span>
                <span class="total-harga" id="totalHarga">
                    Rp {{ number_format($keranjangs->sum(fn($item) => $item->menu->harga * $item->jumlah), 0, ',', '.') }}
                </span>
            </div>
        </div>

        <div class="checkout-section">
            <form action="{{ route('pembeli.checkout.form') }}" method="GET">
                @csrf
                <button type="submit" class="btn-checkout">
                    <i class="fas fa-credit-card"></i>
                    Lanjut ke Checkout
                </button>
            </form>
        </div>
    @endif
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
    // ✅ Update jumlah (real-time)
    // ================================
    $('.jumlah-input').on('input', function () {
        const $item = $(this).closest('.keranjang-item');
        const jumlahBaru = parseInt($(this).val());
        const hargaSatuan = parseInt($(this).data('harga'));
        const idKeranjang = $item.data('id');

        if (jumlahBaru < 1) {
            $(this).val(1);
            return;
        }

        // Update subtotal visual
        const subtotal = jumlahBaru * hargaSatuan;
        $item.find('.subtotal').text('Rp ' + subtotal.toLocaleString('id-ID'));

        // Update total semua
        updateTotalHarga();

        // Add loading state
        const $button = $(this);
        $button.prop('disabled', true);

        // Kirim AJAX
        $.ajax({
            url: '/pembeli/keranjang/update-jumlah/' + idKeranjang,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                jumlah: jumlahBaru
            },
            success: function () {
                console.log('✅ Jumlah berhasil diperbarui');
                toastr.success('Jumlah berhasil disimpan', 'Berhasil!');
                $button.prop('disabled', false);
            },
            error: function (xhr) {
                toastr.error('Gagal memperbarui jumlah', 'Error!');
                $button.prop('disabled', false);
                // Reset to original value if error
                location.reload();
            }
        });
    });

    // ================================
    // ✅ Update catatan saat blur
    // ================================
    $('.catatan-input').on('blur', function () {
        const id = $(this).data('id');
        const catatan = $(this).val();
        const $input = $(this);

        // Add visual feedback
        $input.css('border-color', '#f59e0b');

        $.ajax({
            url: `/pembeli/keranjang/update-catatan/${id}`,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                catatan: catatan
            },
            success: function () {
                console.log('✅ Catatan berhasil diperbarui');
                toastr.success('Catatan berhasil disimpan', 'Berhasil!');
                $input.css('border-color', '#10b981');

                // Reset border color after 2 seconds
                setTimeout(() => {
                    $input.css('border-color', '');
                }, 2000);
            },
            error: function () {
                toastr.error('Gagal mengupdate catatan', 'Error!');
                $input.css('border-color', '#ef4444');

                // Reset border color after 2 seconds
                setTimeout(() => {
                    $input.css('border-color', '');
                }, 2000);
            }
        });
    });

    // ================================
    // ✅ Recalculate total harga
    // ================================
    function updateTotalHarga() {
        let total = 0;
        $('.jumlah-input').each(function () {
            const jumlah = parseInt($(this).val()) || 0;
            const harga = parseInt($(this).data('harga')) || 0;
            total += jumlah * harga;
        });

        $('#totalHarga').text('Rp ' + total.toLocaleString('id-ID'));
    }

    // ================================
    // ✅ Form loading states
    // ================================
    $('form').on('submit', function() {
        const $button = $(this).find('button[type="submit"]');
        if ($button.length) {
            $button.addClass('btn-loading');
            const originalHTML = $button.html();
            $button.html('<span class="loading-spinner"></span> Memproses...');
            $button.prop('disabled', true);

            // Re-enable after 3 seconds (fallback)
            setTimeout(() => {
                $button.removeClass('btn-loading');
                $button.html(originalHTML);
                $button.prop('disabled', false);
            }, 3000);
        }
    });

    // ================================
    // ✅ Auto-save catatan on keypress
    // ================================
    let saveTimeout;
    $('.catatan-input').on('input', function () {
        const $input = $(this);
        const id = $input.data('id');
        const catatan = $input.val();

        // Clear previous timeout
        clearTimeout(saveTimeout);

        // Set new timeout to save after user stops typing
        saveTimeout = setTimeout(function() {
            $.ajax({
                url: `/pembeli/keranjang/update-catatan/${id}`,
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    catatan: catatan
                },
                success: function () {
                    // Visual feedback without toast to avoid spam
                    $input.css('border-color', '#10b981');
                    setTimeout(() => {
                        $input.css('border-color', '');
                    }, 1000);
                },
                error: function () {
                    $input.css('border-color', '#ef4444');
                    setTimeout(() => {
                        $input.css('border-color', '');
                    }, 1000);
                }
            });
        }, 1000); // Save 1 second after user stops typing
    });
});
</script>
@endpush
