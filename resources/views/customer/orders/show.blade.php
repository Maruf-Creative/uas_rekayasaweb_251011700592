@extends('layouts.storefront')

@section('title', 'Detail Pesanan '.$order->order_number.' - BatikNusantara')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="display-6 mb-1">Pesanan {{ $order->order_number }}</h1>
        <p class="bn-muted mb-0">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
    </div>
    <a href="{{ route('customer.orders.index') }}" class="btn btn-bn-outline">Kembali ke Riwayat</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="bn-surface-card p-4">
            <h2 class="h4 mb-3">Daftar Produk Dipesan</h2>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga Satuan</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $item->product_name }}</div>
                                    @if ($item->product)
                                        <span class="small bn-muted">SKU: {{ $item->product->sku }}</span>
                                    @endif
                                </td>
                                <td>Rp {{ number_format((float) $item->product_price, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end fw-semibold">
                                    Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-semibold">Total Pembayaran</td>
                            <td class="text-end fs-5 fw-bold" style="color: var(--bn-brown);">
                                Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="bn-surface-card p-4 mb-3">
            <h2 class="h5 mb-3">Status Transaksi</h2>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small bn-muted">Status Pesanan</span>
                <x-status-badge type="order" :status="$order->order_status" />
            </div>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small bn-muted">Status Pembayaran</span>
                <x-status-badge type="payment" :status="$order->payment_status" />
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <span class="small bn-muted">Metode Pembayaran</span>
                <span class="small fw-semibold">
                    {{ \App\Models\Order::PAYMENT_METHODS[$order->payment_method] ?? $order->payment_method }}
                </span>
            </div>

            @if ($order->payment_method === \App\Models\Order::PAYMENT_BANK_TRANSFER && $order->payment_status === \App\Models\Order::PAYMENT_STATUS_PENDING)
                <div class="alert alert-light border mt-3 mb-0 small">
                    <div class="fw-semibold mb-1">Instruksi Transfer Bank Manual:</div>
                    Silakan transfer sebesar <strong>Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</strong> ke Rekening BCA 1234567890 a.n. BatikNusantara, lalu kirim bukti transfer ke halo@batiknusantara.id.
                </div>
            @endif
        </div>

        <div class="bn-surface-card p-4">
            <h2 class="h5 mb-3">Alamat Pengiriman</h2>
            <div class="fw-semibold">{{ $order->recipient_name }}</div>
            <div class="small bn-muted mb-2">{{ $order->recipient_phone }}</div>
            <p class="small mb-0">{{ $order->shipping_address }}</p>
            @if ($order->notes)
                <hr class="my-3">
                <div class="small bn-muted">Catatan: {{ $order->notes }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
