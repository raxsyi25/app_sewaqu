@extends('layouts.app')

@section('content')
<div class="container">
    <div class="col-md-12">
        <ul class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Ratings</a></li>
        </ul>
    </div>

    <div class="bg-white shadow-sm p-3 rounded mb-3 d-flex justify-content-between align-items-center">
        <h1 class="h4 text-dark mb-0">Data Ratings & Ulasan</h1>
        <div class="filter-section">
            <form method="GET" class="d-flex gap-2">
                <select name="filter" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>Semua Rating</option>
                    <option value="unreplied" {{ request('filter') == 'unreplied' ? 'selected' : '' }}>Belum Dibalas</option>
                    <option value="replied" {{ request('filter') == 'replied' ? 'selected' : '' }}>Sudah Dibalas</option>
                </select>
                <a href="{{ route('admin.ratings.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Laptop</th>
                    <th>Rating</th>
                    <th>Ulasan</th>
                    <th>Status</th>
                    <th>Balasan Admin</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ratings as $rating)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $rating->user->name }}</td>
                    <td>{{ $rating->laptop->name }}</td>
                    
                    {{-- Rating Stars --}}
                    <td>
                        <div class="rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $rating->rating)
                                    <i class="bi bi-star-fill text-warning"></i>
                                @else
                                    <i class="bi bi-star text-secondary"></i>
                                @endif
                            @endfor
                            <small class="text-muted ms-1">({{ $rating->rating }}/5)</small>
                        </div>
                    </td>

                    {{-- Ulasan --}}
                    <td>
                        <button class="btn btn-sm btn-outline-primary" 
                                data-bs-toggle="modal" 
                                data-bs-target="#viewRatingModal{{ $rating->id }}">
                            <i class="bi bi-eye"></i> Lihat
                        </button>
                    </td>

                    {{-- Status --}}
                    <td>
                        @if($rating->admin_reply_rating)
                            <span class="badge bg-success">Sudah Dibalas</span>
                        @else
                            <span class="badge bg-warning text-dark">Belum Dibalas</span>
                        @endif
                    </td>

                    {{-- Balasan Admin --}}
                    <td>
                        @if($rating->admin_reply_rating)
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#replyModal{{ $rating->id }}">
                                <i class="bi bi-chat-text"></i> Lihat Balasan
                            </button>
                        @else
                            <span class="text-muted">Belum ada</span>
                        @endif
                    </td>

                    <td>{{ $rating->updated_at->format('d M Y H:i') }}</td>
                    
                    {{-- Aksi --}}
                    <td>
                        <div class="btn-group-vertical btn-group-sm" role="group">
                            {{-- Tombol View Detail --}}
                            <button class="btn btn-sm btn-info mb-1"
                                data-bs-toggle="modal"
                                data-bs-target="#viewRatingModal{{ $rating->id }}">
                                <i class="bi bi-eye"></i> View
                            </button>

                            {{-- Tombol Balas --}}
                            @if(!$rating->admin_reply_rating)
                                <button class="btn btn-sm btn-success mb-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#replyModalForm{{ $rating->id }}">
                                    <i class="bi bi-envelope-fill"></i> Balas
                                </button>
                            @endif

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('admin.ratings.destroy', $rating->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus rating ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                {{-- Modal View Detail Rating --}}
                <div class="modal fade" id="viewRatingModal{{ $rating->id }}" tabindex="-1" aria-labelledby="viewRatingModalLabel{{ $rating->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Detail Rating & Ulasan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <h6 class="fw-bold mb-3 border-bottom pb-2">Informasi User</h6>
                                        <div class="detail-item mb-3">
                                            <label class="form-label fw-semibold text-muted mb-1">Nama User</label>
                                            <div class="fs-6 fw-bold text-dark">{{ $rating->user->name }}</div>
                                        </div>
                                        
                                        <div class="detail-item mb-3">
                                            <label class="form-label fw-semibold text-muted mb-1">Email</label>
                                            <div class="fs-6 text-dark">
                                                <i class="bi bi-envelope me-2"></i>{{ $rating->user->email }}
                                            </div>
                                        </div>
                                        
                                        <div class="detail-item">
                                            <label class="form-label fw-semibold text-muted mb-1">User ID</label>
                                            <div class="fs-6 text-dark">
                                                <span class="badge bg-secondary">{{ $rating->user_id }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <h6 class="fw-bold mb-3 border-bottom pb-2">Informasi Laptop</h6>
                                        <div class="detail-item mb-3">
                                            <label class="form-label fw-semibold text-muted mb-1">Nama Laptop</label>
                                            <div class="fs-6 fw-bold text-primary">{{ $rating->laptop->name }}</div>
                                        </div>
                                        
                                        <div class="detail-item mb-3">
                                            <label class="form-label fw-semibold text-muted mb-1">Kode Laptop</label>
                                            <div class="fs-6 text-dark">{{ $rating->laptop->code }}</div>
                                        </div>
                                        
                                        <div class="detail-item">
                                            <label class="form-label fw-semibold text-muted mb-1">Brand</label>
                                            <div class="fs-6 text-dark">
                                                <span class="badge bg-info text-dark">{{ ucfirst($rating->laptop->brand) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr>

                                <div class="detail-item mb-4">
                                    <label class="form-label fw-semibold text-muted mb-2">Rating</label>
                                    <div class="d-flex align-items-center">
                                        <div class="rating-stars me-3">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $rating->rating)
                                                    <i class="bi bi-star-fill text-warning" style="font-size: 1.5rem;"></i>
                                                @else
                                                    <i class="bi bi-star text-secondary" style="font-size: 1.5rem;"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <div class="fs-4 fw-bold text-warning">{{ $rating->rating }}/5</div>
                                    </div>
                                </div>

                                <div class="detail-item mb-4">
                                    <label class="form-label fw-semibold text-muted mb-2">Ulasan User</label>
                                    <div class="bg-light p-4 rounded border">
                                        <p class="mb-0 fst-italic" style="white-space: pre-wrap; line-height: 1.6;">
                                            "{{ $rating->komentar }}"
                                        </p>
                                    </div>
                                </div>

                                {{-- Balasan Admin --}}
                                @if($rating->admin_reply_rating)
                                <div class="detail-item">
                                    <label class="form-label fw-semibold text-muted mb-2">Balasan Admin</label>
                                    <div class="bg-success bg-opacity-10 p-4 rounded border border-success">
                                        <p class="mb-0 text-dark" style="white-space: pre-wrap; line-height: 1.6;">
                                            {{ $rating->admin_reply_rating }}
                                        </p>
                                        <div class="mt-2 text-muted small">
                                            <i class="bi bi-clock me-1"></i>
                                            Dibalas pada: {{ $rating->updated_at->format('d F Y H:i') }}
                                        </div>
                                    </div>
                                </div>
                                @endif

                                {{-- Informasi Transaksi --}}
                                <div class="row mt-4 pt-3 border-top">
                                    <div class="col-md-6">
                                        <div class="detail-item">
                                            <label class="form-label fw-semibold text-muted mb-1">Dibuat Pada</label>
                                            <div class="fs-6 text-dark">
                                                <i class="bi bi-calendar-plus me-2"></i>
                                                {{ $rating->created_at->format('d F Y H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                    @if($rating->updated_at && $rating->updated_at != $rating->created_at)
                                    <div class="col-md-6">
                                        <div class="detail-item">
                                            <label class="form-label fw-semibold text-muted mb-1">Diupdate Terakhir</label>
                                            <div class="fs-6 text-dark">
                                                <i class="bi bi-arrow-clockwise me-2"></i>
                                                {{ $rating->updated_at->format('d F Y H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                {{-- Status --}}
                                <div class="mt-4 pt-3 border-top">
                                    <div class="detail-item">
                                        <label class="form-label fw-semibold text-muted mb-1">Status</label>
                                        <div>
                                            @if($rating->admin_reply_rating)
                                                <span class="badge bg-success fs-6">
                                                    <i class="bi bi-check-circle me-1"></i>Sudah Dibalas
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark fs-6">
                                                    <i class="bi bi-clock me-1"></i>Belum Dibalas
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                @if(!$rating->admin_reply_rating)
                                    <button type="button" class="btn btn-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#replyModalForm{{ $rating->id }}"
                                            data-bs-dismiss="modal">
                                        <i class="bi bi-envelope-fill me-1"></i>Balas Ulasan
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal lihat balasan --}}
                @if($rating->admin_reply_rating)
                <div class="modal fade" id="replyModal{{ $rating->id }}" tabindex="-1" aria-labelledby="replyModalLabel{{ $rating->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Balasan dari Admin</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-start">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <p><strong>User:</strong> {{ $rating->user->name }}</p>
                                        <p><strong>Laptop:</strong> {{ $rating->laptop->name }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Rating:</strong> 
                                            <span class="rating-stars">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $rating->rating)
                                                        <i class="bi bi-star-fill text-warning"></i>
                                                    @else
                                                        <i class="bi bi-star text-secondary"></i>
                                                    @endif
                                                @endfor
                                                ({{ $rating->rating }}/5)
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                
                                <p><strong>Ulasan User:</strong></p>
                                <div class="bg-light p-3 rounded border mb-3">
                                    <p class="mb-0 fst-italic">"{{ $rating->komentar }}"</p>
                                </div>
                                
                                <hr>
                                <p><strong>Balasan Admin:</strong></p>
                                <div class="bg-success text-white p-3 rounded border">
                                    {!! nl2br(e($rating->admin_reply_rating)) !!}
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
                @if(!$rating->admin_reply_rating)
                <div class="modal fade" id="replyModalForm{{ $rating->id }}" tabindex="-1" aria-labelledby="replyModalFormLabel{{ $rating->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form action="{{ route('admin.ratings.reply', $rating->id) }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Balas Rating - {{ $rating->user->name }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body text-start">
                                    <div class="mb-4">
                                        <h6 class="fw-semibold text-muted mb-2">Detail Ulasan:</h6>
                                        <div class="bg-light p-3 rounded">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p class="mb-1"><strong>User:</strong> {{ $rating->user->name }}</p>
                                                    <p class="mb-1"><strong>Laptop:</strong> {{ $rating->laptop->name }}</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p class="mb-1"><strong>Rating:</strong> 
                                                        <span class="rating-stars">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                @if($i <= $rating->rating)
                                                                    <i class="bi bi-star-fill text-warning"></i>
                                                                @else
                                                                    <i class="bi bi-star text-secondary"></i>
                                                                @endif
                                                            @endfor
                                                            ({{ $rating->rating }}/5)
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>
                                            <p class="mb-0 mt-2"><strong>Ulasan:</strong> {{ $rating->komentar }}</p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Isi Balasan:</label>
                                        <textarea name="admin_reply_rating" class="form-control" rows="6"
                                            placeholder="Tulis balasan untuk {{ $rating->user->name }} di sini..." required></textarea>
                                        <div class="form-text">
                                            Balasan Anda akan ditampilkan kepada user sebagai tanggapan atas ulasan mereka.
                                        </div>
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

                @empty
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <div class="text-muted">
                            <i class="bi bi-star" style="font-size: 2rem;"></i>
                            <p class="mt-2 mb-0">Belum ada ratings</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
.rating-stars {
    display: inline-flex;
    align-items: center;
    gap: 2px;
}

.badge {
    font-size: 0.75rem;
}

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
.btn-outline-primary:hover {
    transform: translateY(-1px);
    transition: all 0.2s ease;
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
    
    .rating-stars {
        justify-content: center;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus pada textarea balasan ketika modal dibuka
    const replyModals = document.querySelectorAll('[id^="replyModalForm"]');
    replyModals.forEach(modal => {
        modal.addEventListener('shown.bs.modal', function () {
            const textarea = this.querySelector('textarea[name="admin_reply_rating"]');
            if (textarea) {
                textarea.focus();
            }
        });
    });
});
</script>
@endsection