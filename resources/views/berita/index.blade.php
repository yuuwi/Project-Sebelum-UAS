@extends('layouts.public')
@section('title', 'Berita')
@section('content')
<div class="text-center mb-4">
    <h3 class="fw-bold text-success">Berita &amp; Artikel</h3>
    <p class="text-muted">Informasi terbaru dari Toko Sembako Agung</p>
</div>
<div class="row row-cols-1 row-cols-md-3 g-4">
@forelse($articles as $a)
    <div class="col">
        <div class="card h-100 border-0 shadow-sm">
            @if($a->gambar)<img src="{{ $a->gambar_url }}" class="card-img-top" style="height:180px;object-fit:cover" alt="{{ $a->judul }}">@endif
            <div class="card-body d-flex flex-column">
                <small class="text-muted">{{ $a->created_at->translatedFormat('d F Y') }} &middot; {{ $a->penulis }}</small>
                <h5 class="fw-bold fs-6 mt-1">{{ $a->judul }}</h5>
                <p class="text-muted small">{{ \Illuminate\Support\Str::limit($a->isi, 110) }}</p>
                <a href="{{ route('berita.show', $a) }}" class="btn btn-outline-success btn-sm mt-auto">Baca Selengkapnya</a>
            </div>
        </div>
    </div>
@empty
    <div class="col-12 text-center text-muted">Belum ada berita.</div>
@endforelse
</div>
<div class="mt-4">{{ $articles->links('pagination::bootstrap-5') }}</div>
@endsection
