@extends('layouts.storefront')

@section('title', 'Dashboard Pelanggan - BatikNusantara')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="display-6 mb-1">Halo, {{ $user->name }}</h1>
        <p class="bn-muted mb-0">Kelola keranjang belanja, pantau status pesanan, dan perbarui alamat pengiriman Anda.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('products.index') }}" class="btn btn-bn-dark">Belanja Batik</a>
        <a href="{{ route('profile.edit') }}" class="btn btn-bn-outline">Profil Saya</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="bn-surface-card p-4 h-100">
            <div class="small bn-muted mb-1">Total Pesanan</div>
            <div class="display-6 fw-bold" data-metric="total_orders">{{ $totalOrders }}</div>
            <a href="{{ route('customer.orders.index') }}" class="small text-decoration-none fw-semibold" style="color: var(--bn-brown);">
                Lihat riwayat pesanan
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="bn-surface-card p-4 h-100">
            <div class="small bn-muted mb-1">Pesanan Berjalan</div>
            <div class="display-6 fw-bold" data-metric="active_orders">{{ $activeOrders }}</div>
            <div class="small bn-muted">Menunggu, diproses, atau sedang dikirim</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="bn-surface-card p-4 h-100">
            <div class="small bn-muted mb-1">Pesanan Selesai</div>
            <div class="display-6 fw-bold">{{ $completedOrders }}</div>
            <a href="{{ route('cart.index') }}" class="small text-decoration-none fw-semibold" style="color: var(--bn-brown);">
                Buka keranjang ({{ $cartItemCount ?? 0 }} item)
            </a>
        </div>
    </div>
</div>

<div class="bn-surface-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Pesanan Terbaru</h2>
        <a href="{{ route('customer.orders.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--bn-brown);">
            Semua Pesanan
        </a>
    </div>

    @if ($recentOrders->isEmpty())
        <div class="text-center py-4">
            <p class="bn-muted mb-3">Anda belum memiliki riwayat transaksi di BatikNusantara.</p>
            <a href="{{ route('products.index') }}" class="btn btn-bn-dark">Pilih Produk Pertama Anda</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nomor Pesanan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentOrders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->order_number }}</td>
                            <td class="small bn-muted">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td class="fw-semibold">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                            <td><x-status-badge type="payment" :status="$order->payment_status" /></td>
                            <td><x-status-badge type="order" :status="$order->order_status" /></td>
                            <td class="text-end">
                                <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-sm btn-bn-outline">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<div class="bn-surface-card p-4 mt-4" data-api-dashboard data-api-endpoint="/api/v1/dashboard/summary" data-role="customer">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="h4 mb-0">Koleksi Terbaru untuk Anda (Live API)</h2>
            <p class="small bn-muted mb-0">Dimuat langsung melalui endpoint <code>/api/v1/dashboard/summary</code>.</p>
        </div>
        <button type="button" class="btn btn-sm btn-bn-outline" data-api-refresh>
            Segarkan Data API
        </button>
    </div>

    <div data-api-status class="mb-3"></div>
    <div class="row g-3" data-api-products></div>
</div>
@endsection
