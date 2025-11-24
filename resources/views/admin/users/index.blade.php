@extends('layouts.app')

@section('title', 'Manajemen Users')

@section('content')
    <div class="container my-4">
        <div class="col-md-12">
            <ul class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
            </ul>
        </div>
        <!-- Header + Tombol Tambah -->
        <div class="bg-white shadow-sm p-3 rounded mb-3 d-flex justify-content-between align-items-center">
            <h1 class="h4 text-dark mb-0">Data Users</h1>

            {{-- <a href="{{ route('users.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle"></i> Tambah User
            </a> --}}
        </div>
        <h2 class="h3 mb-4">Daftar Users</h2>

        <!-- Tabel Data Users -->
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        @if ($user->id != Auth::id())
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>
                                    @if ($user->foto)
                                        <img src="{{ asset('uploads/' . $user->foto) }}" class="rounded-circle"
                                            style="width:40px; height:40px; object-fit:cover; cursor: pointer;"
                                            onclick="openViewModal({{ $user->id }})">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="fw-medium">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span
                                        class="badge 
                                @if ($user->role == 'admin') bg-primary
                                @elseif($user->role == 'petugas') bg-info
                                @else bg-secondary @endif">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group-vertical btn-group-sm" role="group">
                                        <!-- Tombol View -->
                                        <button type="button" class="btn btn-sm btn-info mb-1" 
                                                onclick="openViewModal({{ $user->id }})">
                                            <i class="bi bi-eye"></i> View
                                        </button>

                                        <!-- Tombol Edit -->
                                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-primary mb-1">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>

                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin hapus?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
    </div>

    <!-- Modal View Detail User -->
    <div id="viewUserModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="viewUserModalContent">
                    <!-- Content akan diisi oleh JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const users = @json($users);

        // Modal View Detail User
        function openViewModal(userId) {
            const user = users.find(u => u.id === userId);
            if (user) {
                const html = `
                    <div class="user-modal-content text-center">
                        <!-- Foto Profil -->
                        <div class="mb-4">
                            ${user.foto ? 
                                `<img src="{{ asset('uploads/') }}/${user.foto}" 
                                      class="rounded-circle mb-3"
                                      style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #dee2e6;">` :
                                `<div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3"
                                      style="width: 120px; height: 120px; border: 4px solid #dee2e6;">
                                    <i class="bi bi-person-fill text-muted" style="font-size: 3rem;"></i>
                                 </div>`
                            }
                        </div>

                        <!-- Informasi User -->
                        <div class="user-info">
                            <div class="info-item mb-3">
                                <label class="form-label fw-semibold text-muted mb-1">ID User</label>
                                <div class="fs-6 fw-bold text-dark">#${user.id}</div>
                            </div>

                            <div class="info-item mb-3">
                                <label class="form-label fw-semibold text-muted mb-1">Nama Lengkap</label>
                                <div class="fs-5 fw-bold text-primary">${user.name}</div>
                            </div>

                            <div class="info-item mb-3">
                                <label class="form-label fw-semibold text-muted mb-1">Email</label>
                                <div class="fs-6 text-dark">
                                    <i class="bi bi-envelope me-2"></i>${user.email}
                                </div>
                            </div>

                            <div class="info-item mb-3">
                                <label class="form-label fw-semibold text-muted mb-1">Role</label>
                                <div>
                                    <span class="badge ${getRoleBadgeClass(user.role)} fs-6">
                                        <i class="bi bi-person-badge me-1"></i>${formatRole(user.role)}
                                    </span>
                                </div>
                            </div>

                            <div class="info-item mb-3">
                                <label class="form-label fw-semibold text-muted mb-1">Status Verifikasi Email</label>
                                <div>
                                    ${user.email_verified_at ? 
                                        `<span class="badge bg-success fs-6">
                                            <i class="bi bi-check-circle me-1"></i>Terverifikasi
                                            <br><small class="fw-normal">${new Date(user.email_verified_at).toLocaleDateString('id-ID', {
                                                day: '2-digit',
                                                month: '2-digit',
                                                year: 'numeric',
                                                hour: '2-digit',
                                                minute: '2-digit'
                                            })}</small>
                                        </span>` :
                                        `<span class="badge bg-warning text-dark fs-6">
                                            <i class="bi bi-exclamation-triangle me-1"></i>Belum Terverifikasi
                                        </span>`
                                    }
                                </div>
                            </div>

                            <div class="info-item">
                                <label class="form-label fw-semibold text-muted mb-1">Tanggal Bergabung</label>
                                <div class="fs-6 text-dark">
                                    <i class="bi bi-calendar-event me-2"></i>
                                    ${user.created_at ? new Date(user.created_at).toLocaleDateString('id-ID', {
                                        day: '2-digit',
                                        month: 'long',
                                        year: 'numeric',
                                        hour: '2-digit',
                                        minute: '2-digit'
                                    }) : '-'}
                                </div>
                            </div>

                            ${user.updated_at && user.updated_at !== user.created_at ? `
                                <div class="info-item mt-3">
                                    <label class="form-label fw-semibold text-muted mb-1">Terakhir Diupdate</label>
                                    <div class="fs-6 text-dark">
                                        <i class="bi bi-arrow-clockwise me-2"></i>
                                        ${new Date(user.updated_at).toLocaleDateString('id-ID', {
                                            day: '2-digit',
                                            month: 'long',
                                            year: 'numeric',
                                            hour: '2-digit',
                                            minute: '2-digit'
                                        })}
                                    </div>
                                </div>
                            ` : ''}
                        </div>

                        <!-- Statistik (bisa ditambahkan jika ada data transaksi) -->
                        <div class="mt-4 pt-3 border-top">
                            <h6 class="fw-semibold text-muted mb-3">Statistik User</h6>
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="stat-item">
                                        <div class="stat-number text-primary fw-bold fs-4">0</div>
                                        <div class="stat-label text-muted small">Total Transaksi</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stat-item">
                                        <div class="stat-number text-success fw-bold fs-4">0</div>
                                        <div class="stat-label text-muted small">Transaksi Aktif</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                document.getElementById('viewUserModalContent').innerHTML = html;
                new bootstrap.Modal(document.getElementById('viewUserModal')).show();
            }
        }

        // Helper functions
        function getRoleBadgeClass(role) {
            const roleClasses = {
                'admin': 'bg-primary',
                'petugas': 'bg-info',
                'penyewa': 'bg-secondary'
            };
            return roleClasses[role] || 'bg-secondary';
        }

        function formatRole(role) {
            return role.charAt(0).toUpperCase() + role.slice(1);
        }

        // Klik pada foto di tabel juga membuka modal
        document.addEventListener('DOMContentLoaded', function() {
            const fotoElements = document.querySelectorAll('img[onclick*="openViewModal"]');
            fotoElements.forEach(img => {
                img.style.cursor = 'pointer';
            });
        });
    </script>

    <style>
        .user-modal-content .info-item {
            text-align: left;
            padding: 0.5rem 0;
        }

        .user-modal-content .stat-item {
            padding: 1rem;
        }

        .user-modal-content .stat-number {
            font-size: 1.5rem;
            margin-bottom: 0.25rem;
        }

        .user-modal-content .stat-label {
            font-size: 0.875rem;
        }

        .btn-group-vertical .btn {
            margin-bottom: 0.25rem;
            width: 100%;
        }

        .btn-group-vertical .btn:last-child {
            margin-bottom: 0;
        }

        /* Hover effects */
        .user-modal-content img:hover {
            transform: scale(1.05);
            transition: transform 0.2s ease;
        }

        /* Modal styling */
        .modal-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        .modal-title {
            color: #2c3e50;
            font-weight: 600;
        }

        /* Responsive design */
        @media (max-width: 576px) {
            .user-modal-content .info-item {
                text-align: center;
            }
            
            .btn-group-vertical {
                width: 100%;
            }
        }
    </style>
@endsection