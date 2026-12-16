<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BatikNusantara - Warisan Budaya, Gaya Sepanjang Masa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

    <header class="sticky-top bn-navbar">
        <nav class="navbar navbar-expand-lg" aria-label="Navigasi utama">
            <div class="container">
                <a class="bn-brand" href="{{ route('home') }}">BatikNusantara</a>

                <button class="navbar-toggler border-0 px-2 py-2" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka menu navigasi">
                    <span class="fw-semibold small">Menu</span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                        <li class="nav-item">
                            <a class="nav-link bn-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link bn-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Katalog</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link bn-nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link bn-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a>
                        </li>
                    </ul>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @auth
                            @if (auth()->user()->isCustomer())
                                <a href="{{ route('cart.index') }}" class="btn btn-bn-outline position-relative">
                                    Keranjang
                                    @if (($cartItemCount ?? 0) > 0)
                                        <span class="badge rounded-pill ms-1" style="background-color: var(--bn-brown); color: var(--bn-white);">{{ $cartItemCount }}</span>
                                    @endif
                                </a>
                                <a href="{{ route('customer.dashboard') }}" class="btn btn-bn-dark">Akun Saya</a>
                            @else
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-bn-dark">Dashboard Admin</a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-bn-outline">Keluar</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-bn-outline">Masuk</a>
                            <a href="{{ route('register') }}" class="btn btn-bn-dark">Daftar</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main id="main-content" class="py-4">
        <div class="container">
            @include('partials.alerts')

            @yield('content')
        </div>
    </main>

    <footer class="bn-footer">
        <div class="container">
            <div class="row gy-4 justify-content-between">
                <div class="col-lg-4">
                    <div class="font-serif-display fs-3 text-white mb-2">BatikNusantara</div>
                    <p class="mb-2" style="color: var(--bn-beige);">
                        Warisan Budaya, Gaya Sepanjang Masa.
                    </p>
                    <p class="small mb-0" style="color: var(--bn-cream);">
                        Menyediakan kemeja batik pria, dress wanita, batik couple, outer, kain tulis, dan aksesoris batik pilihan dari perajin Solo dan Pekalongan.
                    </p>
                </div>

                <div class="col-6 col-lg-3">
                    <h2 class="h6 text-white text-uppercase mb-3">Navigasi</h2>
                    <ul class="list-unstyled mb-0">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}">Katalog Produk</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}">Kontak</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-4">
                    <h2 class="h6 text-white text-uppercase mb-3">Layanan Pelanggan</h2>
                    <p class="small mb-1" style="color: var(--bn-cream);">Jl. Slamet Riyadi No. 214, Surakarta, Jawa Tengah</p>
                    <p class="small mb-1"><a href="mailto:halo@batiknusantara.id">halo@batiknusantara.id</a></p>
                    <p class="small mb-0"><a href="tel:+62271712345">+62 271 712 345</a></p>
                </div>
            </div>

            <hr class="my-4" style="border-color: rgba(216, 193, 165, 0.25);">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 small" style="color: var(--bn-beige);">
                <span>&copy; {{ date('Y') }} BatikNusantara. Seluruh hak cipta dilindungi.</span>
                <span>Pembayaran Transfer Bank Manual &amp; COD</span>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
