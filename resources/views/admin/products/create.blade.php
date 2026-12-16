@extends('layouts.admin')

@section('title', 'Tambah Produk - BatikNusantara')
@section('page_title', 'Tambah Produk Batik')

@section('content')
<div class="bn-surface-card p-4" style="max-width: 820px;">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            <div class="col-md-8">
                <label for="name" class="form-label fw-semibold">Nama Produk</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4">
                <label for="sku" class="form-label fw-semibold">SKU</label>
                <input id="sku" type="text" name="sku" value="{{ old('sku') }}" class="form-control @error('sku') is-invalid @enderror" placeholder="BN-KMP-003" required>
                @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label for="category_id" class="form-label fw-semibold">Kategori</label>
                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">Pilih Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label for="size" class="form-label fw-semibold">Ukuran</label>
                <input id="size" type="text" name="size" value="{{ old('size') }}" class="form-control @error('size') is-invalid @enderror" placeholder="S, M, L, XL" required>
                @error('size')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4">
                <label for="price" class="form-label fw-semibold">Harga (Rp)</label>
                <input id="price" type="number" name="price" min="0" step="1000" value="{{ old('price') }}" class="form-control @error('price') is-invalid @enderror" required>
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4">
                <label for="stock" class="form-label fw-semibold">Stok</label>
                <input id="stock" type="number" name="stock" min="0" value="{{ old('stock', 10) }}" class="form-control @error('stock') is-invalid @enderror" required>
                @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4">
                <label for="status" class="form-label fw-semibold">Status Produk</label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="active" @selected(old('status', 'active') === 'active')>Aktif</option>
                    <option value="inactive" @selected(old('status') === 'inactive')>Nonaktif</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label fw-semibold">Deskripsi Produk</label>
                <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <label for="image" class="form-label fw-semibold">Foto Produk (JPG, JPEG, atau PNG, Maks. 2 MB)</label>
                <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="form-control @error('image') is-invalid @enderror" required>
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-bn-dark">Simpan Produk</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-bn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
