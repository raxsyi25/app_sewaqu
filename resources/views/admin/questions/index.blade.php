@extends('layouts.app')

@section('content')
<div class="container">
    <div class="col-md-12">
        <ul class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Questions</a></li>
        </ul>
    </div>

    <div class="bg-white shadow-sm p-3 rounded mb-3 d-flex justify-content-between align-items-center">
        <h1 class="h4 text-dark mb-0">Data Pertanyaan</h1>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Pesan</th>
                    <th>Status</th>
                    <th>Balasan Admin</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($questions as $q)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $q->name }}</td>
                    <td>{{ $q->email }}</td>
                    <td>{{ $q->subject }}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" 
                                data-bs-toggle="modal" 
                                data-bs-target="#viewQuestionModal{{ $q->id }}">
                            <i class="bi bi-eye"></i> Lihat
                        </button>
                    </td>

                    {{-- Status --}}
                    <td>
                        @if($q->status === 'Sudah Dibalas')
                            <span class="badge bg-success">{{ $q->status }}</span>
                        @else
                            <span class="badge bg-warning text-dark">{{ $q->status }}</span>
                        @endif
                    </td>

                    {{-- Balasan Admin --}}
                    <td>
                        @if($q->reply_message)
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#replyModal{{ $q->id }}">
                                <i class="bi bi-chat-text"></i> Lihat Balasan
                            </button>
                        @else
                            <span class="text-muted">Belum ada</span>
                        @endif
                    </td>

                    <td>{{ $q->created_at->format('d M Y H:i') }}</td>

                    {{-- Aksi --}}
                    <td>
                        <div class="btn-group-vertical btn-group-sm" role="group">
                            {{-- Tombol View Detail --}}
                            <button class="btn btn-sm btn-info mb-1"
                                data-bs-toggle="modal"
                                data-bs-target="#viewQuestionModal{{ $q->id }}">
                                <i class="bi bi-eye"></i> View
                            </button>

                            {{-- Tombol Balas --}}
                            @if(!$q->reply_message)
                                <button class="btn btn-sm btn-success mb-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#replyModalForm{{ $q->id }}">
                                    <i class="bi bi-envelope-fill"></i> Balas
                                </button>
                            @endif

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('questions.destroy', $q->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus pertanyaan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                {{-- Modal View Detail Pertanyaan --}}
                <div class="modal fade" id="viewQuestionModal{{ $q->id }}" tabindex="-1" aria-labelledby="viewQuestionModalLabel{{ $q->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Detail Pertanyaan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="detail-item mb-3">
                                            <label class="form-label fw-semibold text-muted mb-1">Nama Pengirim</label>
                                            <div class="fs-6 fw-bold text-dark">{{ $q->name }}</div>
                                        </div>
                                        
                                        <div class="detail-item mb-3">
                                            <label class="form-label fw-semibold text-muted mb-1">Email</label>
                                            <div class="fs-6 text-dark">
                                                <i class="bi bi-envelope me-2"></i>{{ $q->email }}
                                            </div>
                                        </div>
                                        
                                        <div class="detail-item mb-3">
                                            <label class="form-label fw-semibold text-muted mb-1">Tanggal Kirim</label>
                                            <div class="fs-6 text-dark">
                                                <i class="bi bi-calendar me-2"></i>
                                                {{ $q->created_at->format('d F Y H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="detail-item mb-3">
                                            <label class="form-label fw-semibold text-muted mb-1">Status</label>
                                            <div>
                                                @if($q->status === 'Sudah Dibalas')
                                                    <span class="badge bg-success fs-6">
                                                        <i class="bi bi-check-circle me-1"></i>{{ $q->status }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning text-dark fs-6">
                                                        <i class="bi bi-clock me-1"></i>{{ $q->status }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        @if($q->updated_at && $q->updated_at != $q->created_at)
                                        <div class="detail-item mb-3">
                                            <label class="form-label fw-semibold text-muted mb-1">Terakhir Diupdate</label>
                                            <div class="fs-6 text-dark">
                                                <i class="bi bi-arrow-clockwise me-2"></i>
                                                {{ $q->updated_at->format('d F Y H:i') }}
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <hr>

                                <div class="detail-item mb-4">
                                    <label class="form-label fw-semibold text-muted mb-2">Subject</label>
                                    <div class="fs-5 fw-bold text-primary">{{ $q->subject }}</div>
                                </div>

                                <div class="detail-item">
                                    <label class="form-label fw-semibold text-muted mb-2">Isi Pesan</label>
                                    <div class="bg-light p-4 rounded border">
                                        <p class="mb-0" style="white-space: pre-wrap; line-height: 1.6;">{{ $q->message }}</p>
                                    </div>
                                </div>

                                @if($q->reply_message)
                                <div class="detail-item mt-4">
                                    <label class="form-label fw-semibold text-muted mb-2">Balasan Admin</label>
                                    <div class="bg-success bg-opacity-10 p-4 rounded border border-success">
                                        <p class="mb-0 text-dark" style="white-space: pre-wrap; line-height: 1.6;">{{ $q->reply_message }}</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                @if(!$q->reply_message)
                                    <button type="button" class="btn btn-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#replyModalForm{{ $q->id }}"
                                            data-bs-dismiss="modal">
                                        <i class="bi bi-envelope-fill me-1"></i>Balas Pertanyaan
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal lihat balasan --}}
                @if($q->reply_message)
                <div class="modal fade" id="replyModal{{ $q->id }}" tabindex="-1" aria-labelledby="replyModalLabel{{ $q->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Balasan dari Admin</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-start">
                                <p><strong>Subject:</strong> {{ $q->subject }}</p>
                                <p><strong>Pertanyaan:</strong> {{ $q->message }}</p>
                                <hr>
                                <p><strong>Balasan Admin:</strong></p>
                                <div class="bg-light p-3 rounded border">
                                    {!! nl2br(e($q->reply_message)) !!}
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
                @if(!$q->reply_message)
                <div class="modal fade" id="replyModalForm{{ $q->id }}" tabindex="-1" aria-labelledby="replyModalFormLabel{{ $q->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form action="{{ route('questions.reply', $q->id) }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Balas Pertanyaan - {{ $q->name }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body text-start">
                                    <div class="mb-4">
                                        <h6 class="fw-semibold text-muted mb-2">Detail Pertanyaan:</h6>
                                        <div class="bg-light p-3 rounded">
                                            <p class="mb-1"><strong>Dari:</strong> {{ $q->name }} ({{ $q->email }})</p>
                                            <p class="mb-1"><strong>Subject:</strong> {{ $q->subject }}</p>
                                            <p class="mb-0"><strong>Pesan:</strong> {{ $q->message }}</p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Isi Balasan:</label>
                                        <textarea name="reply_message" class="form-control" rows="6"
                                            placeholder="Tulis balasan untuk {{ $q->name }} di sini..." required></textarea>
                                        <div class="form-text">Balasan ini akan dikirim ke email {{ $q->email }}</div>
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
}
</style>

<script>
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