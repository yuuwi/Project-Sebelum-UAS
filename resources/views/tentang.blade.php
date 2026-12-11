@extends('layouts.public')
@section('title', 'Tentang Kami')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4">
            <h3 class="fw-bold text-success mb-3 text-center">Tentang Kami</h3>
            @if($profile)
                @if($profile->tagline)<p class="text-center fst-italic text-muted">{{ $profile->tagline }}</p>@endif
                <p class="text-muted">{!! nl2br(e($profile->deskripsi)) !!}</p>
                @if($profile->visi)
                    <h5 class="fw-bold text-success mt-3">Visi</h5>
                    <p class="text-muted">{{ $profile->visi }}</p>
                @endif
                @if($profile->misi)
                    <h5 class="fw-bold text-success">Misi</h5>
                    <ul class="text-muted">
                        @foreach(preg_split('/\r\n|\r|\n/', trim($profile->misi)) as $m)
                            @if(trim($m) !== '')<li>{{ $m }}</li>@endif
                        @endforeach
                    </ul>
                @endif
            @else
                <p class="text-muted"><strong>Toko Sembako Agung</strong> adalah penyedia kebutuhan pokok dan sembako terlengkap dengan harga terjangkau.</p>
            @endif
        </div>
    </div>
</div>
@endsection
