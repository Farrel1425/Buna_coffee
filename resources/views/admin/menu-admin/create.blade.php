@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0 fw-bold text-dark">
                <i class="fas fa-plus-circle text-brown me-2"></i>
                Tambah Menu Baru
            </h2>
            <p class="text-muted mb-0 mt-1">Tambahkan menu makanan dan minuman baru</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.menu-admin.index') }}" class="text-brown text-decoration-none">
                        <i class="fas fa-utensils me-1"></i>Menu
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Baru</li>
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
                <div class="card-header bg-brown text-white d-flex align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Form Menu Baru
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.menu-admin.store') }}" method="POST" enctype="multipart/form-data" id="menuForm">
                        @csrf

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
                                       value="{{ old('nama_menu') }}"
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
                                      required>{{ old('deskripsi') }}</textarea>
                            <div class="form-text">
                                <span id="charCount">0</span> karakter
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
                                       value="{{ old('harga') }}"
                                       placeholder="0"
                                       min="1000"
                                       step="500"
                                       required>
                            </div>
                            <div class="form-text">Minimum Rp 1.000, kelipatan Rp 500</div>
                            <div id="hargaPreview" class="mt-2"></div>
                        </div>

                        <!-- Upload Gambar -->
                        <div class="mb-4">
                            <label for="gambar" class="form-label fw-semibold">
                                <i class="fas fa-image text-brown me-2"></i>
                                Gambar Menu <span class="text-danger">*</span>
                            </label>
                            <div class="upload-area border-2 border-dashed border-muted rounded p-4 text-center" id="uploadArea">
                                <div id="uploadPlaceholder">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Klik untuk upload gambar</h5>
                                    <p class="text-muted mb-0">atau drag & drop file gambar di sini</p>
                                    <small class="text-muted">JPG, PNG, JPEG (Max: 2MB)</small>
                                </div>
                                <div id="imagePreview" style="display: none;">
                                    <img id="previewImg" class="img-thumbnail mb-3" style="max-width: 200px; max-height: 200px;">
                                    <div>
                                        <button type="button" class="btn btn-outline-danger btn-sm" id="removeImage">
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
                                Simpan Menu
                            </button>
                            <a href="{{ route('admin.menu-admin.index') }}" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-arrow-left me-2"></i>
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('gambar');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    const removeImageBtn = document.getElementById('removeImage');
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

    // Remove image handler
    removeImageBtn.addEventListener('click', function() {
        fileInput.value = '';
        uploadPlaceholder.style.display = 'block';
        imagePreview.style.display = 'none';
    });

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
    document.getElementById('menuForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
        submitBtn.disabled = true;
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
</style>
@endpush
