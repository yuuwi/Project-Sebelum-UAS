@extends('layouts.public')
@section('title', 'Galeri')
@section('content')
<div class="text-center mb-4">
    <h3 class="fw-bold text-success">Galeri</h3>
    <p class="text-muted">Dokumentasi Toko Sembako Agung</p>
</div>
<div class="row row-cols-1 row-cols-md-3 g-4">
@forelse($galleries as $g)
    <div class="col">
        <div class="card h-100 border-0 shadow-sm">
            <img src="{{ $g->gambar_url }}" class="card-img-top" style="height:220px;object-fit:cover" alt="{{ $g->judul }}">
            <div class="card-body">
                <h6 class="fw-bold mb-1">{{ $g->judul }}</h6>
                <small class="text-muted">{{ $g->keterangan }}</small>
            </div>
        </div>
    </div>
@empty
    <div class="col-12 text-center text-muted">Belum ada foto.</div>
@endforelse
</div>
@endsection
