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

    .action-bar {
        background: white;
        padding: 1.5rem;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(139, 69, 19, 0.1);
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid rgba(139, 69, 19, 0.1);
    }

    .btn-add-admin {
        background: linear-gradient(135deg, var(--primary-brown, #8B4513) 0%, var(--secondary-brown, #A0522D) 100%);
        border: none;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(139, 69, 19, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-add-admin:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(139, 69, 19, 0.4);
        color: white;
    }

    .btn-add-admin i {
        margin-right: 0.5rem;
    }

    .admin-count {
        color: var(--dark-brown, #654321);
        font-weight: 600;
        font-size: 1rem;
    }

    .table-container {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(139, 69, 19, 0.1);
        border: 1px solid rgba(139, 69, 19, 0.1);
    }

    .table {
        margin: 0;
        border-radius: 0;
    }

    .table thead th {
        background: linear-gradient(135deg, var(--light-brown, #DEB887) 0%, var(--cream, #F5F5DC) 100%);
        color: var(--dark-brown, #654321);
        font-weight: 700;
        padding: 1.2rem 1rem;
        border: none;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
    }

    .table tbody td {
        padding: 1rem;
        border-bottom: 1px solid rgba(139, 69, 19, 0.1);
        vertical-align: middle;
        color: var(--dark-brown, #654321);
    }

    .table tbody tr {
        transition: all 0.3s ease;
    }

    .table tbody tr:hover {
        background-color: rgba(139, 69, 19, 0.05);
        transform: scale(1.01);
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .admin-info {
        display: flex;
        flex-direction: column;
    }

    .admin-name {
        font-weight: 600;
        color: var(--primary-brown, #8B4513);
        font-size: 1.1rem;
        margin-bottom: 0.2rem;
    }

    .admin-detail {
        font-size: 0.9rem;
        color: #666;
    }

    .contact-info {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .contact-item {
        display: flex;
        align-items: center;
        font-size: 0.9rem;
        color: #666;
    }

    .contact-item i {
        margin-right: 0.5rem;
        color: var(--primary-brown, #8B4513);
        width: 16px;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
    }

    .btn-edit {
        background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
        border: none;
        color: #333;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-edit:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 10px rgba(255, 193, 7, 0.4);
        color: #333;
    }

    .btn-delete {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        border: none;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-delete:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 10px rgba(220, 53, 69, 0.4);
    }

    .btn-edit i, .btn-delete i {
        margin-right: 0.3rem;
        font-size: 0.8rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #666;
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--light-brown, #DEB887);
        margin-bottom: 1rem;
    }

    .empty-state h4 {
        color: var(--dark-brown, #654321);
        margin-bottom: 0.5rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-header h2 {
            font-size: 1.8rem;
        }

        .action-bar {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }

        .table-container {
            overflow-x: auto;
        }

        .table {
            min-width: 600px;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="page-header">
    <h2>
        <i class="fas fa-users-cog"></i>
        Kelola Admin
    </h2>
    <p class="subtitle mb-0">Kelola akun administrator sistem</p>
</div>

<div class="action-bar">
    <div class="admin-count">
        <i class="fas fa-users me-2"></i>
        Total Admin: <strong>{{ $admins->count() }}</strong>
    </div>
    <a href="{{ route('pemilik.admin.create') }}" class="btn-add-admin">
        <i class="fas fa-plus"></i>
        Tambah Admin Baru
    </a>
</div>

<div class="table-container">
    @if($admins->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th><i class="fas fa-user me-2"></i>Admin</th>
                    <th><i class="fas fa-id-card me-2"></i>Username</th>
                    <th><i class="fas fa-map-marker-alt me-2"></i>Alamat</th>
                    <th><i class="fas fa-phone me-2"></i>Kontak</th>
                    <th><i class="fas fa-cogs me-2"></i>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($admins as $admin)
                <tr>
                    <td>
                        <div class="admin-info">
                            <div class="admin-name">{{ $admin->nama }}</div>
                        </div>
                    </td>
                    <td>
                        <span class="badge" style="background: var(--light-brown, #DEB887); color: var(--dark-brown, #654321); padding: 0.5rem 1rem; border-radius: 15px; font-weight: 600;">
                            {{ $admin->username }}
                        </span>
                    </td>
                    <td>
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            {{ $admin->alamat ?? 'Tidak ada alamat' }}
                        </div>
                    </td>
                    <td>
                        <div class="contact-info">
                            <div class="contact-item">
                                <i class="fas fa-phone"></i>
                                {{ $admin->no_hp ?? 'Tidak ada nomor' }}
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('pemilik.admin.edit', $admin->id) }}" class="btn-edit">
                                <i class="fas fa-edit"></i>
                                Edit
                            </a>
                            <form action="{{ route('pemilik.admin.destroy', $admin->id) }}" method="POST" style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button class="btn-delete" onclick="return confirm('Yakin ingin hapus admin {{ $admin->nama }}?')">
                                    <i class="fas fa-trash"></i>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <i class="fas fa-users-slash"></i>
            <h4>Belum Ada Admin</h4>
            <p>Tambahkan admin pertama untuk memulai mengelola sistem</p>
        </div>
    @endif
</div>
@endsection
