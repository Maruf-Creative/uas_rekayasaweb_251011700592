@extends('layouts.admin')

@section('title', 'Manajemen Produk - BatikNusantara')
@section('page_title', 'Manajemen Produk Batik')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <p class="bn-muted mb-0">Kelola produk, foto katalog, harga, status aktif, dan stok gudang.</p>
    <a href="{{ route('admin.products.create') }}" class="btn btn-bn-dark">Tambah Produk Baru</a>
</div>

<form method="GET" action="{{ route('admin.products.index') }}" class="bn-surface-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="q" class="form-label small fw-semibold">Cari Nama / SKU</label>
            <input id="q" type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari produk...">
        </div>
        <div class="col-md-4">
            <label for="category_id" class="form-label small fw-semibold">Filter Kategori</label>
            <select id="category_id" name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-bn-primary flex-grow-1">Filter</button>
            @if (request()->hasAny(['q', 'category_id']))
                <a href="{{ route('admin.products.index') }}" class="btn btn-bn-outline">Reset</a>
            @endif
        </div>
    </div>
</form>

<div class="bn-surface-card p-4">
    @if ($products->isEmpty())
        <div class="text-center py-4">
            <p class="bn-muted mb-3">Belum ada produk yang cocok dengan kriteria pencarian.</p>
            <a href="{{ route('admin.products.create') }}" class="btn btn-bn-dark">Tambah Produk</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img
                                        src="{{ $product->image_url ?? asset('images/hero-batik.jpg') }}"
                                        alt="{{ $product->name }}"
                                        class="rounded-3"
                                        style="width: 54px; height: 68px; object-fit: cover; object-position: center top;"
                                        width="54"
                                        height="68"
                                    >
                                    <div>
                                        <a href="{{ route('admin.products.show', $product) }}" class="fw-semibold text-decoration-none text-dark d-block">
                                            {{ $product->name }}
                                        </a>
                                        <span class="small bn-muted">SKU: {{ $product->sku }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="small">{{ $product->category?->name ?? '-' }}</td>
                            <td class="fw-semibold text-nowrap">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('admin.products.stock', $product) }}" method="POST" class="d-flex align-items-center gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <label for="stock-{{ $product->id }}" class="visually-hidden">Stok {{ $product->name }}</label>
                                    <input
                                        id="stock-{{ $product->id }}"
                                        type="number"
                                        name="stock"
                                        min="0"
                                        value="{{ $product->stock }}"
                                        class="form-control form-control-sm text-center"
                                        style="width: 74px; min-height: 36px;"
                                    >
                                    <button type="submit" class="btn btn-sm btn-bn-outline" style="min-height: 36px;">Simpan</button>
                                </form>
                            </td>
                            <td>
                                <span class="badge {{ $product->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $product->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-bn-outline">Detail</a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-bn-primary">Ubah</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus atau arsipkan produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
