@extends('layouts.storefront')

@section('title', 'Checkout - BatikNusantara')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="display-6 mb-1">Checkout Pesanan</h1>
        <p class="bn-muted mb-0">Lengkapi data penerima dan pilih metode pembayaran untuk menyelesaikan transaksi.</p>
    </div>
    <a href="{{ route('cart.index') }}" class="btn btn-bn-outline">Kembali ke Keranjang</a>
</div>

<form action="{{ route('checkout.store') }}" method="POST">
    @csrf
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="bn-surface-card p-4">
                <h2 class="h4 mb-3">Data Pengiriman &amp; Pembayaran</h2>

                <div class="mb-3">
                    <label for="recipient_name" class="form-label fw-semibold">Nama Penerima</label>
                    <input
                        id="recipient_name"
                        type="text"
                        name="recipient_name"
                        value="{{ old('recipient_name', $user->name) }}"
                        class="form-control @error('recipient_name') is-invalid @enderror"
                        required
                    >
                    @error('recipient_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="recipient_phone" class="form-label fw-semibold">Nomor Telepon Penerima</label>
                    <input
                        id="recipient_phone"
                        type="text"
                        name="recipient_phone"
                        value="{{ old('recipient_phone', $user->phone) }}"
                        class="form-control @error('recipient_phone') is-invalid @enderror"
                        placeholder="08xxxxxxxxxx"
                        required
                    >
                    @error('recipient_phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="shipping_address" class="form-label fw-semibold">Alamat Pengiriman Lengkap</label>
                    <textarea
                        id="shipping_address"
                        name="shipping_address"
                        rows="3"
                        class="form-control @error('shipping_address') is-invalid @enderror"
                        required
                    >{{ old('shipping_address', $user->address) }}</textarea>
                    @error('shipping_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="payment_method" class="form-label fw-semibold">Metode Pembayaran</label>
                    <select id="payment_method" name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                        @foreach ($paymentMethods as $key => $label)
                            <option value="{{ $key }}" @selected(old('payment_method', 'bank_transfer') === $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('payment_method')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-0">
                    <label for="notes" class="form-label fw-semibold">Catatan Pesanan (Opsional)</label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="2"
                        class="form-control @error('notes') is-invalid @enderror"
                        placeholder="Contoh: Pilih ukuran L atau sertakan catatan pengiriman"
                    >{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="bn-surface-card p-4">
                <h2 class="h4 mb-3">Ringkasan Pembelian</h2>

                <div class="d-flex flex-column gap-3 mb-4">
                    @foreach ($items as $item)
                        @php
                            $subtotal = (float) $item->product->price * $item->quantity;
                        @endphp
                        <div class="d-flex justify-content-between align-items-start gap-2 pb-2 border-bottom" style="border-color: var(--bn-border) !important;">
                            <div>
                                <div class="fw-semibold">{{ $item->product->name }}</div>
                                <div class="small bn-muted">
                                    {{ $item->quantity }} x Rp {{ number_format((float) $item->product->price, 0, ',', '.') }}
                                </div>
                            </div>
                            <div class="fw-semibold text-nowrap">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-semibold">Total Pembayaran</span>
                    <span class="fs-4 fw-bold" style="color: var(--bn-brown);">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>

                <button type="submit" class="btn btn-bn-dark w-100">
                    Buat Pesanan Sekarang
                </button>
            </div>
        </div>
    </div>
</form>
@endsection
