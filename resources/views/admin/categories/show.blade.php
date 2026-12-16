@extends('layouts.admin')

@section('title', 'Detail Kategori - BatikNusantara')
@section('page_title', 'Detail Kategori: '.$category->name)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-bn-outline">Kembali ke Daftar Kategori</a>
    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-bn-dark">Ubah Kategori</a>
</div>

<div class="bn-surface-card p-4 mb-4">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="small bn-muted">Nama Kategori</div>
            <div class="fs-5 fw-semibold">{{ $category->name }}</div>
        </div>
        <div class="col-md-4">
            <div class="small bn-muted">Slug</div>
            <div class="fw-semibold">{{ $category->slug }}</div>
        </div>
        <div class="col-md-4">
            <div class="small bn-muted">Total Produk</div>
            <div class="fw-semibold">{{ $category->products_count }} produk</div>
        </div>
        @if ($category->description)
            <div class="col-12">
                <div class="small bn-muted">Deskripsi</div>
                <p class="mb-0">{{ $category->description }}</p>
            </div>
        @endif
    </div>
</div>

<div class="bn-surface-card p-4">
    <h2 class="h4 mb-3">Produk dalam Kategori Ini</h2>

    @if ($products->isEmpty())
        <p class="bn-muted mb-0">Belum ada produk pada kategori ini.</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>SKU</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td class="fw-semibold">{{ $product->name }}</td>
                            <td class="small bn-muted">{{ $product->sku }}</td>
                            <td class="fw-semibold">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <span class="badge {{ $product->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $product->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-bn-outline">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-center">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
