@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<h3 class="fw-bold text-success mb-4">Dashboard</h3>

<div class="row g-3 mb-4">
    @foreach([
        ['Produk', $totalProduk, 'admin.products.index', 'success'],
        ['Artikel / Berita', $totalArtikel, 'admin.articles.index', 'primary'],
        ['Foto Galeri', $totalGaleri, 'admin.galleries.index', 'warning'],
        ['Profil Perusahaan', $totalProfil, 'admin.profiles.index', 'info'],
    ] as [$label, $jumlah, $rute, $warna])
        <div class="col-md-3">
            <a href="{{ route($rute) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm border-start border-4 border-{{ $warna }}">
                    <div class="card-body">
                        <div class="text-muted small">{{ $label }}</div>
                        <div class="fs-2 fw-bold text-dark">{{ $jumlah }}</div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="alert alert-light border">Total stok seluruh produk: <strong>{{ number_format($totalStok, 0, ',', '.') }} unit</strong></div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Produk Terbaru</div>
            <ul class="list-group list-group-flush">
                @forelse($produkTerbaru as $p)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $p->nama_barang }}</span><span class="text-muted">Stok {{ $p->stok }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada data.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Artikel Terbaru</div>
            <ul class="list-group list-group-flush">
                @forelse($artikelTerbaru as $a)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $a->judul }}</span><span class="text-muted small">{{ $a->created_at->format('d/m/Y') }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada data.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<div class="mt-4 d-flex gap-2 flex-wrap">
    <a href="{{ route('admin.products.create') }}" class="btn btn-success">+ Tambah Produk</a>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-outline-success">+ Tambah Artikel</a>
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-outline-success">+ Tambah Galeri</a>
    <a href="{{ route('admin.products.report') }}" target="_blank" class="btn btn-outline-danger">Cetak Laporan PDF</a>
</div>
@endsection
