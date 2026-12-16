@extends('layouts.storefront')

@section('title', $product->name.' - BatikNusantara')

@section('content')
<nav aria-label="Breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none" style="color: var(--bn-brown);">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none" style="color: var(--bn-brown);">Katalog</a></li>
        @if ($product->category)
            <li class="breadcrumb-item">
                <a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}" class="text-decoration-none" style="color: var(--bn-brown);">
                    {{ $product->category->name }}
                </a>
            </li>
        @endif
        <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
    </ol>
</nav>

<section class="bn-surface-card p-3 p-md-4 p-lg-5 mb-5">
    <div class="row g-4 g-lg-5 align-items-start">
        <div class="col-lg-6">
            <div class="rounded-4 overflow-hidden bg-light" style="aspect-ratio: 4 / 5;">
                <img
                    src="{{ $product->image_url ?? asset('images/hero-batik.jpg') }}"
                    alt="{{ $product->name }}"
                    class="w-100 h-100"
                    style="object-fit: cover; object-position: center top;"
                    width="640"
                    height="800"
                    fetchpriority="high"
                >
            </div>
        </div>

        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge px-3 py-2" style="background-color: var(--bn-beige); color: var(--bn-dark);">
                    {{ $product->category?->name ?? 'Koleksi Batik' }}
                </span>
                <span class="small bn-muted">SKU: {{ $product->sku }}</span>
            </div>

            <h1 class="display-6 mb-3">{{ $product->name }}</h1>

            <div class="fs-3 fw-bold mb-4" style="color: var(--bn-brown);">
                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
            </div>

            <p class="mb-4">{{ $product->description }}</p>

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <div class="p-3 rounded-3" style="background-color: var(--bn-cream);">
                        <div class="small bn-muted">Ukuran Tersedia</div>
                        <div class="fw-semibold">{{ $product->size }}</div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-3" style="background-color: var(--bn-cream);">
                        <div class="small bn-muted">Stok Gudang</div>
                        <div class="fw-semibold">
                            @if ($product->stock > 0)
                                {{ $product->stock }} unit tersedia
                            @else
                                <span class="text-danger">Stok Habis</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @if ($product->stock > 0)
                @auth
                    @if (auth()->user()->isCustomer())
                        <form action="{{ route('cart.store') }}" method="POST" class="d-flex flex-wrap align-items-end gap-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div>
                                <label for="quantity" class="form-label small fw-semibold">Jumlah Pembelian</label>
                                <input
                                    id="quantity"
                                    type="number"
                                    name="quantity"
                                    value="1"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    class="form-control"
                                    style="width: 120px;"
                                    required
                                >
                            </div>

                            <button type="submit" class="btn btn-bn-dark flex-grow-1">
                                Tambah ke Keranjang
                            </button>
                        </form>
                    @else
                        <div class="alert alert-secondary mb-0">
                            Anda masuk sebagai Admin. <a href="{{ route('admin.products.edit', $product) }}" class="fw-semibold">Ubah produk ini di panel admin</a>.
                        </div>
                    @endif
                @else
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('login') }}" class="btn btn-bn-dark flex-grow-1">
                            Masuk untuk Membeli
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-bn-outline">
                            Daftar Akun
                        </a>
                    </div>
                @endauth
            @else
                <button type="button" class="btn btn-secondary w-100" disabled>
                    Stok Produk Sedang Habis
                </button>
            @endif
        </div>
    </div>
</section>

@if ($relatedProducts->isNotEmpty())
    <section aria-labelledby="terkait-heading">
        <h2 id="terkait-heading" class="h3 mb-3">Produk Terkait</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            @foreach ($relatedProducts as $related)
                <div class="col">
                    <x-product-card :product="$related" />
                </div>
            @endforeach
        </div>
    </section>
@endif
@endsection
