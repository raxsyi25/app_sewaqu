@extends('layouts.app')

@section('content')
<div class="container">
    <div class="col-md-12">
        <ul class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Laporan Pengguna</li>
        </ul>
    </div>

    <div class="bg-white shadow-sm p-3 rounded mb-3 d-flex justify-content-between align-items-center">
        <h1 class="h4 text-dark mb-0">Data Laporan Pengguna</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Penyewa</th>
                    <th>Laptop</th>
                    <th>ID Transaksi</th>
                    <th>Subjek</th>
                    <th>Pesan</th>
                    <th>Status</th>
                    <th>Balasan Admin</th>
                    <th>Foto</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reports as $r)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($r->transaction)
                            {{ $r->transaction->nama }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($r->transaction && $r->transaction->laptop)
                            {{ $r->transaction->laptop->name }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    
                    {{-- ID Transaksi --}}
                    <td>
                        @if($r->transaction_id)
                            <span class="badge bg-primary">TRX{{ str_pad($r->transaction_id, 3, '0', STR_PAD_LEFT) }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    
                    <td>{{ $r->subject }}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" 
                                data-bs-toggle="modal" 
                                data-bs-target="#viewReportModal{{ $r->id }}">
                            <i class="bi bi-eye"></i> Lihat
                        </button>
                    </td>

                    {{-- Status --}}
                    <td>
                        @if($r->status === 'Dibalas Admin')
                            <span class="badge bg-success">{{ $r->status }}</span>
                        @else
                            <span class="badge bg-warning text-dark">{{ $r->status }}</span>
                        @endif
                    </td>

                    {{-- Balasan Admin --}}
                    <td>
                        @if($r->admin_reply)
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#replyModal{{ $r->id }}">
                                <i class="bi bi-chat-text"></i> Lihat Balasan
                            </button>
                        @else
                            <span class="text-muted">Belum ada</span>
                        @endif
                    </td>

                    {{-- Foto --}}
                    <td>
                        @if($r->image)
                            <button class="btn btn-sm btn-outline-secondary" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#imageModal{{ $r->id }}">
                                <i class="bi bi-image"></i> Lihat
                            </button>
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $r->created_at->format('d M Y H:i') }}</td>

                    {{-- Aksi --}}
                    <td>
                        <div class="btn-group-vertical btn-group-sm" role="group">
                            {{-- Tombol View Detail --}}
                            <button class="btn btn-sm btn-info mb-1"
                                data-bs-toggle="modal"
                                data-bs-target="#viewReportModal{{ $r->id }}">
                                <i class="bi bi-eye"></i> View
                            </button>

                            {{-- Tombol Balas --}}
                            @if(!$r->admin_reply)
                                <button class="btn btn-sm btn-success mb-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#replyModalForm{{ $r->id }}">
                                    <i class="bi bi-envelope-fill"></i> Balas
                                </button>
                            @endif

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('admin.reports.destroy', $r->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                {{-- Modal View Detail Laporan --}}
                <div class="modal fade" id="viewReportModal{{ $r->id }}" tabindex="-1" aria-labelledby="viewReportModalLabel{{ $r->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Detail Laporan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <h6 class="fw-bold mb-3 border-bottom pb-2">Informasi Penyewa</h6>
                                        <div class="detail-item mb-3">
                                            <label class="form-label fw-semibold text-muted mb-1">Nama Penyewa</label>
                                            <div class="fs-6 fw-bold text-dark">
                                                @if($r->transaction)
                                                    {{ $r->transaction->nama }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="detail-item mb-3">
                                            <label class="form-label fw-semibold text-muted mb-1">Email</label>
                                            <div class="fs-6 text-dark">
                                                <i class="bi bi-envelope me-2"></i>
                                                @if($r->user)
                                                    {{ $r->user->email }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="detail-item">
                                            <label class="form-label fw-semibold text-muted mb-1">User ID</label>
                                            <div class="fs-6 text-dark">
                                                <span class="badge bg-secondary">{{ $r->user_id }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <h6 class="fw-bold mb-3 border-bottom pb-2">Informasi Transaksi</h6>
                                        <div class="detail-item mb-3">
                                            <label class="form-label fw-semibold text-muted mb-1">ID Transaksi</label>
                                            <div class="fs-6">
                                                @if($r->transaction_id)
                                                    <span class="badge bg-primary">TRX{{ str_pad($r->transaction_id, 3, '0', STR_PAD_LEFT) }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="detail-item mb-3">
                                            <label class="form-label fw-semibold text-muted mb-1">Laptop</label>
                                            <div class="fs-6 fw-bold text-dark">
                                                @if($r->transaction && $r->transaction->laptop)
                                                    {{ $r->transaction->laptop->name }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="detail-item">
                                            <label class="form-label fw-semibold text-muted mb-1">Status Laporan</label>
                                            <div>
                                                @if($r->status === 'Dibalas Admin')
                                                    <span class="badge bg-success fs-6">
                                                        <i class="bi bi-check-circle me-1"></i>{{ $r->status }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning text-dark fs-6">
                                                        <i class="bi bi-clock me-1"></i>{{ $r->status }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr>

                                <div class="detail-item mb-4">
                                    <label class="form-label fw-semibold text-muted mb-2">Subjek Laporan</label>
                                    <div class="fs-5 fw-bold text-primary">{{ $r->subject }}</div>
                                </div>

                                <div class="detail-item mb-4">
                                    <label class="form-label fw-semibold text-muted mb-2">Isi Pesan</label>
                                    <div class="bg-light p-4 rounded border">
                                        <p class="mb-0" style="white-space: pre-wrap; line-height: 1.6;">{{ $r->message }}</p>
                                    </div>
                                </div>

                                {{-- Foto Laporan --}}
                                @if($r->image)
                                <div class="detail-item mb-4">
                                    <label class="form-label fw-semibold text-muted mb-2">Foto Bukti</label>
                                    <div class="text-center">
                                        <img src="{{ asset('storage/' . $r->image) }}" 
                                             alt="Foto bukti laporan" 
                                             class="img-fluid rounded border"
                                             style="max-height: 300px; cursor: pointer;"
                                             onclick="openImageModal('{{ asset('storage/' . $r->image) }}')">
                                        <div class="mt-2">
                                            <a href="{{ asset('storage/' . $r->image) }}" 
                                               target="_blank" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-arrows-fullscreen me-1"></i>Buka di Tab Baru
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                {{-- Balasan Admin --}}
                                @if($r->admin_reply)
                                <div class="detail-item">
                                    <label class="form-label fw-semibold text-muted mb-2">Balasan Admin</label>
                                    <div class="bg-success bg-opacity-10 p-4 rounded border border-success">
                                        <p class="mb-0 text-dark" style="white-space: pre-wrap; line-height: 1.6;">{{ $r->admin_reply }}</p>
                                        @if($r->updated_at)
                                        <div class="mt-2 text-muted small">
                                            <i class="bi bi-clock me-1"></i>
                                            Dibalas pada: {{ $r->updated_at->format('d F Y H:i') }}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endif

                                {{-- Timestamps --}}
                                <div class="row mt-4 pt-3 border-top">
                                    <div class="col-md-6">
                                        <div class="detail-item">
                                            <label class="form-label fw-semibold text-muted mb-1">Dibuat Pada</label>
                                            <div class="fs-6 text-dark">
                                                <i class="bi bi-calendar-plus me-2"></i>
                                                {{ $r->created_at->format('d F Y H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                    @if($r->updated_at && $r->updated_at != $r->created_at)
                                    <div class="col-md-6">
                                        <div class="detail-item">
                                            <label class="form-label fw-semibold text-muted mb-1">Diupdate Terakhir</label>
                                            <div class="fs-6 text-dark">
                                                <i class="bi bi-arrow-clockwise me-2"></i>
                                                {{ $r->updated_at->format('d F Y H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                @if(!$r->admin_reply)
                                    <button type="button" class="btn btn-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#replyModalForm{{ $r->id }}"
                                            data-bs-dismiss="modal">
                                        <i class="bi bi-envelope-fill me-1"></i>Balas Laporan
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal Foto --}}
                @if($r->image)
                <div class="modal fade" id="imageModal{{ $r->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Foto Bukti Laporan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="{{ asset('storage/' . $r->image) }}" 
                                     alt="Foto bukti laporan" 
                                     class="img-fluid rounded">
                                <div class="mt-3">
                                    <a href="{{ asset('storage/' . $r->image) }}" 
                                       target="_blank" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>Buka di Tab Baru
                                    </a>
                                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                                        <i class="bi bi-x me-1"></i>Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Modal lihat balasan --}}
                @if($r->admin_reply)
                <div class="modal fade" id="replyModal{{ $r->id }}" tabindex="-1" aria-labelledby="replyModalLabel{{ $r->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Balasan dari Admin</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-start">
                                <p><strong>Nama Penyewa:</strong> 
                                    @if($r->transaction)
                                        {{ $r->transaction->nama }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </p>
                                <p><strong>Laptop:</strong> 
                                    @if($r->transaction && $r->transaction->laptop)
                                        {{ $r->transaction->laptop->name }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </p>
                                <p><strong>Subjek:</strong> {{ $r->subject }}</p>
                                <p><strong>Pesan:</strong> {{ $r->message }}</p>
                                @if($r->transaction_id)
                                    <p><strong>ID Transaksi:</strong> TRX{{ str_pad($r->transaction_id, 3, '0', STR_PAD_LEFT) }}</p>
                                @endif
                                <hr>
                                <p><strong>Balasan Admin:</strong></p>
                                <div class="bg-light p-3 rounded border">
                                    {!! nl2br(e($r->admin_reply)) !!}
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Modal form balas --}}
                @if(!$r->admin_reply)
                <div class="modal fade" id="replyModalForm{{ $r->id }}" tabindex="-1" aria-labelledby="replyModalFormLabel{{ $r->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form action="{{ route('admin.reports.reply', $r->id) }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Balas Laporan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body text-start">
                                    <div class="mb-4">
                                        <h6 class="fw-semibold text-muted mb-2">Detail Laporan:</h6>
                                        <div class="bg-light p-3 rounded">
                                            <p class="mb-1"><strong>Dari:</strong> 
                                                @if($r->transaction)
                                                    {{ $r->transaction->nama }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </p>
                                            <p class="mb-1"><strong>Laptop:</strong> 
                                                @if($r->transaction && $r->transaction->laptop)
                                                    {{ $r->transaction->laptop->name }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </p>
                                            <p class="mb-1"><strong>Subjek:</strong> {{ $r->subject }}</p>
                                            <p class="mb-0"><strong>Pesan:</strong> {{ $r->message }}</p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Isi Balasan:</label>
                                        <textarea name="reply_message" class="form-control" rows="6"
                                            placeholder="Tulis balasan untuk penyewa di sini..." required></textarea>
                                        <div class="form-text">Balasan ini akan dikirim ke email penyewa</div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-send me-1"></i>Kirim Balasan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif

                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
.detail-item {
    margin-bottom: 1rem;
}

.detail-item label {
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}

.btn-group-vertical .btn {
    margin-bottom: 0.25rem;
    width: 100%;
}

.btn-group-vertical .btn:last-child {
    margin-bottom: 0;
}

.table-responsive {
    border-radius: 8px;
    overflow: hidden;
}

.modal-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
}

.modal-title {
    color: #2c3e50;
    font-weight: 600;
}

/* Hover effects */
.btn-outline-primary:hover,
.btn-outline-secondary:hover {
    transform: translateY(-1px);
    transition: all 0.2s ease;
}

/* Image modal styling */
.img-fluid {
    max-height: 70vh;
    object-fit: contain;
}

/* Responsive design */
@media (max-width: 768px) {
    .btn-group-vertical {
        width: 100%;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .modal-body .row {
        flex-direction: column;
    }
    
    .img-fluid {
        max-height: 50vh;
    }
}
</style>

<script>
function openImageModal(imageUrl) {
    // Create a new modal for image viewing
    const imageModal = new bootstrap.Modal(document.createElement('div'));
    const modalHtml = `
        <div class="modal fade" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Foto Bukti Laporan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="${imageUrl}" alt="Foto bukti laporan" class="img-fluid rounded">
                    </div>
                    <div class="modal-footer">
                        <a href="${imageUrl}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-box-arrow-up-right me-1"></i>Buka di Tab Baru
                        </a>
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    const modalElement = document.querySelector('.modal:last-child');
    const modalInstance = new bootstrap.Modal(modalElement);
    modalInstance.show();
    
    // Remove modal from DOM after hide
    modalElement.addEventListener('hidden.bs.modal', function () {
        modalElement.remove();
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus pada textarea balasan ketika modal dibuka
    const replyModals = document.querySelectorAll('[id^="replyModalForm"]');
    replyModals.forEach(modal => {
        modal.addEventListener('shown.bs.modal', function () {
            const textarea = this.querySelector('textarea[name="reply_message"]');
            if (textarea) {
                textarea.focus();
            }
        });
    });
});
</script>
@endsection