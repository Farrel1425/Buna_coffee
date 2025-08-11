@extends('layouts.pemilik')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, var(--primary-brown, #8B4513) 0%, var(--secondary-brown, #A0522D) 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(139, 69, 19, 0.3);
    }

    .page-header h2 {
        margin: 0;
        font-weight: 700;
        font-size: 2.2rem;
        display: flex;
        align-items: center;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .page-header h2 i {
        margin-right: 1rem;
        font-size: 2rem;
    }

    .page-header .subtitle {
        opacity: 0.9;
        font-size: 1rem;
        margin-top: 0.5rem;
    }

    .admin-badge {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-weight: 600;
        font-size: 0.9rem;
        margin-left: 0.5rem;
    }

    .form-container {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 5px 20px rgba(139, 69, 19, 0.1);
        border: 1px solid rgba(139, 69, 19, 0.1);
        margin-bottom: 2rem;
    }

    .form-section {
        margin-bottom: 2rem;
    }

    .form-section-title {
        color: var(--primary-brown, #8B4513);
        font-weight: 700;
        font-size: 1.2rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        border-bottom: 2px solid rgba(139, 69, 19, 0.1);
        padding-bottom: 0.5rem;
    }

    .form-section-title i {
        margin-right: 0.5rem;
        color: var(--secondary-brown, #A0522D);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        font-weight: 600;
        color: var(--dark-brown, #654321);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        font-size: 0.95rem;
    }

    .form-label i {
        margin-right: 0.5rem;
        color: var(--primary-brown, #8B4513);
        width: 16px;
    }

    .form-control {
        border: 2px solid rgba(139, 69, 19, 0.2);
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background-color: #fff;
        color: var(--dark-brown, #654321);
    }

    .form-control:focus {
        border-color: var(--primary-brown, #8B4513);
        box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25);
        outline: none;
    }

    .form-control:hover {
        border-color: var(--secondary-brown, #A0522D);
    }

    .current-info {
        background: rgba(139, 69, 19, 0.05);
        border: 1px solid rgba(139, 69, 19, 0.2);
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }

    .current-info h5 {
        color: var(--primary-brown, #8B4513);
        font-weight: 700;
        margin-bottom: 0.8rem;
        display: flex;
        align-items: center;
    }

    .current-info h5 i {
        margin-right: 0.5rem;
    }

    .current-detail {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid rgba(139, 69, 19, 0.1);
    }

    .current-detail:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: var(--dark-brown, #654321);
        display: flex;
        align-items: center;
    }

    .detail-label i {
        margin-right: 0.5rem;
        color: var(--primary-brown, #8B4513);
        width: 16px;
    }

    .detail-value {
        color: #666;
        font-weight: 500;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        justify-content: flex-start;
        padding-top: 1rem;
        border-top: 2px solid rgba(139, 69, 19, 0.1);
        margin-top: 2rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-brown, #8B4513) 0%, var(--secondary-brown, #A0522D) 100%);
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(139, 69, 19, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        cursor: pointer;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(139, 69, 19, 0.4);
        color: white;
    }

    .btn-primary i {
        margin-right: 0.5rem;
    }

    .btn-secondary {
        background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(108, 117, 125, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
        color: white;
    }

    .btn-secondary i {
        margin-right: 0.5rem;
    }

    .password-note {
        background: rgba(255, 193, 7, 0.1);
        border: 1px solid rgba(255, 193, 7, 0.3);
        border-radius: 10px;
        padding: 1rem;
        margin-top: 0.5rem;
    }

    .password-note small {
        color: #856404;
        display: block;
        margin-bottom: 0.3rem;
    }

    .password-note small:last-child {
        margin-bottom: 0;
    }

    .password-note i {
        color: #ffc107;
        margin-right: 0.3rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-header h2 {
            font-size: 1.8rem;
        }

        .form-container {
            padding: 1.5rem;
        }

        .current-detail {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.3rem;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-primary, .btn-secondary {
            text-align: center;
            justify-content: center;
        }
    }
</style>

<div class="page-header">
    <h2>
        <i class="fas fa-user-edit"></i>
        Edit Admin
        <span class="admin-badge">{{ $admin->username }}</span>
    </h2>
    <p class="subtitle mb-0">Ubah informasi administrator sistem</p>
</div>

<div class="form-container">
       <form action="{{ route('pemilik.admin.update', $admin->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Informasi Personal -->
        <div class="form-section">
            <div class="form-section-title">
                <i class="fas fa-user"></i>
                Edit Informasi Personal
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-user"></i>
                    Nama Lengkap
                </label>
                <input type="text" name="nama" class="form-control" value="{{ $admin->nama }}" required placeholder="Masukkan nama lengkap admin">
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-map-marker-alt"></i>
                    Alamat
                </label>
                <input type="text" name="alamat" class="form-control" value="{{ $admin->alamat }}" required placeholder="Masukkan alamat lengkap">
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-phone"></i>
                    No HP
                </label>
                <input type="text" name="no_hp" class="form-control" value="{{ $admin->no_hp }}" required placeholder="Masukkan nomor handphone">
            </div>
        </div>

        <!-- Informasi Akun -->
        <div class="form-section">
            <div class="form-section-title">
                <i class="fas fa-key"></i>
                Edit Informasi Akun
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-id-card"></i>
                    Username
                </label>
                <input type="text" name="username" class="form-control" value="{{ $admin->username }}" required placeholder="Masukkan username untuk login">
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-lock"></i>
                    Password Baru (Opsional)
                </label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password baru atau kosongkan jika tidak ingin diubah">

                <div class="password-note">
                    <small><i class="fas fa-exclamation-triangle"></i>Kosongkan field ini jika tidak ingin mengubah password</small>
                    <small><i class="fas fa-info-circle"></i>Password baru minimal 8 karakter jika diisi</small>
                </div>
            </div>
        </div>

        <div class="action-buttons">
            <button type="submit" class="btn-primary">
                <i class="fas fa-save"></i>
                Update Admin
            </button>
            <a href="{{ route('pemilik.admin.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
