@extends('layouts.admin')

@section('title', 'Detail Produk - BatikNusantara')
@section('page_title', 'Detail Produk')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <a href="{{ route('admin.products.index') }}" class="btn btn-bn-outline">Kembali ke Daftar Produk</a>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-bn-dark">Ubah Produk</a>
        @if ($product->status === 'active')
            <a href="{{ route('products.show', $product) }}" class="btn btn-bn-outline">Lihat di Toko</a>
        @endif
    </div>
</div>

<div class="bn-surface-card p-4">
    <div class="row g-4">
        <div class="col-md-4">
            <img
                src="{{ $product->image_url ?? asset('images/hero-batik.jpg') }}"
                alt="{{ $product->name }}"
                class="w-100 rounded-4"
                style="aspect-ratio: 4 / 5; object-fit: cover; object-position: center top;"
                width="400"
                height="500"
            >
        </div>

        <div class="col-md-8">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge" style="background-color: var(--bn-beige); color: var(--bn-dark);">{{ $product->category?->name }}</span>
                <span class="badge {{ $product->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                    {{ $product->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>

            <h2 class="h2 mb-2">{{ $product->name }}</h2>
            <p class="small bn-muted mb-3">SKU: {{ $product->sku }} | Slug: {{ $product->slug }}</p>

            <div class="fs-4 fw-bold mb-3" style="color: var(--bn-brown);">
                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
            </div>

            <p class="mb-4">{{ $product->description }}</p>

            <dl class="row mb-0">
                <dt class="col-sm-3 bn-muted fw-normal">Ukuran</dt>
                <dd class="col-sm-9 fw-semibold">{{ $product->size }}</dd>
                <dt class="col-sm-3 bn-muted fw-normal">Stok Tersedia</dt>
                <dd class="col-sm-9 fw-semibold">{{ $product->stock }} unit</dd>
                <dt class="col-sm-3 bn-muted fw-normal">Dibuat</dt>
                <dd class="col-sm-9">{{ $product->created_at->format('d M Y, H:i') }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection
