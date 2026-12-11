<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('beranda') }}">Toko Sembako Agung</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('beranda') ? 'active fw-semibold' : '' }}" href="{{ route('beranda') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active fw-semibold' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('products.index') ? 'active fw-semibold' : '' }}" href="{{ route('products.index') }}">Katalog Sembako</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('berita.*') ? 'active fw-semibold' : '' }}" href="{{ route('berita.index') }}">Berita</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('galeri') ? 'active fw-semibold' : '' }}" href="{{ route('galeri') }}">Galeri</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active fw-semibold' : '' }}" href="{{ route('kontak') }}">Kontak</a></li>
                <li class="nav-item ms-lg-2">
                    @auth
                        <a class="btn btn-light btn-sm mt-1" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    @else
                        <a class="btn btn-outline-light btn-sm mt-1" href="{{ route('login') }}">Login Admin</a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>
