@extends('layouts.storefront')

@section('title', 'Keranjang Belanja - BatikNusantara')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="display-6 mb-1">Keranjang Belanja</h1>
        <p class="bn-muted mb-0">Periksa jumlah produk sebelum melanjutkan ke halaman checkout.</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-bn-outline">Lanjut Belanja</a>
</div>

@if ($items->isEmpty())
    <div class="bn-surface-card p-5 text-center">
        <h2 class="h4 mb-2">Keranjang belanja Anda masih kosong</h2>
        <p class="bn-muted mb-4">Tambahkan kemeja, dress, atau kain batik pilihan Anda ke keranjang untuk memulai pemesanan.</p>
        <a href="{{ route('products.index') }}" class="btn btn-bn-dark">Lihat Katalog Produk</a>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="bn-surface-card p-3 p-md-4">
                <div class="d-flex flex-column gap-3">
                    @foreach ($items as $item)
                        @php
                            $product = $item->product;
                            $subtotal = (float) $product->price * $item->quantity;
                        @endphp
                        <div class="row g-3 align-items-center pb-3 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color: var(--bn-border) !important;">
                            <div class="col-3 col-sm-2">
                                <a href="{{ route('products.show', $product) }}" class="d-block rounded-3 overflow-hidden" style="aspect-ratio: 4 / 5;">
                                    <img
                                        src="{{ $product->image_url ?? asset('images/hero-batik.jpg') }}"
                                        alt="{{ $product->name }}"
                                        class="w-100 h-100"
                                        style="object-fit: cover; object-position: center top;"
                                        width="120"
                                        height="150"
                                    >
                                </a>
                            </div>

                            <div class="col-9 col-sm-4">
                                <div class="small bn-muted">{{ $product->category?->name }}</div>
                                <a href="{{ route('products.show', $product) }}" class="fw-semibold text-decoration-none text-dark d-block">
                                    {{ $product->name }}
                                </a>
                                <div class="small bn-muted mt-1">
                                    Harga: Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                </div>
                                <div class="small bn-muted">Stok tersisa: {{ $product->stock }}</div>
                            </div>

                            <div class="col-7 col-sm-3">
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="d-flex align-items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="qty-{{ $item->id }}" class="visually-hidden">Jumlah {{ $product->name }}</label>
                                    <input
                                        id="qty-{{ $item->id }}"
                                        type="number"
                                        name="quantity"
                                        value="{{ $item->quantity }}"
                                        min="1"
                                        max="{{ max(1, $product->stock) }}"
                                        class="form-control text-center"
                                        style="max-width: 80px;"
                                    >
                                    <button type="submit" class="btn btn-sm btn-bn-outline">Ubah</button>
                                </form>
                            </div>

                            <div class="col-5 col-sm-3 text-end">
                                <div class="fw-bold mb-2">Rp {{ number_format($subtotal, 0, ',', '.') }}</div>
                                <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="bn-surface-card p-4">
                <h2 class="h4 mb-3">Ringkasan Belanja</h2>
                <div class="d-flex justify-content-between mb-2">
                    <span class="bn-muted">Jumlah Barang</span>
                    <span class="fw-semibold">{{ $items->sum('quantity') }} unit</span>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-3 border-top mb-4" style="border-color: var(--bn-border) !important;">
                    <span class="fw-semibold">Total Belanja</span>
                    <span class="fs-5 fw-bold" style="color: var(--bn-brown);">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>
                <a href="{{ route('checkout.index') }}" class="btn btn-bn-dark w-100">
                    Lanjut ke Checkout
                </a>
            </div>
        </div>
    </div>
@endif
@endsection
