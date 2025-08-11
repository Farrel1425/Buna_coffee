@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0 fw-bold text-dark">
                <i class="fas fa-receipt text-brown me-2"></i>
                Detail Pesanan
            </h2>
            <p class="text-muted mb-0 mt-1">
                Order ID: #{{ str_pad($pesanan->id, 4, '0', STR_PAD_LEFT) }} -
                {{ $pesanan->created_at->format('d M Y, H:i') }}
            </p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.pesanan.index') }}" class="text-brown text-decoration-none">
                        <i class="fas fa-shopping-cart me-1"></i>Pesanan
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Detail</li>
            </ol>
        </nav>
    </div>
</div>

<div class="content-body">
    <div class="row">
        <!-- Customer & Order Info -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-brown text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Informasi Pemesanan
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Customer Info -->
                            <div class="info-section mb-4">
                                <h6 class="info-title">
                                    <i class="fas fa-user text-brown me-2"></i>
                                    Data Pelanggan
                                </h6>
                                <div class="info-item">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="user-avatar me-3">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $pesanan->user->nama }}</div>
                                            <small class="text-muted">Pelanggan</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Info -->
                            <div class="info-section">
                                <h6 class="info-title">
                                    <i class="fas fa-clipboard-list text-brown me-2"></i>
                                    Detail Pesanan
                                </h6>
                                <div class="info-grid">
                                    <div class="info-item">
                                        <label>Metode Pembayaran:</label>
                                        <div class="d-flex align-items-center">
                                            @if($pesanan->metode === 'transfer')
                                                <i class="fas fa-university text-primary me-2"></i>
                                            @else
                                                <i class="fas fa-money-bill text-success me-2"></i>
                                            @endif
                                            <span class="text-capitalize fw-semibold">{{ $pesanan->metode }}</span>
                                        </div>
                                    </div>
                                    <div class="info-item">
                                        <label>Alamat Pengiriman:</label>
                                        <span>{{ $pesanan->alamat_pengiriman ?? 'Tidak ada alamat' }}</span>
                                    </div>
                                    <div class="info-item">
                                        <label>Waktu Pemesanan:</label>
                                        <span>{{ $pesanan->created_at->format('d M Y, H:i') }} WIB</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <!-- Status & Transfer Proof -->
                            <div class="info-section">
                                <h6 class="info-title">
                                    <i class="fas fa-receipt text-brown me-2"></i>
                                    Bukti & Status
                                </h6>
                                <div class="status-section mb-4">
                                    @php
                                        $statusConfig = [
                                            'menunggu' => ['class' => 'bg-warning text-dark', 'icon' => 'clock', 'text' => 'Menunggu Konfirmasi'],
                                            'pending' => ['class' => 'bg-warning text-dark', 'icon' => 'clock', 'text' => 'Pending'],
                                            'dikonfirmasi' => ['class' => 'bg-info text-white', 'icon' => 'cog', 'text' => 'Dikonfirmasi'],
                                            'diproses' => ['class' => 'bg-info text-white', 'icon' => 'cog', 'text' => 'Diproses'],
                                            'selesai' => ['class' => 'bg-success text-white', 'icon' => 'check', 'text' => 'Selesai'],
                                            'dibatalkan' => ['class' => 'bg-danger text-white', 'icon' => 'times', 'text' => 'Dibatalkan']
                                        ];
                                        $currentStatus = $statusConfig[$pesanan->status] ?? ['class' => 'bg-secondary text-white', 'icon' => 'question', 'text' => ucfirst($pesanan->status)];
                                    @endphp
                                    <div class="status-badge">
                                        <span class="badge {{ $currentStatus['class'] }} fs-6 px-3 py-2">
                                            <i class="fas fa-{{ $currentStatus['icon'] }} me-2"></i>
                                            {{ $currentStatus['text'] }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Transfer Proof -->
                                <div class="transfer-proof">
                                    <label class="fw-semibold mb-2">Bukti Transfer:</label>
                                    @if ($pesanan->bukti_transfer)
                                        <div class="transfer-image-container">
                                            <img src="{{ asset('storage/' . $pesanan->bukti_transfer) }}"
                                                 alt="Bukti Transfer"
                                                 class="img-fluid rounded shadow-sm transfer-image"
                                                 style="max-width: 250px; cursor: pointer;"
                                                 data-bs-toggle="modal"
                                                 data-bs-target="#transferModal">
                                            <div class="mt-2">
                                                <button type="button"
                                                        class="btn btn-outline-primary btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#transferModal">
                                                    <i class="fas fa-search-plus me-1"></i>
                                                    Lihat Fullscreen
                                                </button>
                                            </div>
                                        </div>
                                    @else
                                        <div class="no-transfer-proof">
                                            <div class="alert alert-light border text-center py-3" role="alert">
                                                <i class="fas fa-file-image fa-2x text-muted mb-2"></i>
                                                <p class="mb-0 text-muted">Tidak ada bukti transfer</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calculator text-brown me-2"></i>
                        Ringkasan Pembayaran
                    </h5>
                </div>
                <div class="card-body">
                    <div class="payment-summary">
                        <div class="summary-item">
                            <span>Subtotal:</span>
                            <span class="fw-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="summary-item text-success">
                            <span>Diskon:</span>
                            <span class="fw-semibold">- Rp {{ number_format($diskon, 0, ',', '.') }}</span>
                        </div>
                        <hr class="my-3">
                        <div class="summary-item total-item">
                            <span class="fw-bold">Total Pembayaran:</span>
                            <span class="fw-bold text-brown fs-5">Rp {{ number_format($totalBayar, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons mt-4 pt-3 border-top">
                        @if(in_array($pesanan->status, ['menunggu', 'pending', 'dikonfirmasi', 'diproses']))
                            <form action="{{ route('admin.pesanan.updateStatus', $pesanan->id) }}" method="POST" class="mb-2">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success w-100 mb-2" onclick="return confirm('Konfirmasi perubahan status pesanan?')">
                                    <i class="fas fa-check me-2"></i>
                                    @if(in_array($pesanan->status, ['menunggu', 'pending']))
                                        Konfirmasi Pesanan
                                    @elseif(in_array($pesanan->status, ['dikonfirmasi', 'diproses']))
                                        Selesaikan Pesanan
                                    @endif
                                </button>
                            </form>
                        @else
                            <div class="alert alert-success text-center" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                Status pesanan sudah final
                            </div>
                        @endif

                        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-arrow-left me-2"></i>
                            Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-brown text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-utensils me-2"></i>
                        Item Pesanan
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 fw-bold">Menu</th>
                                    <th class="border-0 fw-bold text-end">Harga Satuan</th>
                                    <th class="border-0 fw-bold text-center">Jumlah</th>
                                    <th class="border-0 fw-bold text-end">Subtotal</th>
                                    <th class="border-0 fw-bold">Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pesanan->detailPesanan as $detail)
                                <tr class="border-bottom">
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="menu-icon me-3">
                                                <i class="fas fa-utensils text-brown"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $detail->menu->nama_menu }}</div>
                                                <small class="text-muted">Menu Item</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-end">
                                        <span class="badge bg-light text-dark px-3 py-2">
                                            Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="quantity-badge">{{ $detail->jumlah }}x</span>
                                    </td>
                                    <td class="py-3 text-end">
                                        <span class="fw-bold text-success">
                                            Rp {{ number_format($detail->subtotal * $detail->jumlah, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        @if($detail->catatan)
                                            <div class="note-container">
                                                <i class="fas fa-sticky-note text-warning me-2"></i>
                                                <span class="fst-italic">{{ $detail->catatan }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transfer Proof Modal -->
@if ($pesanan->bukti_transfer)
<div class="modal fade" id="transferModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 bg-brown text-white">
                <h5 class="modal-title">
                    <i class="fas fa-receipt me-2"></i>
                    Bukti Transfer - {{ $pesanan->user->nama }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 text-center">
                <img src="{{ asset('storage/' . $pesanan->bukti_transfer) }}"
                     alt="Bukti Transfer"
                     class="img-fluid w-100"
                     style="max-height: 70vh; object-fit: contain;">
            </div>
            <div class="modal-footer border-0 bg-light">
                <div class="w-100">
                    <div class="row text-start">
                        <div class="col-6">
                            <small class="text-muted">Order ID:</small><br>
                            <strong>#{{ str_pad($pesanan->id, 4, '0', STR_PAD_LEFT) }}</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Total:</small><br>
                            <strong class="text-success">Rp {{ number_format($totalBayar, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Transfer image hover effect
    const transferImage = document.querySelector('.transfer-image');
    if (transferImage) {
        transferImage.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.02)';
            this.style.transition = 'transform 0.3s ease';
            this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.15)';
        });

        transferImage.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
            this.style.boxShadow = '0 2px 10px rgba(0,0,0,0.08)';
        });
    }
});
</script>
@endpush

@push('styles')
<style>
    .btn-brown {
        background-color: #8B4513;
        border-color: #8B4513;
        color: white;
    }

    .btn-brown:hover {
        background-color: #A0522D;
        border-color: #A0522D;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(139, 69, 19, 0.3);
    }

    .bg-brown {
        background-color: #8B4513 !important;
    }

    .text-brown {
        color: #8B4513 !important;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        color: #8B4513;
        font-weight: bold;
    }

    .user-avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #8B4513, #A0522D);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .info-section {
        margin-bottom: 1.5rem;
    }

    .info-title {
        color: #333;
        margin-bottom: 1rem;
        font-weight: 600;
        border-bottom: 2px solid #f8f4f0;
        padding-bottom: 0.5rem;
    }

    .info-grid .info-item {
        margin-bottom: 1rem;
    }

    .info-grid label {
        font-weight: 600;
        color: #666;
        display: block;
        margin-bottom: 0.25rem;
        font-size: 0.9rem;
    }

    .status-badge .badge {
        font-size: 1rem;
        padding: 0.5rem 1rem;
        letter-spacing: 0.5px;
    }

    .transfer-image {
        border: 3px solid #f8f9fa;
        transition: all 0.3s ease;
    }

    .transfer-image:hover {
        border-color: #8B4513;
    }

    .payment-summary .summary-item {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .payment-summary .summary-item span:last-child {
        margin-left: auto;
    }

    .total-item {
        font-size: 1.1rem;
        padding-top: 0.5rem;
    }

    .menu-icon {
        width: 35px;
        height: 35px;
        background: #f8f4f0;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .quantity-badge {
        background: #e9ecef;
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-weight: 600;
        color: #495057;
    }

    .note-container {
        background: #fff3cd;
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
        border-left: 3px solid #ffc107;
    }

    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(139, 69, 19, 0.05);
    }

    .action-buttons .btn {
        transition: all 0.3s ease;
    }

    .action-buttons .btn:hover {
        transform: translateY(-2px);
    }
</style>
@endpush
