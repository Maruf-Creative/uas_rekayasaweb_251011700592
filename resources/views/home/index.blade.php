@extends('layouts.storefront')

@section('title', 'BatikNusantara - Warisan Budaya, Gaya Sepanjang Masa')

@section('content')
<section class="bn-hero mb-5">
    <img
        src="{{ asset('images/hero-batik.jpg') }}"
        alt="Model busana batik sogan modern BatikNusantara"
        class="bn-hero-img"
        width="1408"
        height="768"
        fetchpriority="high"
    >
    <div class="bn-hero-scrim" aria-hidden="true"></div>
    <div class="bn-hero-content">
        <h1 class="bn-hero-title">Warisan Budaya, Gaya Sepanjang Masa.</h1>
        <p class="bn-hero-subtitle">
            Busana batik tulis dan cap pilihan dari perajin Surakarta dan Pekalongan. Dirancang untuk kenyamanan acara resmi maupun keseharian Anda.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('products.index') }}" class="btn btn-bn-cream">Lihat Katalog Batik</a>
            <a href="{{ route('products.index', ['kategori' => 'batik-couple']) }}" class="btn btn-outline-light rounded-pill px-4 d-inline-flex align-items-center" style="min-height: 44px;">
                Koleksi Couple
            </a>
        </div>
    </div>
</section>

<section class="mb-5" aria-labelledby="layanan-heading">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <h2 id="layanan-heading" class="h2 mb-0">Belanja batik langsung dari kurasi pengrajin</h2>
        <a href="{{ route('about') }}" class="text-decoration-none fw-semibold" style="color: var(--bn-brown);">
            Pelajari proses kurasi kami
        </a>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="bn-highlight-card bn-highlight-dark">
                <div>
                    <h3 class="h4 mb-2">Motif Asli Nusantara</h3>
                    <p class="mb-0 small" style="color: var(--bn-beige);">
                        Setiap helai kemeja, dress, dan kain dipilih langsung dari sentra batik Solo, Yogyakarta, dan Pekalongan dengan bahan katun primisima.
                    </p>
                </div>
                <div class="pt-3 small" style="color: var(--bn-cream);">
                    Parang, Sekar Jagad, Kawung, Sido Mukti
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bn-highlight-card bn-highlight-beige">
                <div>
                    <h3 class="h4 mb-2">Ketersediaan Stok Terpantau</h3>
                    <p class="mb-0 small">
                        Stok dihitung otomatis saat transaksi diproses sehingga produk yang Anda pilih di keranjang selalu sesuai ketersediaan gudang.
                    </p>
                </div>
                <div class="pt-3 small fw-semibold">
                    Ukuran S hingga XL serta kain lembaran
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bn-highlight-card bn-highlight-white">
                <div>
                    <h3 class="h4 mb-2">Pembayaran Fleksibel</h3>
                    <p class="mb-0 small bn-muted">
                        Tersedia Transfer Bank Manual dan COD (Bayar di Tempat) dengan riwayat status pesanan yang dapat dipantau dari akun Anda.
                    </p>
                </div>
                <div class="pt-3 small fw-semibold" style="color: var(--bn-brown);">
                    Transfer Bank &amp; Bayar di Tempat
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mb-5" aria-labelledby="kategori-heading">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 id="kategori-heading" class="h2 mb-0">Pilih berdasarkan kategori</h2>
        <a href="{{ route('products.index') }}" class="text-decoration-none fw-semibold" style="color: var(--bn-brown);">
            Semua produk
        </a>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3">
        @forelse ($categories as $category)
            @php
                $thumb = $category->products->first()?->image_url ?? asset('images/hero-batik.jpg');
            @endphp
            <div class="col">
                <a href="{{ route('products.index', ['kategori' => $category->slug]) }}" class="bn-category-card">
                    <div class="bn-category-thumb">
                        <img
                            src="{{ $thumb }}"
                            alt="{{ $category->name }}"
                            width="320"
                            height="400"
                            loading="lazy"
                        >
                    </div>
                    <div class="fw-semibold small text-center">{{ $category->name }}</div>
                    <div class="text-center bn-muted" style="font-size: 0.78rem;">{{ $category->products_count }} produk</div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="bn-surface-card p-4 text-center bn-muted">
                    Belum ada kategori yang tersedia saat ini.
                </div>
            </div>
        @endforelse
    </div>
</section>

<section class="mb-5" aria-labelledby="terbaru-heading">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <h2 id="terbaru-heading" class="h2 mb-0">Produk Terbaru</h2>
            <p class="bn-muted small mb-0">Koleksi batik terkini yang baru tersedia di etalase.</p>
        </div>
        <a href="{{ route('products.index', ['urutkan' => 'terbaru']) }}" class="text-decoration-none fw-semibold" style="color: var(--bn-brown);">
            Lihat semua
        </a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        @forelse ($latestProducts as $product)
            <div class="col">
                <x-product-card :product="$product" />
            </div>
        @empty
            <div class="col-12">
                <div class="bn-surface-card p-4 text-center bn-muted">
                    Belum ada produk terbaru saat ini.
                </div>
            </div>
        @endforelse
    </div>
</section>

<section class="mb-5" aria-labelledby="terlaris-heading">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <h2 id="terlaris-heading" class="h2 mb-0">Sering Dipilih Pelanggan</h2>
            <p class="bn-muted small mb-0">Produk dengan pemesanan tertinggi di BatikNusantara.</p>
        </div>
        <a href="{{ route('products.index', ['urutkan' => 'terlaris']) }}" class="text-decoration-none fw-semibold" style="color: var(--bn-brown);">
            Urutkan terlaris
        </a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        @forelse ($bestSellers as $product)
            <div class="col">
                <x-product-card :product="$product" />
            </div>
        @empty
            <div class="col-12">
                <div class="bn-surface-card p-4 text-center bn-muted">
                    Belum ada data produk terlaris saat ini.
                </div>
            </div>
        @endforelse
    </div>
</section>

<section class="bn-promo-banner">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <h2 class="h1 mb-2">Siapkan busana serasi untuk acara keluarga</h2>
            <p class="mb-0" style="color: var(--bn-beige);">
                Temukan set batik couple Sido Mukti dan kain batik tulis Tiga Negeri dengan kemasan rapi siap kirim ke seluruh Indonesia.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('products.index', ['kategori' => 'batik-couple']) }}" class="btn btn-bn-cream">
                Jelajahi Batik Couple
            </a>
        </div>
    </div>
</section>
@endsection
