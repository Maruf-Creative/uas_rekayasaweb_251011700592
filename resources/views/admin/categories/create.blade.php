@extends('layouts.admin')

@section('title', 'Tambah Kategori - BatikNusantara')
@section('page_title', 'Tambah Kategori')

@section('content')
<div class="bn-surface-card p-4" style="max-width: 680px;">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama Kategori</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="description" class="form-label fw-semibold">Deskripsi Kategori (Opsional)</label>
            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-bn-dark">Simpan Kategori</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-bn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
