@extends('layouts.public')
@section('title', 'Kontak')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4">
            <h3 class="fw-bold text-success mb-4 text-center">Hubungi Kami</h3>
            <div class="row g-3">
                <div class="col-md-6"><h5>Alamat</h5><p class="text-muted">{{ $profile->alamat ?? 'Jl. Raya Serang, Olex, Balaraja' }}</p></div>
                <div class="col-md-6"><h5>Telepon / WhatsApp</h5><p class="text-muted">{{ $profile->telepon ?? '+62 851-2996-5791' }}</p></div>
                <div class="col-md-6"><h5>Email</h5><p class="text-muted">{{ $profile->email ?? 'info@tokosembakoagung.com' }}</p></div>
                <div class="col-md-6"><h5>Jam Operasional</h5><p class="text-muted">{{ $profile->jam_operasional ?? 'Senin - Minggu: 07.00 - 21.00 WIB' }}</p></div>
            </div>
        </div>
    </div>
</div>
@endsection
