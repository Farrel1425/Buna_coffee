@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0 fw-bold text-dark">
                <i class="fas fa-shopping-cart text-brown me-2"></i>
                Kelola Pesanan
            </h2>
            <p class="text-muted mb-0 mt-1">Pantau dan kelola pesanan pelanggan</p>
        </div>
        <div class="d-flex gap-2">
            <div class="dropdown">
                <button class="btn btn-outline-brown dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-filter me-2"></i>Filter Status
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" data-filter="all">Semua Status</a></li>
                    <li><a class="dropdown-item" href="#" data-filter="pending">Pending</a></li>
                    <li><a class="dropdown-item" href="#" data-filter="diproses">Diproses</a></li>
                    <li><a class="dropdown-item" href="#" data-filter="selesai">Selesai</a></li>
                    <li><a class="dropdown-item" href="#" data-filter="dibatalkan">Dibatalkan</a></li>
                </ul>
            </div>
            <button class="btn btn-brown" onclick="refreshData()">
                <i class="fas fa-sync-alt me-2"></i>Refresh
            </button>
        </div>
    </div>
</div>

<div class="content-body">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($pesanans->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="pesananTable">
                <thead class="table-brown">
                    <tr>
                        <th class="border-0 fw-bold">
                            <i class="fas fa-user me-2"></i>Pembeli
                        </th>
                        <th class="border-0 fw-bold">
                            <i class="fas fa-money-bill-wave me-2"></i>Total
                        </th>
                        <th class="border-0 fw-bold">
                            <i class="fas fa-info-circle me-2"></i>Status
                        </th>
                        <th class="border-0 fw-bold">
                            <i class="fas fa-credit-card me-2"></i>Metode
                        </th>
                        <th class="border-0 fw-bold text-center">
                            <i class="fas fa-receipt me-2"></i>Bukti Transfer
                        </th>
                        <th class="border-0 fw-bold text-center">
                            <i class="fas fa-cogs me-2"></i>Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanans as $pesanan)
                    <tr class="border-bottom pesanan-row" data-status="{{ strtolower($pesanan->status) }}">
                        <td class="py-3">
                            <div class="d-flex align-items-center">
                                <div class="user-avatar me-3">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">{{ $pesanan->user->nama }}</div>
                                    <small class="text-muted">ID: #{{ str_pad($pesanan->id, 4, '0', STR_PAD_LEFT) }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="py-3">
                            <span class="badge bg-success fs-6 px-3 py-2">
                                Rp {{ number_format($pesanan->total, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="py-3">
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-warning text-dark',
                                    'diproses' => 'bg-info text-white',
                                    'selesai' => 'bg-success text-white',
                                    'dibatalkan' => 'bg-danger text-white'
                                ];
                                $statusClass = $statusClasses[$pesanan->status] ?? 'bg-secondary text-white';
                            @endphp
                            <span class="badge {{ $statusClass }} px-3 py-2 text-uppercase fw-bold">
                                <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i>
                                {{ ucfirst($pesanan->status) }}
                            </span>
                        </td>
                        <td class="py-3">
                            <div class="d-flex align-items-center">
                                @if($pesanan->metode === 'transfer')
                                    <i class="fas fa-university text-primary me-2"></i>
                                @else
                                    <i class="fas fa-money-bill text-success me-2"></i>
                                @endif
                                <span class="text-capitalize">{{ $pesanan->metode }}</span>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            @if($pesanan->bukti_transfer)
                                <button class="btn btn-outline-info btn-sm px-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalBukti{{ $pesanan->id }}"
                                        data-bs-toggle="tooltip"
                                        title="Lihat Bukti Transfer">
                                    <i class="fas fa-image me-1"></i>
                                    Lihat
                                </button>
                            @else
                                <span class="badge bg-light text-muted px-3 py-2">
                                    <i class="fas fa-minus me-1"></i>
                                    Tidak Ada
                                </span>
                            @endif
                        </td>
                        <td class="py-3 text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.pesanan.show', $pesanan->id) }}"
                                   class="btn btn-outline-primary btn-sm px-3"
                                   data-bs-toggle="tooltip"
                                   title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.pesanan.destroy', $pesanan->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus pesanan dari {{ $pesanan->user->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm px-3"
                                            type="submit"
                                            data-bs-toggle="tooltip"
                                            title="Hapus Pesanan">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Modal untuk Bukti Transfer -->
                    @if($pesanan->bukti_transfer)
                    <div class="modal fade" id="modalBukti{{ $pesanan->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header border-0 bg-brown text-white">
                                    <h5 class="modal-title">
                                        <i class="fas fa-receipt me-2"></i>
                                        Bukti Transfer - {{ $pesanan->user->nama }}
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <div class="text-center p-3">
                                        <img src="{{ asset('storage/' . $pesanan->bukti_transfer) }}"
                                             alt="Bukti Transfer"
                                             class="img-fluid rounded shadow-sm"
                                             style="max-height: 500px; cursor: zoom-in;"
                                             onclick="openImageFullscreen(this.src)">
                                    </div>
                                </div>
                                <div class="modal-footer border-0 bg-light">
                                    <div class="text-start w-100">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Pesanan ID:</strong> #{{ str_pad($pesanan->id, 4, '0', STR_PAD_LEFT) }}</p>
                                                <p class="mb-1"><strong>Pembeli:</strong> {{ $pesanan->user->nama }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Total:</strong> Rp {{ number_format($pesanan->total, 0, ',', '.') }}</p>
                                                <p class="mb-1"><strong>Status:</strong> {{ ucfirst($pesanan->status) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-shopping-cart" style="font-size: 4rem; color: #ddd;"></i>
            </div>
            <h4 class="text-muted mb-3">Belum Ada Pesanan</h4>
            <p class="text-muted mb-4">Pesanan dari pelanggan akan muncul di sini</p>
        </div>
    @endif
</div>

<!-- Fullscreen Image Modal -->
<div class="modal fade" id="fullscreenImageModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white">Bukti Transfer - Preview</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body d-flex align-items-center justify-content-center p-0">
                <img id="fullscreenImage" class="img-fluid" style="max-height: 90vh;">
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Filter functionality
    const filterButtons = document.querySelectorAll('[data-filter]');
    const pesananRows = document.querySelectorAll('.pesanan-row');

    filterButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const filter = this.getAttribute('data-filter');

            pesananRows.forEach(row => {
                const status = row.getAttribute('data-status');
                if (filter === 'all' || status === filter) {
                    row.style.display = '';
                    row.style.animation = 'fadeIn 0.3s ease-in';
                } else {
                    row.style.display = 'none';
                }
            });

            // Update active filter button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
        });
    });
});

function refreshData() {
    const refreshBtn = event.target.closest('button');
    const originalHTML = refreshBtn.innerHTML;

    refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Refreshing...';
    refreshBtn.disabled = true;

    setTimeout(() => {
        location.reload();
    }, 1000);
}

function openImageFullscreen(imageSrc) {
    const fullscreenImage = document.getElementById('fullscreenImage');
    fullscreenImage.src = imageSrc;
    const fullscreenModal = new bootstrap.Modal(document.getElementById('fullscreenImageModal'));
    fullscreenModal.show();
}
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

    .btn-outline-brown {
        color: #8B4513;
        border-color: #8B4513;
    }

    .btn-outline-brown:hover {
        background-color: #8B4513;
        border-color: #8B4513;
        color: white;
    }

    .table-brown {
        background-color: #f8f4f0;
        color: #8B4513;
    }

    .text-brown {
        color: #8B4513 !important;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(139, 69, 19, 0.05);
    }

    .stat-card {
        padding: 1.5rem;
        border-radius: 12px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        transform: translate(30px, -30px);
    }

    .stat-icon {
        position: absolute;
        top: 1rem;
        right: 1rem;
        font-size: 2rem;
        opacity: 0.3;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        margin: 0;
        line-height: 1;
    }

    .stat-label {
        margin: 0.5rem 0 0 0;
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #8B4513, #A0522D);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
    }

    .btn-group .btn {
        transition: all 0.3s ease;
    }

    .btn-group .btn:hover {
        transform: translateY(-2px);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .dropdown-item:hover {
        background-color: rgba(139, 69, 19, 0.1);
        color: #8B4513;
    }

    .modal-content {
        border-radius: 15px;
    }

    .badge {
        font-size: 0.8rem !important;
        letter-spacing: 0.5px;
    }
</style>
@endpush
