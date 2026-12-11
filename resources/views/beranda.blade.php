<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Toko Sembako Agung</title>
    
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body class="bg-light">

    
    @include('layouts.nav')

    
    <div class="container mb-5">
        <div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
            <div class="container-fluid py-3">
                <h1 class="display-5 fw-bold text-success mb-3">Selamat Datang di Toko Sembako Agung</h1>
                <p class="col-md-8 mx-auto fs-5 text-muted">
                    Penyedia kebutuhan pokok dan sembako keluarga terpercaya. Kualitas terjamin, stok lengkap, dan harga terjangkau.
                </p>
                <a href="{{ route('products.index') }}" class="btn btn-success btn-lg mt-3 px-4">Lihat Katalog Sembako</a>
            </div>
        </div>

        
        <div class="row g-4 text-center mt-2">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <div class="fs-1 text-success mb-2">🌾</div>
                    <h5 class="fw-bold">Produk Berkualitas</h5>
                    <p class="text-muted mb-0">Setiap barang sembako yang kami sediakan dijamin segar dan higienis.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <div class="fs-1 text-success mb-2">🏷️</div>
                    <h5 class="fw-bold">Harga Bersaing</h5>
                    <p class="text-muted mb-0">Harga terjangkau cocok untuk eceran maupun kebutuhan grosir harian.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <div class="fs-1 text-success mb-2">🚚</div>
                    <h5 class="fw-bold">Pelayanan Cepat</h5>
                    <p class="text-muted mb-0">Siap melayani pesanan dengan cepat dan ramah setiap hari.</p>
                </div>
            </div>
        </div>
    </div>

  
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>