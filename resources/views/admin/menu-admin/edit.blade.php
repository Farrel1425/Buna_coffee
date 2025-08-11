@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0 fw-bold text-dark">
                <i class="fas fa-edit text-brown me-2"></i>
                Edit Menu
            </h2>
            <p class="text-muted mb-0 mt-1">Perbarui informasi menu "{{ $menu->nama_menu }}"</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.menu-admin.index') }}" class="text-brown text-decoration-none">
                        <i class="fas fa-utensils me-1"></i>Menu
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>
</div>

<div class="content-body">
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-start">
                <i class="fas fa-exclamation-circle me-2 mt-1"></i>
                <div>
                    <strong>Oops! Ada beberapa kesalahan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-brown text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Form Edit Menu
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.menu-admin.update', $menu->id) }}" method="POST" enctype="multipart/form-data" id="menuEditForm">
                        @csrf
                        @method('PUT')

                        <!-- Nama Menu -->
                        <div class="mb-4">
                            <label for="nama_menu" class="form-label fw-semibold">
                                <i class="fas fa-utensils text-brown me-2"></i>
                                Nama Menu <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-signature text-muted"></i>
                                </span>
                                <input type="text"
                                       name="nama_menu"
                                       id="nama_menu"
                                       class="form-control border-start-0 ps-0"
                                       value="{{ old('nama_menu', $menu->nama_menu) }}"
                                       placeholder="Masukkan nama menu..."
                                       required>
                            </div>
                            <div class="form-text">Contoh: Nasi Goreng Spesial, Es Teh Manis</div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-4">
                            <label for="deskripsi" class="form-label fw-semibold">
                                <i class="fas fa-align-left text-brown me-2"></i>
                                Deskripsi <span class="text-danger">*</span>
                            </label>
                            <textarea name="deskripsi"
                                      id="deskripsi"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Deskripsikan menu Anda dengan menarik..."
                                      required>{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                            <div class="form-text">
                                <span id="charCount">{{ strlen($menu->deskripsi) }}</span> karakter
                            </div>
                        </div>

                        <!-- Harga -->
                        <div class="mb-4">
                            <label for="harga" class="form-label fw-semibold">
                                <i class="fas fa-money-bill-wave text-brown me-2"></i>
                                Harga <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white fw-bold">
                                    Rp
                                </span>
                                <input type="number"
                                       name="harga"
                                       id="harga"
                                       class="form-control"
                                       value="{{ old('harga', $menu->harga) }}"
                                       placeholder="0"
                                       min="1000"
                                       step="500"
                                       required>
                            </div>
                            <div class="form-text">Minimum Rp 1.000, kelipatan Rp 500</div>
                            <div id="hargaPreview" class="mt-2">
                                @if($menu->harga)
                                <div class="badge bg-success fs-6 px-3 py-2">
                                    <i class="fas fa-money-bill-wave me-1"></i>
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Upload Gambar -->
                        <div class="mb-4">
                            <label for="gambar" class="form-label fw-semibold">
                                <i class="fas fa-image text-brown me-2"></i>
                                Gambar Menu <span class="text-muted">(Opsional)</span>
                            </label>

                            <!-- Current Image Display -->
                            @if ($menu->gambar)
                            <div class="current-image-section mb-3">
                                <div class="card border-0 bg-light">
                                    <div class="card-body p-3">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <img src="{{ asset('storage/' . $menu->gambar) }}"
                                                     alt="Gambar {{ $menu->nama_menu }}"
                                                     class="rounded shadow-sm current-menu-image"
                                                     style="width: 100px; height: 100px; object-fit: cover; cursor: pointer;"
                                                     data-bs-toggle="modal"
                                                     data-bs-target="#currentImageModal">
                                            </div>
                                            <div class="col">
                                                <h6 class="mb-1 text-dark">Gambar Saat Ini</h6>
                                                <p class="text-muted mb-2 small">Klik gambar untuk melihat ukuran penuh</p>
                                                <button type="button" class="btn btn-outline-danger btn-sm" id="removeCurrentImage">
                                                    <i class="fas fa-trash me-1"></i>Hapus Gambar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Upload Area -->
                            <div class="upload-area border-2 border-dashed border-muted rounded p-4 text-center" id="uploadArea">
                                <div id="uploadPlaceholder">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">
                                        {{ $menu->gambar ? 'Klik untuk mengganti gambar' : 'Klik untuk upload gambar' }}
                                    </h5>
                                    <p class="text-muted mb-0">atau drag & drop file gambar di sini</p>
                                    <small class="text-muted">JPG, PNG, JPEG (Max: 2MB)</small>
                                </div>
                                <div id="imagePreview" style="display: none;">
                                    <img id="previewImg" class="img-thumbnail mb-3" style="max-width: 200px; max-height: 200px;">
                                    <div>
                                        <button type="button" class="btn btn-outline-danger btn-sm" id="removeNewImage">
                                            <i class="fas fa-trash me-1"></i>Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <input type="file"
                                   name="gambar"
                                   id="gambar"
                                   class="form-control d-none"
                                   accept="image/jpeg,image/png,image/jpg">
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-3 pt-3 border-top">
                            <button type="submit" class="btn btn-brown btn-lg flex-grow-1" id="submitBtn">
                                <i class="fas fa-save me-2"></i>
                                Update Menu
                            </button>
                            <a href="{{ route('admin.menu-admin.index') }}" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-arrow-left me-2"></i>
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Current Image Preview -->
@if ($menu->gambar)
<div class="modal fade" id="currentImageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title">{{ $menu->nama_menu }} - Gambar Saat Ini</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <img src="{{ asset('storage/' . $menu->gambar) }}"
                     alt="Gambar {{ $menu->nama_menu }}"
                     class="w-100"
                     style="max-height: 500px; object-fit: contain;">
            </div>
            <div class="modal-footer border-0 bg-light">
                <div class="text-start w-100">
                    <p class="mb-1"><strong>Nama Menu:</strong> {{ $menu->nama_menu }}</p>
                    <p class="mb-1"><strong>Harga:</strong> Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                    <p class="text-muted mb-0"><strong>Deskripsi:</strong> {{ $menu->deskripsi }}</p>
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
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('gambar');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    const removeNewImageBtn = document.getElementById('removeNewImage');
    const removeCurrentImageBtn = document.getElementById('removeCurrentImage');
    const deskripsiTextarea = document.getElementById('deskripsi');
    const charCount = document.getElementById('charCount');
    const hargaInput = document.getElementById('harga');
    const hargaPreview = document.getElementById('hargaPreview');

    // Character counter for description
    deskripsiTextarea.addEventListener('input', function() {
        charCount.textContent = this.value.length;
    });

    // Price formatter
    hargaInput.addEventListener('input', function() {
        const value = parseInt(this.value);
        if (value && value >= 1000) {
            hargaPreview.innerHTML = `
                <div class="badge bg-success fs-6 px-3 py-2">
                    <i class="fas fa-money-bill-wave me-1"></i>
                    Rp ${new Intl.NumberFormat('id-ID').format(value)}
                </div>
            `;
        } else {
            hargaPreview.innerHTML = '';
        }
    });

    // Upload area click handler
    uploadArea.addEventListener('click', function() {
        fileInput.click();
    });

    // Drag and drop handlers
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('border-primary', 'bg-light');
    });

    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.classList.remove('border-primary', 'bg-light');
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('border-primary', 'bg-light');

        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFileSelect(files[0]);
        }
    });

    // File input change handler
    fileInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            handleFileSelect(e.target.files[0]);
        }
    });

    // Remove new image handler
    removeNewImageBtn.addEventListener('click', function() {
        fileInput.value = '';
        uploadPlaceholder.style.display = 'block';
        imagePreview.style.display = 'none';
    });

    // Remove current image handler
    if (removeCurrentImageBtn) {
        removeCurrentImageBtn.addEventListener('click', function() {
            if (confirm('Yakin ingin menghapus gambar saat ini?')) {
                document.querySelector('.current-image-section').style.display = 'none';
                // Add hidden input to indicate image removal
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'remove_image';
                hiddenInput.value = '1';
                document.getElementById('menuEditForm').appendChild(hiddenInput);
            }
        });
    }

    // Handle file selection
    function handleFileSelect(file) {
        // Validate file type
        if (!file.type.match('image.*')) {
            alert('Hanya file gambar yang diperbolehkan!');
            return;
        }

        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file maksimal 2MB!');
            return;
        }

        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            uploadPlaceholder.style.display = 'none';
            imagePreview.style.display = 'block';
        };
        reader.readAsDataURL(file);

        // Set file to input
        const dt = new DataTransfer();
        dt.items.add(file);
        fileInput.files = dt.files;
    }

    // Form validation
    document.getElementById('menuEditForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memperbarui...';
        submitBtn.disabled = true;
    });

    // Initialize current image hover effect
    const currentImage = document.querySelector('.current-menu-image');
    if (currentImage) {
        currentImage.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
            this.style.transition = 'transform 0.3s ease';
        });

        currentImage.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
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

    .input-group-text {
        transition: all 0.3s ease;
    }

    .form-control:focus + .input-group-text,
    .input-group-text:has(+ .form-control:focus) {
        border-color: #8B4513;
        box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25);
    }

    .upload-area {
        cursor: pointer;
        transition: all 0.3s ease;
        min-height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .upload-area:hover {
        border-color: #8B4513 !important;
        background-color: rgba(139, 69, 19, 0.05);
    }

    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
    }

    .form-control:focus {
        border-color: #8B4513;
        box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25);
    }

    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        color: #8B4513;
        font-weight: bold;
    }

    .current-image-section {
        transition: all 0.3s ease;
    }

    .current-menu-image {
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .current-menu-image:hover {
        border-color: #8B4513;
        box-shadow: 0 4px 12px rgba(139, 69, 19, 0.3);
    }
</style>
@endpush
