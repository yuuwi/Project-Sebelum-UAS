@extends('layouts.admin')
@section('title', 'Artikel')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold text-success mb-0">Artikel / Berita</h3>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-success">+ Tambah Artikel</a>
</div>
<div class="card border-0 shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>#</th><th>Gambar</th><th>Judul</th><th>Penulis</th><th>Tanggal</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($articles as $a)
        <tr>
            <td>{{ $articles->firstItem() + $loop->index }}</td>
            <td>@if($a->gambar)<img src="{{ $a->gambar_url }}" style="width:60px;height:45px;object-fit:cover" alt="">@else <span class="text-muted">-</span>@endif</td>
            <td>{{ $a->judul }}</td>
            <td>{{ $a->penulis }}</td>
            <td>{{ $a->created_at->format('d/m/Y') }}</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('admin.articles.edit', $a) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.articles.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $articles->links('pagination::bootstrap-5') }}</div>
@endsection
