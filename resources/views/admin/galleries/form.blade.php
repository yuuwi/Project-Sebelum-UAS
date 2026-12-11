@extends('layouts.admin')
@section('title', $gallery->exists ? 'Edit Foto' : 'Tambah Foto')
@section('content')
<h3 class="fw-bold text-success mb-3">{{ $gallery->exists ? 'Edit Foto Galeri' : 'Tambah Foto Galeri' }}</h3>
<div class="card border-0 shadow-sm"><div class="card-body">
<form action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @if($gallery->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="judul" value="{{ old('judul', $gallery->judul) }}" class="form-control @error('judul') is-invalid @enderror">
        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" value="{{ old('keterangan', $gallery->keterangan) }}" class="form-control @error('keterangan') is-invalid @enderror">
        @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Gambar (jpg/png/webp, maks 2 MB){{ $gallery->exists ? ' - kosongkan jika tidak diganti' : '' }}</label>
        <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if($gallery->exists)<img src="{{ $gallery->gambar_url }}" class="mt-2 border rounded p-1" style="height:100px" alt="">@endif
    </div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Batal</a>
</form></div></div>
@endsection
