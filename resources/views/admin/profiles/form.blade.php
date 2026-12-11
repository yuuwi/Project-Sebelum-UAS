@extends('layouts.admin')
@section('title', $profile->exists ? 'Edit Profil' : 'Tambah Profil')
@section('content')
<h3 class="fw-bold text-success mb-3">{{ $profile->exists ? 'Edit Profil Perusahaan' : 'Tambah Profil Perusahaan' }}</h3>
<div class="card border-0 shadow-sm"><div class="card-body">
<form action="{{ $profile->exists ? route('admin.profiles.update', $profile) : route('admin.profiles.store') }}" method="POST" novalidate>
    @csrf
    @if($profile->exists) @method('PUT') @endif

    @php
        $fields = [
            ['nama_usaha', 'Nama Usaha', 'text'], ['tagline', 'Tagline', 'text'],
            ['deskripsi', 'Deskripsi', 'textarea'], ['visi', 'Visi', 'textarea'], ['misi', 'Misi (satu baris = satu poin)', 'textarea'],
            ['alamat', 'Alamat', 'text'], ['telepon', 'Telepon', 'text'], ['email', 'Email', 'email'],
            ['jam_operasional', 'Jam Operasional', 'text'],
        ];
    @endphp

    @foreach($fields as [$name, $label, $type])
        <div class="mb-3">
            <label class="form-label">{{ $label }}</label>
            @if($type === 'textarea')
                <textarea name="{{ $name }}" rows="3" class="form-control @error($name) is-invalid @enderror">{{ old($name, $profile->$name) }}</textarea>
            @else
                <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $profile->$name) }}" class="form-control @error($name) is-invalid @enderror">
            @endif
            @error($name) <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @endforeach

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('admin.profiles.index') }}" class="btn btn-secondary">Batal</a>
</form></div></div>
@endsection
