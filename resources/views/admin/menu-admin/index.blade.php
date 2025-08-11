@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0 fw-bold text-dark">
                <i class="fas fa-utensils text-brown me-2"></i>
                Daftar Menu
            </h2>
            <p class="text-muted mb-0 mt-1">Kelola menu makanan dan minuman</p>
        </div>
        <a href="{{ route('admin.menu-admin.create') }}" class="btn btn-brown btn-lg shadow-sm">
            <i class="fas fa-plus me-2"></i>
            Tambah Menu
        </a>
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

    @if($menus->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-brown">
                    <tr>
                        <th class="border-0 fw-bold">
                            <i class="fas fa-utensils me-2"></i>Nama Menu
                        </th>
                        <th class="border-0 fw-bold">
                            <i class="fas fa-align-left me-2"></i>Deskripsi
                        </th>
                        <th class="border-0 fw-bold">
                            <i class="fas fa-money-bill-wave me-2"></i>Harga
                        </th>
                        <th class="border-0 fw-bold text-center">
                            <i class="fas fa-image me-2"></i>Gambar
                        </th>
                        <th class="border-0 fw-bold text-center">
                            <i class="fas fa-cogs me-2"></i>Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menus as $menu)
                    <tr class="border-bottom">
                        <td class="py-3">
                            <div class="fw-semibold text-dark">{{ $menu->nama_menu }}</div>
                        </td>
                        <td class="py-3">
                            <div class="text-muted" style="max-width: 300px; word-wrap: break-word;">
                                {{ Str::limit($menu->deskripsi, 80, '...') }}
                            </div>
                        </td>
                        <td class="py-3">
                            <span class="badge bg-success fs-6 px-3 py-2">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <div class="position-relative d-inline-block">
                                <img src="{{ asset('storage/' . $menu->gambar) }}"
                                     alt="Gambar {{ $menu->nama_menu }}"
                                     class="rounded shadow-sm menu-image"
                                     style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;"
                                     data-bs-toggle="modal"
                                     data-bs-target="#imageModal{{ $menu->id }}">
                                <div class="image-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center rounded"
                                     style="background: rgba(0,0,0,0.5); opacity: 0; transition: opacity 0.3s;">
                                    <i class="fas fa-search-plus text-white"></i>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.menu-admin.edit', $menu->id) }}"
                                   class="btn btn-outline-warning btn-sm px-3"
                                   data-bs-toggle="tooltip"
                                   title="Edit Menu">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.menu-admin.destroy', $menu->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus menu {{ $menu->nama_menu }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm px-3"
                                            type="submit"
                                            data-bs-toggle="tooltip"
                                            title="Hapus Menu">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Modal untuk preview gambar -->
                    <div class="modal fade" id="imageModal{{ $menu->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header border-0">
                                    <h5 class="modal-title">{{ $menu->nama_menu }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <img src="{{ asset('storage/' . $menu->gambar) }}"
                                         alt="Gambar {{ $menu->nama_menu }}"
                                         class="w-100"
                                         style="max-height: 400px; object-fit: cover;">
                                </div>
                                <div class="modal-footer border-0 bg-light">
                                    <div class="text-start w-100">
                                        <p class="mb-1"><strong>Deskripsi:</strong></p>
                                        <p class="text-muted mb-0">{{ $menu->deskripsi }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-utensils" style="font-size: 4rem; color: #ddd;"></i>
            </div>
            <h4 class="text-muted mb-3">Belum Ada Menu</h4>
            <p class="text-muted mb-4">Mulai tambahkan menu makanan dan minuman untuk restoran Anda</p>
            <a href="{{ route('admin.menu-admin.create') }}" class="btn btn-brown btn-lg">
                <i class="fas fa-plus me-2"></i>
                Tambah Menu Pertama
            </a>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });

    // Image hover effect
    document.addEventListener('DOMContentLoaded', function() {
        const menuImages = document.querySelectorAll('.menu-image');
        menuImages.forEach(img => {
            const overlay = img.nextElementSibling;

            img.addEventListener('mouseenter', function() {
                overlay.style.opacity = '1';
            });

            img.addEventListener('mouseleave', function() {
                overlay.style.opacity = '0';
            });
        });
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

    .table-brown {
        background-color: #f8f4f0;
        color: #8B4513;
    }

    .text-brown {
        color: #8B4513 !important;
    }

    .menu-image {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .menu-image:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .table-hover tbody tr:hover {
        background-color: rgba(139, 69, 19, 0.05);
    }

    .alert-success {
        background-color: #d4edda;
        border-color: #c3e6cb;
        color: #155724;
    }

    .btn-group .btn {
        transition: all 0.3s ease;
    }

    .btn-group .btn:hover {
        transform: translateY(-2px);
    }
</style>
@endpush
