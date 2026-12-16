<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - BatikNusantara')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#admin-main">Lewati ke konten admin</a>

    <div class="container-fluid px-0">
        <div class="row g-0">
            <aside class="col-lg-3 col-xl-2 bn-admin-sidebar p-3 p-lg-4 d-flex flex-column">
                <div class="d-flex align-items-center justify-content-between mb-3 mb-lg-4">
                    <a href="{{ route('admin.dashboard') }}" class="font-serif-display fs-3 text-white text-decoration-none">
                        BatikNusantara
                    </a>
                    <button
                        class="btn btn-sm btn-outline-light d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#adminNavMenu"
                        aria-controls="adminNavMenu"
                        aria-expanded="false"
                        aria-label="Buka menu admin"
                    >
                        Menu
                    </button>
                </div>

                <div class="collapse d-lg-flex flex-column flex-grow-1" id="adminNavMenu">
                    <div class="small text-uppercase mb-2 px-2" style="color: var(--bn-beige);">Ringkasan</div>
                    <nav class="nav flex-column gap-1 mb-4" aria-label="Menu admin">
                        <a class="bn-admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            Dashboard
                        </a>
                        <a class="bn-admin-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                            Laporan Penjualan
                        </a>
                    </nav>

                    <div class="small text-uppercase mb-2 px-2" style="color: var(--bn-beige);">Katalog &amp; Transaksi</div>
                    <nav class="nav flex-column gap-1 mb-4" aria-label="Menu katalog dan transaksi">
                        <a class="bn-admin-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                            Produk Batik
                        </a>
                        <a class="bn-admin-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                            Kategori
                        </a>
                        <a class="bn-admin-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                            Pesanan
                        </a>
                        <a class="bn-admin-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
                            Pelanggan
                        </a>
                    </nav>

                    <div class="mt-lg-auto pt-3 border-top" style="border-color: rgba(216, 193, 165, 0.25) !important;">
                        <a class="bn-admin-link mb-2" href="{{ route('home') }}">Lihat Toko Publik</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-bn-cream w-100">Keluar</button>
                        </form>
                    </div>
                </div>
            </aside>

            <div class="col-lg-9 col-xl-10">
                <header class="bg-white border-bottom px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-color: var(--bn-border) !important;">
                    <div>
                        <h1 class="h3 mb-0">@yield('page_title', 'Dashboard Admin')</h1>
                    </div>
                    <div class="small bn-muted">
                        Masuk sebagai <strong class="text-dark">{{ auth()->user()->name }}</strong> (Admin)
                    </div>
                </header>

                <main id="admin-main" class="p-3 p-md-4">
                    @include('partials.alerts')

                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
