@extends('layouts.admin')

@section('title', 'Detail Pesanan '.$order->order_number.' - BatikNusantara')
@section('page_title', 'Pesanan '.$order->order_number)

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-bn-outline">Kembali ke Daftar Pesanan</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="bn-surface-card p-4 mb-4">
            <h2 class="h4 mb-3">Rincian Item Transaksi</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga Snapshot</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->product_name }}</td>
                                <td>Rp {{ number_format((float) $item->product_price, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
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

        <div class="bn-surface-card p-4">
            <h2 class="h4 mb-3">Informasi Pelanggan &amp; Pengiriman</h2>
            <dl class="row mb-0 small">
                <dt class="col-sm-4 bn-muted fw-normal">Akun Pelanggan</dt>
                <dd class="col-sm-8 fw-semibold">{{ $order->user?->name }} ({{ $order->user?->email }})</dd>

                <dt class="col-sm-4 bn-muted fw-normal">Nama Penerima</dt>
                <dd class="col-sm-8 fw-semibold">{{ $order->recipient_name }}</dd>

                <dt class="col-sm-4 bn-muted fw-normal">Telepon Penerima</dt>
                <dd class="col-sm-8">{{ $order->recipient_phone }}</dd>

                <dt class="col-sm-4 bn-muted fw-normal">Alamat Pengiriman</dt>
                <dd class="col-sm-8">{{ $order->shipping_address }}</dd>

                <dt class="col-sm-4 bn-muted fw-normal">Metode Pembayaran</dt>
                <dd class="col-sm-8">{{ \App\Models\Order::PAYMENT_METHODS[$order->payment_method] ?? $order->payment_method }}</dd>

                @if ($order->notes)
                    <dt class="col-sm-4 bn-muted fw-normal">Catatan</dt>
                    <dd class="col-sm-8">{{ $order->notes }}</dd>
                @endif
            </dl>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="bn-surface-card p-4">
            <h2 class="h4 mb-3">Perbarui Status</h2>
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <span class="small bn-muted">Status Saat Ini</span>
                <x-status-badge type="order" :status="$order->order_status" />
            </div>
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <span class="small bn-muted">Pembayaran</span>
                <x-status-badge type="payment" :status="$order->payment_status" />
            </div>

            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label for="order_status" class="form-label fw-semibold">Status Pesanan</label>
                    <select id="order_status" name="order_status" class="form-select">
                        @foreach (\App\Models\Order::ORDER_STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($order->order_status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label for="payment_status" class="form-label fw-semibold">Status Pembayaran</label>
                    <select id="payment_status" name="payment_status" class="form-select">
                        @foreach (\App\Models\Order::PAYMENT_STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($order->payment_status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                @if ($order->stock_restored)
                    <div class="alert alert-secondary small mb-3">
                        Stok produk dari pesanan ini sudah dikembalikan ke gudang.
                    </div>
                @endif

                <button type="submit" class="btn btn-bn-dark w-100">Simpan Perubahan Status</button>
            </form>
        </div>
    </div>
</div>
@endsection
