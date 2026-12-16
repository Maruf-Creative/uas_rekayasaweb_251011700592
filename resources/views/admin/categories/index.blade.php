@extends('layouts.admin')

@section('title', 'Manajemen Kategori - BatikNusantara')
@section('page_title', 'Manajemen Kategori')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <p class="bn-muted mb-0">Kelola pengelompokan koleksi produk BatikNusantara.</p>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-bn-dark">Tambah Kategori</a>
</div>

<form method="GET" action="{{ route('admin.categories.index') }}" class="bn-surface-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-9">
            <label for="q" class="form-label small fw-semibold">Cari Kategori</label>
            <input id="q" type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama kategori atau slug...">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-bn-primary flex-grow-1">Cari</button>
            @if (request('q'))
                <a href="{{ route('admin.categories.index') }}" class="btn btn-bn-outline">Reset</a>
            @endif
        </div>
    </div>
</form>

<div class="bn-surface-card p-4">
    @if ($categories->isEmpty())
        <div class="text-center py-4">
            <p class="bn-muted mb-3">Belum ada kategori terdaftar atau sesuai pencarian.</p>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-bn-dark">Buat Kategori Pertama</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Jumlah Produk</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>
                                <a href="{{ route('admin.categories.show', $category) }}" class="fw-semibold text-decoration-none text-dark">
                                    {{ $category->name }}
                                </a>
                            </td>
                            <td class="small bn-muted">{{ $category->slug }}</td>
                            <td>{{ $category->products_count }} produk</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.categories.show', $category) }}" class="btn btn-sm btn-bn-outline">Detail</a>
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-bn-primary">Ubah</a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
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
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection
