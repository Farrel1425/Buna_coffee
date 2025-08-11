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

    .page-header::after {
        content: '';
        position: absolute;
        bottom: -30px;
        right: -30px;
        width: 120px;
        height: 120px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite reverse;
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

    .riwayat-container {
        max-width: 1000px;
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

    .pesanan-card {
        background: var(--bg-card);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-soft);
        margin-bottom: 1.5rem;
        overflow: hidden;
        transition: all 0.3s ease;
        border: 1px solid rgba(139, 69, 19, 0.1);
    }

    .pesanan-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-hover);
        border-color: rgba(139, 69, 19, 0.2);
    }

    .pesanan-header {
        background: var(--coffee-light);
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid rgba(139, 69, 19, 0.1);
        display: flex;
        justify-content: between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .pesanan-number {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary-brown);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .pesanan-number i {
        font-size: 1rem;
        color: var(--warning-color);
    }

    .pesanan-date {
        color: var(--text-secondary);
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .pesanan-body {
        padding: 1.5rem;
    }

    .pesanan-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .info-label {
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-value {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .total-harga {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary-brown);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 0.875rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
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

    .status-icon {
        font-size: 0.75rem;
    }

    .pesanan-actions {
        display: flex;
        justify-content: flex-end;
        padding-top: 1rem;
        border-top: 1px solid rgba(139, 69, 19, 0.1);
    }

    .btn-detail {
        background: var(--coffee-gradient);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-size: 0.9rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        box-shadow: var(--shadow-soft);
    }

    .btn-detail:hover {
        background: linear-gradient(135deg, var(--dark-brown) 0%, var(--primary-brown) 100%);
        transform: translateY(-2px);
        box-shadow: var(--shadow-hover);
        color: white;
        text-decoration: none;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-soft);
        margin: 2rem 0;
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--warning-color);
        margin-bottom: 1.5rem;
        opacity: 0.7;
    }

    .empty-state h3 {
        color: var(--text-primary);
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .empty-state p {
        color: var(--text-secondary);
        font-size: 1rem;
        margin-bottom: 2rem;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }

    .btn-browse-menu {
        background: var(--coffee-gradient);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 1rem 2rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .btn-browse-menu:hover {
        background: linear-gradient(135deg, var(--dark-brown) 0%, var(--primary-brown) 100%);
        transform: translateY(-3px);
        color: white;
        text-decoration: none;
    }

    .filter-section {
        background: white;
        border-radius: var(--border-radius);
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-soft);
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: center;
    }

    .filter-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .filter-label {
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--text-secondary);
    }

    .filter-select {
        border: 2px solid rgba(139, 69, 19, 0.2);
        border-radius: 8px;
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background: white;
        color: var(--text-primary);
        min-width: 120px;
    }

    .filter-select:focus {
        border-color: var(--primary-brown);
        box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        outline: none;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .riwayat-container {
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

        .pesanan-header {
            padding: 1rem 1.25rem;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .pesanan-body {
            padding: 1.25rem;
        }

        .pesanan-info {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .filter-section {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-item {
            width: 100%;
        }

        .filter-select {
            min-width: 100%;
        }

        .empty-state {
            padding: 3rem 1.5rem;
        }

        .empty-state i {
            font-size: 3rem;
        }

        .empty-state h3 {
            font-size: 1.3rem;
        }
    }

    @media (max-width: 480px) {
        .riwayat-container {
            padding: 0 0.75rem;
        }

        .page-title {
            font-size: 1.6rem;
        }

        .page-header {
            padding: 1.5rem 0;
        }

        .pesanan-header {
            padding: 0.875rem 1rem;
        }

        .pesanan-body {
            padding: 1rem;
        }

        .pesanan-number {
            font-size: 1rem;
        }

        .info-value {
            font-size: 0.9rem;
        }

        .total-harga {
            font-size: 1.1rem;
        }

        .btn-detail {
            padding: 0.625rem 1.25rem;
            font-size: 0.85rem;
        }

        .empty-state {
            padding: 2rem 1rem;
        }
    }

    /* Animations */
    .pesanan-card {
        opacity: 0;
        transform: translateY(20px);
        animation: slideUp 0.5s ease forwards;
    }

    .pesanan-card:nth-child(1) { animation-delay: 0.1s; }
    .pesanan-card:nth-child(2) { animation-delay: 0.15s; }
    .pesanan-card:nth-child(3) { animation-delay: 0.2s; }
    .pesanan-card:nth-child(4) { animation-delay: 0.25s; }
    .pesanan-card:nth-child(5) { animation-delay: 0.3s; }
    .pesanan-card:nth-child(n+6) { animation-delay: 0.35s; }

    @keyframes slideUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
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

    /* Toastr customization */
    .toast-success {
        background-color: var(--success-color) !important;
    }

    .toast-error {
        background-color: var(--danger-color) !important;
    }

    .toast-info {
        background-color: var(--info-color) !important;
    }

    /* Enhanced Desktop Styles for Riwayat Pesanan */

/* Desktop Layout - 768px and above */
@media (min-width: 768px) {
    .riwayat-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .page-header {
        padding: 3.5rem 0;
        margin-bottom: 3rem;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -100px;
        left: -100px;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
    }

    .page-header::after {
        content: '';
        position: absolute;
        bottom: -80px;
        right: -80px;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        animation: float 12s ease-in-out infinite reverse;
    }

    .page-title {
        font-size: 2.8rem;
        font-weight: 800;
        gap: 1rem;
        text-shadow: 0 3px 6px rgba(0, 0, 0, 0.3);
        letter-spacing: -0.5px;
    }

    .page-title i {
        font-size: 2.5rem;
        animation: bounce 2s ease-in-out infinite;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
    }

    .page-subtitle {
        font-size: 1.2rem;
        margin-top: 0.75rem;
        font-weight: 300;
        letter-spacing: 0.5px;
    }

    /* Enhanced Filter Section */
    .filter-section {
        background: linear-gradient(135deg, white 0%, var(--coffee-light) 100%);
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2.5rem;
        box-shadow: 0 8px 32px rgba(139, 69, 19, 0.1);
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
        align-items: end;
        border: 1px solid rgba(139, 69, 19, 0.1);
        position: relative;
        overflow: hidden;
    }

    .filter-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(139, 69, 19, 0.03) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }

    .filter-item {
        position: relative;
        z-index: 1;
    }

    .filter-label {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-label::before {
        content: '🔍';
        font-size: 0.9rem;
    }

    .filter-select {
        border: 2px solid rgba(139, 69, 19, 0.2);
        border-radius: 10px;
        padding: 0.875rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
        color: var(--text-primary);
        min-width: 180px;
        font-weight: 500;
        cursor: pointer;
        position: relative;
    }

    .filter-select:hover {
        border-color: var(--primary-brown);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(139, 69, 19, 0.1);
    }

    .filter-select:focus {
        border-color: var(--primary-brown);
        box-shadow: 0 0 0 4px rgba(139, 69, 19, 0.1);
        outline: none;
        transform: translateY(-2px);
    }

    /* Desktop Pesanan Cards */
    .pesanan-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 6px 30px rgba(139, 69, 19, 0.08);
        margin-bottom: 2rem;
        overflow: hidden;
        transition: all 0.4s ease;
        border: 1px solid rgba(139, 69, 19, 0.08);
        position: relative;
    }

    .pesanan-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--coffee-gradient);
        transform: scaleX(0);
        transition: transform 0.3s ease;
        transform-origin: left;
    }

    .pesanan-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 50px rgba(139, 69, 19, 0.15);
        border-color: rgba(139, 69, 19, 0.2);
    }

    .pesanan-card:hover::before {
        transform: scaleX(1);
    }

    .pesanan-header {
        background: linear-gradient(135deg, var(--coffee-light) 0%, rgba(139, 69, 19, 0.05) 100%);
        padding: 1.75rem 2rem;
        border-bottom: 1px solid rgba(139, 69, 19, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .pesanan-header::after {
        content: '';
        position: absolute;
        top: 50%;
        right: -20px;
        width: 40px;
        height: 40px;
        background: rgba(139, 69, 19, 0.05);
        border-radius: 50%;
        transform: translateY(-50%);
    }

    .pesanan-number {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--primary-brown);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        position: relative;
        z-index: 1;
    }

    .pesanan-number i {
        font-size: 1.1rem;
        color: var(--warning-color);
        animation: pulse 2s ease-in-out infinite;
    }

    .pesanan-date {
        color: var(--text-secondary);
        font-size: 1rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.7);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        backdrop-filter: blur(10px);
        position: relative;
        z-index: 1;
    }

    .pesanan-date i {
        color: var(--primary-brown);
    }

    .pesanan-body {
        padding: 2rem;
    }

    .pesanan-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .info-item {
        background: linear-gradient(135deg, var(--coffee-light) 0%, rgba(139, 69, 19, 0.03) 100%);
        padding: 1.5rem;
        border-radius: 12px;
        border: 1px solid rgba(139, 69, 19, 0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .info-item::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(139, 69, 19, 0.02) 0%, transparent 50%);
        transition: opacity 0.3s ease;
        opacity: 0;
    }

    .info-item:hover::before {
        opacity: 1;
    }

    .info-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(139, 69, 19, 0.1);
        border-color: rgba(139, 69, 19, 0.15);
    }

    .info-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 0.75rem;
        position: relative;
        z-index: 1;
    }

    .info-value {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-primary);
        position: relative;
        z-index: 1;
    }

    .total-harga {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--primary-brown);
        text-shadow: 0 1px 3px rgba(139, 69, 19, 0.2);
        letter-spacing: 0.5px;
    }

    /* Enhanced Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.75rem 1.25rem;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .status-badge::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.8s;
    }

    .status-badge:hover::before {
        left: 100%;
    }

    .status-menunggu {
        background: var(--cart-gradient);
        color: white;
        animation: pulse 2s ease-in-out infinite;
    }

    .status-dikonfirmasi {
        background: linear-gradient(135deg, var(--info-color) 0%, var(--info-hover) 100%);
        color: white;
    }

    .status-selesai {
        background: linear-gradient(135deg, var(--success-color) 0%, var(--success-hover) 100%);
        color: white;
    }

    .status-icon {
        font-size: 0.8rem;
        animation: rotate 2s ease-in-out infinite;
    }

    /* Enhanced Action Buttons */
    .pesanan-actions {
        display: flex;
        justify-content: flex-end;
        padding-top: 1.5rem;
        border-top: 2px solid rgba(139, 69, 19, 0.08);
    }

    .btn-detail {
        background: var(--coffee-gradient);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 1rem 2rem;
        font-size: 1rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(139, 69, 19, 0.2);
        position: relative;
        overflow: hidden;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-detail::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.6s;
    }

    .btn-detail:hover::before {
        left: 100%;
    }

    .btn-detail:hover {
        background: linear-gradient(135deg, var(--dark-brown) 0%, var(--primary-brown) 100%);
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(139, 69, 19, 0.3);
        color: white;
        text-decoration: none;
    }

    .btn-detail i {
        font-size: 1.1rem;
        transition: transform 0.3s ease;
    }

    .btn-detail:hover i {
        transform: scale(1.2);
    }

    /* Enhanced Empty State */
    .empty-state {
        text-align: center;
        padding: 5rem 3rem;
        background: linear-gradient(135deg, white 0%, var(--coffee-light) 100%);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(139, 69, 19, 0.1);
        margin: 3rem 0;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(139, 69, 19, 0.08);
    }

    .empty-state::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(245, 158, 11, 0.05) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }

    .empty-state > * {
        position: relative;
        z-index: 1;
    }

    .empty-state i {
        font-size: 6rem;
        color: var(--warning-color);
        margin-bottom: 2rem;
        opacity: 0.8;
        animation: bounce 3s ease-in-out infinite;
        filter: drop-shadow(0 4px 8px rgba(245, 158, 11, 0.3));
    }

    .empty-state h3 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: var(--text-primary);
        letter-spacing: -0.5px;
    }

    .empty-state p {
        font-size: 1.2rem;
        margin-bottom: 2.5rem;
        color: var(--text-secondary);
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.6;
    }

    .btn-browse-menu {
        background: var(--coffee-gradient);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 1.25rem 2.5rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.3s ease;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 6px 20px rgba(139, 69, 19, 0.2);
        position: relative;
        overflow: hidden;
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
        background: linear-gradient(135deg, var(--dark-brown) 0%, var(--primary-brown) 100%);
        transform: translateY(-4px);
        color: white;
        text-decoration: none;
        box-shadow: 0 10px 35px rgba(139, 69, 19, 0.3);
    }

    .btn-browse-menu i {
        font-size: 1.2rem;
        animation: pulse 2s ease-in-out infinite;
    }

    /* Enhanced Alert Messages */
    .alert {
        border-radius: 12px;
        padding: 1.5rem 2rem;
        margin-bottom: 2.5rem;
        font-size: 1.1rem;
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
        font-size: 1.4rem;
        animation: pulse 2s ease-in-out infinite;
    }
}

/* Large Desktop - 1200px and above */
@media (min-width: 1200px) {
    .riwayat-container {
        max-width: 1400px;
        padding: 0 3rem;
    }

    .page-title {
        font-size: 3.2rem;
    }

    .page-title i {
        font-size: 2.8rem;
    }

    .page-subtitle {
        font-size: 1.3rem;
    }

    .filter-section {
        grid-template-columns: repeat(3, 1fr);
        padding: 2.5rem;
    }

    .pesanan-info {
        grid-template-columns: repeat(4, 1fr);
        gap: 2.5rem;
    }

    .pesanan-body {
        padding: 2.5rem;
    }

    .pesanan-header {
        padding: 2rem 2.5rem;
    }
}

/* Ultra Wide - 1400px and above */
@media (min-width: 1400px) {
    .riwayat-container {
        max-width: 1600px;
    }

    .pesanan-info {
        gap: 3rem;
    }

    .info-item {
        padding: 2rem;
    }

    .btn-detail {
        padding: 1.25rem 2.5rem;
        font-size: 1.1rem;
    }
}

/* Additional Animations */
@keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.8;
        transform: scale(1.05);
    }
}

/* Dark mode enhancements (optional) */
@media (prefers-color-scheme: dark) {
    .pesanan-card, .filter-section, .empty-state, .info-item {
        background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
        border-color: rgba(139, 69, 19, 0.3);
    }

    .pesanan-header {
        background: linear-gradient(135deg, rgba(139, 69, 19, 0.2) 0%, rgba(139, 69, 19, 0.1) 100%);
    }

    .filter-select {
        background: #374151;
        color: #f3f4f6;
        border-color: rgba(139, 69, 19, 0.4);
    }
}
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="riwayat-container">
        <div class="text-center">
            <h1 class="page-title">
                <i class="fas fa-history"></i>
                Riwayat Pesanan
            </h1>
            <p class="page-subtitle">Pantau status dan detail pesanan Anda</p>
        </div>
    </div>
</div>

<div class="riwayat-container">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter Section -->
    <div class="filter-section">
        <div class="filter-item">
            <label class="filter-label">Filter Status</label>
            <select class="filter-select" id="statusFilter">
                <option value="">Semua Status</option>
                <option value="menunggu">Menunggu Konfirmasi</option>
                <option value="dikonfirmasi">Dikonfirmasi</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>
        <div class="filter-item">
            <label class="filter-label">Urutkan</label>
            <select class="filter-select" id="sortFilter">
                <option value="terbaru">Terbaru</option>
                <option value="terlama">Terlama</option>
                <option value="total-tinggi">Total Tertinggi</option>
                <option value="total-rendah">Total Terendah</option>
            </select>
        </div>
    </div>

    @if($pesanans->isEmpty())
        <div class="empty-state">
            <i class="fas fa-receipt"></i>
            <h3>Belum Ada Pesanan</h3>
            <p>Anda belum memiliki riwayat pesanan. Mari mulai memesan menu favorit Anda!</p>
            <a href="{{ route('pembeli.menu.index') }}" class="btn-browse-menu">
                <i class="fas fa-utensils"></i>
                Jelajahi Menu
            </a>
        </div>
    @else
        <div id="pesananContainer">
            @foreach($pesanans as $pesanan)
            <div class="pesanan-card" data-status="{{ $pesanan->status }}" data-date="{{ $pesanan->tanggal_pesan }}" data-total="{{ $pesanan->total }}">
                <div class="pesanan-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <div class="pesanan-number">
                            <i class="fas fa-hashtag"></i>
                            {{ $pesanan->id }}
                        </div>
                        <div class="pesanan-date">
                            <i class="fas fa-calendar-alt"></i>
                            {{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->format('d M Y, H:i') }}
                        </div>
                    </div>
                </div>

                <div class="pesanan-body">
                    <div class="pesanan-info">
                        <div class="info-item">
                            <div class="info-label">Nomor Pesanan</div>
                            <div class="info-value">#{{ $pesanan->id }}</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Tanggal Pesan</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->format('d F Y') }}</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Total Pembayaran</div>
                            <div class="info-value total-harga">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Status Pesanan</div>
                            <div class="info-value">
                                @if($pesanan->status === 'menunggu')
                                    <span class="status-badge status-menunggu">
                                        <i class="fas fa-clock status-icon"></i>
                                        Menunggu Konfirmasi
                                    </span>
                                @elseif($pesanan->status === 'dikonfirmasi')
                                    <span class="status-badge status-dikonfirmasi">
                                        <i class="fas fa-check-circle status-icon"></i>
                                        Dikonfirmasi
                                    </span>
                                @elseif($pesanan->status === 'selesai')
                                    <span class="status-badge status-selesai">
                                        <i class="fas fa-check-double status-icon"></i>
                                        Selesai
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="pesanan-actions">
                        <a href="{{ route('pembeli.pesanan.show', $pesanan->id) }}" class="btn-detail">
                            <i class="fas fa-eye"></i>
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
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
    // ✅ Simpan semua card asli sekali
    // ================================
    const allCards = $('.pesanan-card').clone();

    // ================================
    // ✅ Filter dan Sort Functionality
    // ================================
    $('#statusFilter, #sortFilter').on('change', function() {
        filterAndSort();
    });

    function filterAndSort() {
        const statusFilter = $('#statusFilter').val();
        const sortFilter = $('#sortFilter').val();

        // Mulai dari semua card asli (bukan hasil filter sebelumnya)
        let filteredCards = allCards.filter(function() {
            const cardStatus = $(this).data('status');
            return !statusFilter || cardStatus === statusFilter;
        });

        // Sorting
        filteredCards = filteredCards.sort(function(a, b) {
            const aDate = new Date($(a).data('date'));
            const bDate = new Date($(b).data('date'));
            const aTotal = parseInt($(a).data('total'));
            const bTotal = parseInt($(b).data('total'));

            switch (sortFilter) {
                case 'terlama':
                    return aDate - bDate;
                case 'total-tinggi':
                    return bTotal - aTotal;
                case 'total-rendah':
                    return aTotal - bTotal;
                default: // terbaru
                    return bDate - aDate;
            }
        });

        // Update DOM
        $('#pesananContainer').html(filteredCards);

        // Show filter result toast
        const visibleCount = filteredCards.length;
        const statusText = statusFilter ? $('#statusFilter option:selected').text() : 'Semua Status';
        const sortText = $('#sortFilter option:selected').text();

        toastr.info(`Menampilkan ${visibleCount} pesanan | Filter: ${statusText} | Urutan: ${sortText}`, 'Filter Diterapkan');
    }

    // ================================
    // ✅ Button loading states
    // ================================
    $('.btn-detail').on('click', function() {
        const $button = $(this);
        $button.addClass('btn-loading');
        const originalHTML = $button.html();
        $button.html('<span class="loading-spinner"></span> Memuat...');
        $button.prop('disabled', true);

        setTimeout(() => {
            $button.removeClass('btn-loading');
            $button.html(originalHTML);
            $button.prop('disabled', false);
        }, 2000);
    });

    // ================================
    // ✅ Card hover effects
    // ================================
    $('.pesanan-card').on('mouseenter', function() {
        $(this).find('.btn-detail').css('transform', 'translateY(-1px)');
    }).on('mouseleave', function() {
        $(this).find('.btn-detail').css('transform', 'translateY(0)');
    });

    // ================================
    // ✅ Welcome toast
    // ================================
    @if($pesanans->count() > 0)
        setTimeout(function() {
            toastr.success('{{ $pesanans->count() }} pesanan ditemukan', 'Riwayat Dimuat');
        }, 500);
    @endif

    // ================================
    // ✅ Status badge animations
    // ================================
    $('.status-badge').each(function(index) {
        $(this).css({
            'animation-delay': (index * 0.1) + 's',
            'animation': 'fadeInScale 0.5s ease forwards'
        });
    });

    $('<style>')
        .prop('type', 'text/css')
        .html(`
            @keyframes fadeInScale {
                from {
                    opacity: 0;
                    transform: scale(0.8);
                }
                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }
        `)
        .appendTo('head');

    // ================================
    // ✅ Auto refresh functionality
    // ================================
    function checkForUpdates() {
        const menungguCount = $('.status-menunggu').length;
        const dikonfirmasiCount = $('.status-dikonfirmasi').length;

        if (menungguCount > 0) {
            console.log(`${menungguCount} pesanan menunggu konfirmasi`);
        }
    }

    setInterval(checkForUpdates, 30000);

    // Jalankan filter pertama kali saat load
    filterAndSort();
});
</script>
@endpush

