@extends('layouts.admin')
@section('title', 'Galeri')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold text-success mb-0">Galeri</h3>
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-success">+ Tambah Foto</a>
</div>
<div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-3">
@forelse($galleries as $g)
    <div class="col">
        <div class="card h-100 border-0 shadow-sm">
            <img src="{{ $g->gambar_url }}" class="card-img-top" style="height:160px;object-fit:cover" alt="{{ $g->judul }}">
            <div class="card-body">
                <h6 class="fw-bold mb-1">{{ $g->judul }}</h6>
                <small class="text-muted">{{ $g->keterangan }}</small>
            </div>
            <div class="card-footer bg-white border-0 d-flex gap-1">
                <a href="{{ route('admin.galleries.edit', $g) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.galleries.destroy', $g) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
@empty
    <div class="col-12"><div class="alert alert-light border">Belum ada foto.</div></div>
@endforelse
</div>
<div class="mt-3">{{ $galleries->links('pagination::bootstrap-5') }}</div>
@endsection
