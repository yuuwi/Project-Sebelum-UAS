@extends('layouts.public')
@section('title', $article->judul)
@section('content')
<div class="row justify-content-center"><div class="col-md-8">
    <div class="card border-0 shadow-sm p-4">
        <h3 class="fw-bold text-success">{{ $article->judul }}</h3>
        <small class="text-muted mb-3">{{ $article->created_at->translatedFormat('d F Y') }} &middot; {{ $article->penulis }}</small>
        @if($article->gambar)<img src="{{ $article->gambar_url }}" class="img-fluid rounded mb-3" alt="{{ $article->judul }}">@endif
        <div class="text-muted">{!! nl2br(e($article->isi)) !!}</div>
        <a href="{{ route('berita.index') }}" class="btn btn-outline-success btn-sm mt-4 align-self-start">&larr; Kembali</a>
    </div>
</div></div>
@endsection
