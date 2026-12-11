@extends('layouts.admin')
@section('title', $article->exists ? 'Edit Artikel' : 'Tambah Artikel')
@section('content')
<h3 class="fw-bold text-success mb-3">{{ $article->exists ? 'Edit Artikel' : 'Tambah Artikel' }}</h3>
<div class="card border-0 shadow-sm"><div class="card-body">
<form action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @if($article->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="judul" value="{{ old('judul', $article->judul) }}" class="form-control @error('judul') is-invalid @enderror">
        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Penulis</label>
        <input type="text" name="penulis" value="{{ old('penulis', $article->penulis ?: auth()->user()->name) }}" class="form-control @error('penulis') is-invalid @enderror">
        @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Isi Artikel</label>
        <textarea name="isi" rows="8" class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $article->isi) }}</textarea>
        @error('isi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Gambar (opsional, jpg/png/webp, maks 2 MB)</label>
        <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if($article->gambar)<img src="{{ $article->gambar_url }}" class="mt-2 border rounded p-1" style="height:100px" alt="">@endif
    </div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Batal</a>
</form></div></div>
@endsection
