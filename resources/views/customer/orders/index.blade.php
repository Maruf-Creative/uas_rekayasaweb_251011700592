@extends('layouts.storefront')

@section('title', 'Riwayat Pesanan - BatikNusantara')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="display-6 mb-1">Riwayat Pesanan</h1>
        <p class="bn-muted mb-0">Daftar seluruh transaksi pembelian batik pada akun Anda.</p>
    </div>
    <a href="{{ route('customer.dashboard') }}" class="btn btn-bn-outline">Dashboard Saya</a>
</div>

<div class="bn-surface-card p-4">
    @if ($orders->isEmpty())
        <div class="text-center py-4">
            <h2 class="h5 mb-2">Belum ada transaksi</h2>
            <p class="bn-muted mb-3">Anda belum melakukan pemesanan apa pun.</p>
            <a href="{{ route('products.index') }}" class="btn btn-bn-dark">Jelajahi Katalog</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nomor Pesanan</th>
                        <th>Tanggal Transaksi</th>
                        <th>Jumlah Item</th>
                        <th>Total Pembayaran</th>
                        <th>Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th class="text-end">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->order_number }}</td>
                            <td class="small bn-muted">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td>{{ $order->items->sum('quantity') }} unit</td>
                            <td class="fw-semibold">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                            <td><x-status-badge type="payment" :status="$order->payment_status" /></td>
                            <td><x-status-badge type="order" :status="$order->order_status" /></td>
                            <td class="text-end">
                                <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-sm btn-bn-outline">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
