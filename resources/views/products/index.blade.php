<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Sembako - Toko Sembako Agung</title>
    
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body class="bg-light">

    
    @include('layouts.nav')

    
    <div class="container mb-5">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-success">Daftar Stok Sembako</h3>
            <p class="text-muted">Katalog lengkap produk sembako berkualitas di Toko Sembako Agung</p>
        </div>
        
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach($products as $item)
                <div class="col">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="{{ $item->gambar_url }}" class="card-img-top p-3" style="height: 180px; object-fit: contain;" alt="{{ $item->nama_barang }}">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-secondary mb-2 align-self-start">{{ $item->kategori }}</span>
                            <h5 class="card-title text-dark fs-6 fw-bold mb-2">{{ $item->nama_barang }}</h5>
                            <p class="card-text text-success fw-bold fs-5 mb-1">
                                Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                            </p>
                            <small class="text-muted mb-3">Stok: {{ $item->stok }} unit</small>
                            
                            
                            <button class="btn btn-outline-success btn-sm mt-auto" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $item->id }}">
                                Lihat Detail
                            </button>
                        </div>
                    </div>
                </div>

               
            <div class="modal fade" id="modalDetail{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title fw-bold">{{ $item->nama_barang }}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center p-4">
                            <img src="{{ $item->gambar_url }}" class="img-fluid mb-3" style="max-height: 200px; object-fit: contain;" alt="{{ $item->nama_barang }}">
                            
                            <div class="text-start bg-light p-3 rounded">
                                <p class="mb-2"><strong>Kategori:</strong> <span class="badge bg-secondary">{{ $item->kategori }}</span></p>
                                <p class="mb-2"><strong>Harga:</strong> <span class="text-success fw-bold fs-5">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</span></p>
                                <p class="mb-0"><strong>Ketersediaan Stok:</strong> {{ $item->stok }} unit</p>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('kontak') }}" class="btn btn-success btn-sm">Tanyakan via Kontak</a>
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div> 
            @endforeach
        </div>
    </div>

    
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>