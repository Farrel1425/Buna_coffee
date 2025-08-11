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
        --danger-color: #ef4444;
        --danger-hover: #dc2626;
        --text-primary: #2d1810;
        --text-secondary: #6b4423;
        --bg-card: #ffffff;
        --shadow-soft: 0 4px 15px rgba(139, 69, 19, 0.08);
        --shadow-hover: 0 8px 25px rgba(139, 69, 19, 0.15);
        --border-radius: 12px;
        --coffee-light: rgba(139, 69, 19, 0.08);
        --heart-gradient: linear-gradient(135deg, #e91e63 0%, #c2185b 100%);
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
        animation: heartbeat 1.5s ease-in-out infinite;
    }

    @keyframes heartbeat {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    .page-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1rem;
        font-weight: 400;
        text-align: center;
    }

    .favorit-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    .favorit-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2rem;
        padding: 1rem 0;
    }

    .favorit-card {
        background: var(--bg-card);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-soft);
        overflow: hidden;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        position: relative;
    }

    .favorit-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--heart-gradient);
    }

    .favorit-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
        border-color: rgba(233, 30, 99, 0.2);
    }

    .favorit-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        display: block;
    }

    .favorit-image-placeholder {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, var(--cream) 0%, var(--light-brown) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--dark-brown);
        font-size: 1.1rem;
        font-weight: 500;
        flex-direction: column;
        gap: 0.5rem;
    }

    .favorit-image-placeholder i {
        font-size: 2.5rem;
        color: var(--primary-brown);
        opacity: 0.7;
    }

    .favorit-body {
        padding: 1.5rem;
    }

    .favorit-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.75rem;
        line-height: 1.3;
    }

    .favorit-description {
        color: var(--text-secondary);
        font-size: 0.9rem;
        line-height: 1.6;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .favorit-price {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary-brown);
        margin-bottom: 1.5rem;
        padding: 0.5rem 0;
        text-align: center;
        background: var(--coffee-light);
        border-radius: 8px;
        border: 1px solid rgba(139, 69, 19, 0.15);
    }

    .favorit-actions {
        display: flex;
        gap: 0.75rem;
    }

    .btn-remove-favorit {
        flex: 0 0 auto;
        background: linear-gradient(135deg, var(--danger-color) 0%, var(--danger-hover) 100%);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 0.7rem 1rem;
        font-size: 0.85rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-remove-favorit:hover {
        background: linear-gradient(135deg, var(--danger-hover) 0%, #b91c1c 100%);
        transform: translateY(-2px);
        color: white;
    }

    .btn-add-cart {
        flex: 1;
        background: var(--coffee-gradient);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 0.7rem 1.25rem;
        font-size: 0.85rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-add-cart:hover {
        background: linear-gradient(135deg, var(--dark-brown) 0%, var(--primary-brown) 100%);
        transform: translateY(-2px);
        color: white;
    }

    .alert-success {
        background: var(--coffee-gradient);
        color: white;
        border: none;
        border-radius: var(--border-radius);
        padding: 1.25rem 1.5rem;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 500;
        box-shadow: var(--shadow-soft);
    }

    .alert-success i {
        font-size: 1.2rem;
    }

    .empty-favorites {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-soft);
        margin: 2rem 0;
    }

    .empty-favorites i {
        font-size: 4rem;
        color: #e91e63;
        margin-bottom: 1.5rem;
        opacity: 0.7;
    }

    .empty-favorites h3 {
        color: var(--text-primary);
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .empty-favorites p {
        color: var(--text-secondary);
        font-size: 1rem;
        margin-bottom: 2rem;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }

    .btn-browse {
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

    .btn-browse:hover {
        background: linear-gradient(135deg, var(--dark-brown) 0%, var(--primary-brown) 100%);
        transform: translateY(-3px);
        color: white;
        text-decoration: none;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .favorit-container {
            padding: 0 1rem;
        }

        .favorit-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .page-title {
            font-size: 1.8rem;
        }

        .page-subtitle {
            font-size: 0.9rem;
            padding: 0 1rem;
        }

        .page-header {
            padding: 2rem 0;
            margin-bottom: 1.5rem;
        }

        .favorit-body {
            padding: 1.25rem;
        }

        .favorit-title {
            font-size: 1.15rem;
        }

        .favorit-description {
            font-size: 0.85rem;
        }

        .favorit-price {
            font-size: 1.2rem;
        }

        .favorit-actions {
            flex-direction: column;
            gap: 0.5rem;
        }

        .btn-remove-favorit,
        .btn-add-cart {
            padding: 0.75rem 1rem;
            justify-content: center;
        }

        .favorit-image,
        .favorit-image-placeholder {
            height: 180px;
        }

        .empty-favorites {
            padding: 3rem 1.5rem;
        }

        .empty-favorites i {
            font-size: 3rem;
        }

        .empty-favorites h3 {
            font-size: 1.3rem;
        }
    }

    @media (max-width: 480px) {
        .favorit-container {
            padding: 0 0.75rem;
        }

        .page-title {
            font-size: 1.6rem;
            flex-direction: column;
            gap: 0.5rem;
        }

        .page-title i {
            font-size: 1.5rem;
        }

        .page-header {
            padding: 1.5rem 0;
        }

        .favorit-body {
            padding: 1rem;
        }

        .favorit-title {
            font-size: 1.1rem;
        }

        .favorit-price {
            font-size: 1.1rem;
        }

        .btn-remove-favorit,
        .btn-add-cart {
            font-size: 0.8rem;
            padding: 0.6rem 0.8rem;
        }

        .favorit-image,
        .favorit-image-placeholder {
            height: 160px;
        }

        .empty-favorites {
            padding: 2rem 1rem;
        }
    }

    /* Animations */
    .favorit-card {
        opacity: 0;
        transform: translateY(20px);
        animation: slideUp 0.6s ease forwards;
    }

    .favorit-card:nth-child(1) { animation-delay: 0.1s; }
    .favorit-card:nth-child(2) { animation-delay: 0.2s; }
    .favorit-card:nth-child(3) { animation-delay: 0.3s; }
    .favorit-card:nth-child(4) { animation-delay: 0.4s; }

    @keyframes slideUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Loading state */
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
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="favorit-container">
        <div class="text-center">
            <h1 class="page-title">
                <i class="fas fa-heart"></i>
                Daftar Favorit
            </h1>
            <p class="page-subtitle">Koleksi menu spesial pilihan Anda</p>
        </div>
    </div>
</div>

<div class="favorit-container">
    @if(count($favorits) > 0)
        <div class="favorit-grid">
            @foreach ($favorits as $favorit)
            <div class="favorit-card">
                @if ($favorit->menu->gambar && file_exists(storage_path('app/public/' . $favorit->menu->gambar)))
                    <img src="{{ asset('storage/' . $favorit->menu->gambar) }}"
                        class="favorit-image"
                        alt="{{ $favorit->menu->nama_menu }}">
                @else
                    <div class="favorit-image-placeholder">
                        <i class="fas fa-coffee"></i>
                        <span>{{ $favorit->menu->nama_menu }}</span>
                    </div>
                @endif

                <div class="favorit-body">
                    <h5 class="favorit-title">{{ $favorit->menu->nama_menu }}</h5>
                    <p class="favorit-description">{{ $favorit->menu->deskripsi }}</p>
                    <div class="favorit-price">Rp{{ number_format($favorit->menu->harga) }}</div>

                    <div class="favorit-actions">
                        <form action="{{ route('pembeli.favorit.destroy', $favorit->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-remove-favorit"
                                    onclick="return confirm('Hapus dari favorit?')">
                                <i class="fas fa-heart-broken"></i>
                                Hapus
                            </button>
                        </form>

                        <form action="{{ route('pembeli.favorit.tambahKeKeranjang', $favorit->menu->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn-add-cart">
                                <i class="fas fa-plus"></i>
                                Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="empty-favorites">
            <i class="fas fa-heart-broken"></i>
            <h3>Belum Ada Menu Favorit</h3>
            <p>Anda belum memiliki menu favorit. Jelajahi menu kami dan tambahkan yang Anda sukai!</p>
            <a href="{{ route('pembeli.menu.index') }}" class="btn-browse">
                <i class="fas fa-search"></i>
                Jelajahi Menu
            </a>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
// Simple loading state for buttons
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');

    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const button = this.querySelector('button[type="submit"]');
            if (button) {
                button.classList.add('btn-loading');
                const originalHTML = button.innerHTML;
                button.innerHTML = '<span class="loading-spinner"></span> Loading...';

                // Prevent double submission
                button.disabled = true;

                // Re-enable after 3 seconds (fallback)
                setTimeout(() => {
                    button.disabled = false;
                    button.innerHTML = originalHTML;
                    button.classList.remove('btn-loading');
                }, 3000);
            }
        });
    });
});
</script>
@endpush
