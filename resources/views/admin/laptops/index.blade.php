@extends('layouts.app')

@section('title', 'Manajemen Laptop')

@section('content')
<div class="container my-4">
    <div class="col-md-12">
        <ul class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('laptops.index') }}">Laptops</a></li>
        </ul>
    </div>
    <div class="bg-white shadow-sm p-3 rounded mb-3 d-flex justify-content-between align-items-center">
        <h1 class="h4 text-dark mb-0">Data Laptop</h1>

        <!-- Tombol Tambah + Filter -->
        <div class="d-flex align-items-center gap-2">
            <form method="GET" action="{{ route('laptops.index') }}" class="d-flex" style="gap: 0.5rem;">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm"
                    placeholder="Cari laptop (nama/kode)">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
            </form>
            <!-- Filter Brand -->
            <form method="GET" action="{{ route('laptops.index') }}" class="d-flex">
                <select name="brand" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Brand</option>
                    @foreach ($brands as $brand)
                    <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>
                        {{ $brand }}
                    </option>
                    @endforeach
                </select>
            </form>

            <!-- Reset filter -->
            @if (request('brand'))
            <a href="{{ route('laptops.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif

            <!-- Tambah Laptop -->
            <a href="{{ route('laptops.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle"></i> Tambah
            </a>
        </div>
    </div>
    <h2 class="h3 mb-4">Daftar Laptop</h2>

    <!-- Tabel Data Laptop -->
    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Brand</th>
                    <th>Spesifikasi</th>
                    <th>Stok</th>
                    <th>Harga/Hari</th>
                    <th>Harga Asli</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laptops as $laptop)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $laptop->code }}</td>
                    <td>
                        @php
                        // Karena photo_path sudah array (dari casting), tidak perlu json_decode
                        $photos = $laptop->photo_path ?? [];
                        $firstPhoto = is_array($photos) && count($photos) > 0 ? $photos[0] : null;
                        @endphp

                        @if ($firstPhoto)
                        <img src="{{ asset('uploads/' . $firstPhoto) }}" class="rounded"
                            style="width:40px; height:40px; object-fit:cover;">
                        @else
                        <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="fw-medium">{{ $laptop->name }}</td>
                    <td>{{ $laptop->brand ?? '-' }}</td>
                    <td class="text-start" style="max-width: 200px;">
                        @if(is_array($laptop->spec))
                            @foreach($laptop->spec as $key => $value)
                                @if(!empty($value))
                                    <div class="text-sm">
                                        <strong>{{ ucfirst($key) }}:</strong> {{ $value }}
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if ($laptop->stock > 0)
                        <span class="badge bg-success">{{ $laptop->stock }}</span>
                        @else
                        <span class="badge bg-danger">Habis</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($laptop->price_per_day, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($laptop->harga_asli ?? 0, 0, ',', '.') }}</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <!-- View -->
                            <button type="button" class="btn btn-sm btn-info me-1" data-bs-toggle="modal" 
                                data-bs-target="#viewLaptopModal" 
                                onclick="showLaptopDetails({{ json_encode($laptop) }})">
                                <i class="bi bi-eye"></i> View
                            </button>
                            
                            <!-- Edit -->
                            <a href="{{ route('laptops.edit', $laptop->id) }}" class="btn btn-sm btn-primary me-1">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('laptops.destroy', $laptop->id) }}" method="POST"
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
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted">Tidak ada data laptop</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $laptops->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Modal View Laptop -->
<div class="modal fade" id="viewLaptopModal" tabindex="-1" aria-labelledby="viewLaptopModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewLaptopModalLabel">Detail Laptop</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Foto Laptop -->
                    <div class="col-md-6">
                        <div id="laptopCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner" id="carousel-inner">
                                <!-- Gambar akan dimuat melalui JavaScript -->
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#laptopCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#laptopCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Informasi Laptop -->
                    <div class="col-md-6">
                        <h4 id="modalLaptopName" class="mb-3"></h4>
                        
                        <div class="mb-3">
                            <strong>Kode:</strong> <span id="modalLaptopCode"></span>
                        </div>
                        
                        <div class="mb-3">
                            <strong>Brand:</strong> <span id="modalLaptopBrand"></span>
                        </div>
                        
                        <div class="mb-3">
                            <strong>Stok:</strong> <span id="modalLaptopStock"></span>
                        </div>
                        
                        <div class="mb-3">
                            <strong>Harga Sewa per Hari:</strong> <span id="modalLaptopPrice"></span>
                        </div>
                        
                        <div class="mb-3">
                            <strong>Harga Asli:</strong> <span id="modalLaptopHargaAsli"></span>
                        </div>
                    </div>
                </div>
                
                <!-- Spesifikasi -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>Spesifikasi</h5>
                        <div id="modalLaptopSpec" class="row">
                            <!-- Spesifikasi akan dimuat melalui JavaScript -->
                        </div>
                    </div>
                </div>
                
                <!-- Deskripsi -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>Deskripsi</h5>
                        <p id="modalLaptopDeskripsi" class="text-muted"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function showLaptopDetails(laptop) {
    // Set data dasar
    document.getElementById('modalLaptopName').textContent = laptop.name;
    document.getElementById('modalLaptopCode').textContent = laptop.code || '-';
    document.getElementById('modalLaptopBrand').textContent = laptop.brand || '-';
    document.getElementById('modalLaptopStock').innerHTML = laptop.stock > 0 
        ? `<span class="badge bg-success">${laptop.stock}</span>` 
        : `<span class="badge bg-danger">Habis</span>`;
    document.getElementById('modalLaptopPrice').textContent = 'Rp ' + formatRupiah(laptop.price_per_day);
    document.getElementById('modalLaptopHargaAsli').textContent = 'Rp ' + formatRupiah(laptop.harga_asli || 0);
    document.getElementById('modalLaptopDeskripsi').textContent = laptop.deskripsi || 'Tidak ada deskripsi';
    
    // Set gambar carousel
    const carouselInner = document.getElementById('carousel-inner');
    carouselInner.innerHTML = '';
    
    const photos = Array.isArray(laptop.photo_path) ? laptop.photo_path : [];
    
    if (photos.length > 0) {
        photos.forEach((photo, index) => {
            const carouselItem = document.createElement('div');
            carouselItem.className = `carousel-item ${index === 0 ? 'active' : ''}`;
            carouselItem.innerHTML = `
                <img src="{{ asset('uploads/') }}/${photo}" class="d-block w-100 rounded" 
                     style="height: 300px; object-fit: contain;" alt="Foto Laptop">
            `;
            carouselInner.appendChild(carouselItem);
        });
    } else {
        // Jika tidak ada foto, tampilkan placeholder
        carouselInner.innerHTML = `
            <div class="carousel-item active">
                <div class="d-flex justify-content-center align-items-center bg-light rounded" 
                     style="height: 300px;">
                    <span class="text-muted">Tidak ada foto</span>
                </div>
            </div>
        `;
    }
    
    // Set spesifikasi
    const specContainer = document.getElementById('modalLaptopSpec');
    specContainer.innerHTML = '';
    
    if (laptop.spec && typeof laptop.spec === 'object') {
        Object.entries(laptop.spec).forEach(([key, value]) => {
            if (value) {
                const col = document.createElement('div');
                col.className = 'col-md-6 mb-2';
                col.innerHTML = `
                    <div class="card card-body p-2">
                        <strong class="text-capitalize">${key.replace(/_/g, ' ')}:</strong> 
                        <span>${value}</span>
                    </div>
                `;
                specContainer.appendChild(col);
            }
        });
    } else {
        specContainer.innerHTML = '<div class="col-12"><p class="text-muted">Tidak ada spesifikasi</p></div>';
    }
}

// Fungsi untuk format Rupiah
function formatRupiah(angka) {
    return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
</script>
@endsection