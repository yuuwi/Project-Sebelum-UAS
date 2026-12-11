@extends('layouts.admin')
@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')
@section('content')
<h3 class="fw-bold text-success mb-3">{{ $product->exists ? 'Edit Produk' : 'Tambah Produk' }}</h3>

<div class="card border-0 shadow-sm"><div class="card-body">
<form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
      method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="row">
        <div class="col-md-8 mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" value="{{ old('nama_barang', $product->nama_barang) }}" class="form-control @error('nama_barang') is-invalid @enderror">
            @error('nama_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="kategori" value="{{ old('kategori', $product->kategori) }}" class="form-control @error('kategori') is-invalid @enderror">
            @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Harga Beli (Rp)</label>
            <input type="number" name="harga_beli" value="{{ old('harga_beli', $product->harga_beli) }}" class="form-control @error('harga_beli') is-invalid @enderror">
            @error('harga_beli') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Harga Jual (Rp)</label>
            <input type="number" name="harga_jual" value="{{ old('harga_jual', $product->harga_jual) }}" class="form-control @error('harga_jual') is-invalid @enderror">
            @error('harga_jual') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" class="form-control @error('stok') is-invalid @enderror">
            @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-12 mb-3">
            <label class="form-label">Gambar (jpg/png/webp, maks 2 MB){{ $product->exists ? ' - kosongkan jika tidak diganti' : '' }}</label>
            <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @if($product->exists)
                <img src="{{ $product->gambar_url }}" alt="" class="mt-2 border rounded p-1" style="height:100px">
            @endif
        </div>
    </div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div></div>
@endsection
