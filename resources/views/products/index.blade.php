@extends('layouts.storefront')

@section('title', 'Katalog Produk - BatikNusantara')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h1 class="display-6 mb-1">Katalog Produk Batik</h1>
        <p class="bn-muted mb-0">Cari motif, pilih kategori, dan sesuaikan rentang harga yang Anda butuhkan.</p>
    </div>
    <div class="small bn-muted">
        Menampilkan {{ $products->count() }} dari {{ $products->total() }} produk
    </div>
</div>

<form action="{{ route('products.index') }}" method="GET" class="bn-surface-card p-3 p-md-4 mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-md-4 col-lg-3">
            <label for="q" class="form-label small fw-semibold">Cari Nama atau SKU</label>
            <input
                id="q"
                type="text"
                name="q"
                value="{{ request('q') }}"
                class="form-control"
                placeholder="Contoh: Parang, Dress, SKU"
            >
        </div>

        <div class="col-md-4 col-lg-3">
            <label for="kategori" class="form-label small fw-semibold">Kategori</label>
            <select id="kategori" name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('kategori') === $category->slug)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label for="min_harga" class="form-label small fw-semibold">Harga Min (Rp)</label>
            <input
                id="min_harga"
                type="number"
                min="0"
                step="10000"
                name="min_harga"
                value="{{ request('min_harga') }}"
                class="form-control"
                placeholder="0"
            >
        </div>

        <div class="col-6 col-md-2">
            <label for="max_harga" class="form-label small fw-semibold">Harga Maks (Rp)</label>
            <input
                id="max_harga"
                type="number"
                min="0"
                step="10000"
                name="max_harga"
                value="{{ request('max_harga') }}"
                class="form-control"
                placeholder="1000000"
            >
        </div>

        <div class="col-md-4 col-lg-2">
            <label for="urutkan" class="form-label small fw-semibold">Urutkan</label>
            <select id="urutkan" name="urutkan" class="form-select">
                <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                <option value="termurah" @selected($sort === 'termurah')>Harga Termurah</option>
                <option value="termahal" @selected($sort === 'termahal')>Harga Termahal</option>
                <option value="terlaris" @selected($sort === 'terlaris')>Terlaris</option>
            </select>
        </div>

        <div class="col-12 d-flex flex-wrap gap-2 justify-content-end pt-1">
            @if (request()->hasAny(['q', 'kategori', 'min_harga', 'max_harga', 'urutkan']))
                <a href="{{ route('products.index') }}" class="btn btn-bn-outline">Reset Filter</a>
            @endif
            <button type="submit" class="btn btn-bn-dark">Terapkan Filter</button>
        </div>
    </div>
</form>

@if ($products->isEmpty())
    <div class="bn-surface-card p-5 text-center">
        <h2 class="h4 mb-2">Produk tidak ditemukan</h2>
        <p class="bn-muted mb-4">Tidak ada produk batik yang sesuai dengan pencarian atau filter yang dipilih.</p>
        <a href="{{ route('products.index') }}" class="btn btn-bn-dark">Tampilkan Semua Produk</a>
    </div>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 mb-4">
        @foreach ($products as $product)
            <div class="col">
                <x-product-card :product="$product" />
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center">
        {{ $products->links() }}
    </div>
@endif
@endsection
