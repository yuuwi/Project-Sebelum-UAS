@extends('layouts.admin')
@section('title', 'Profil Perusahaan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold text-success mb-0">Profil Perusahaan</h3>
    <a href="{{ route('admin.profiles.create') }}" class="btn btn-success">+ Tambah Profil</a>
</div>
<div class="alert alert-info py-2 small">Website menampilkan profil <strong>yang terbaru</strong> pada halaman Tentang Kami &amp; Kontak.</div>
<div class="card border-0 shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>#</th><th>Nama Usaha</th><th>Alamat</th><th>Telepon</th><th>Email</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($profiles as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->nama_usaha }}</td>
            <td>{{ $p->alamat }}</td>
            <td>{{ $p->telepon }}</td>
            <td>{{ $p->email }}</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('admin.profiles.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.profiles.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus profil ini?')">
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
@endsection
