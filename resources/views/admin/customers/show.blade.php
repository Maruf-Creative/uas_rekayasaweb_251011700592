@extends('layouts.admin')

@section('title', 'Detail Pelanggan - BatikNusantara')
@section('page_title', 'Detail Pelanggan')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.customers.index') }}" class="btn btn-bn-outline">Kembali ke Daftar Pelanggan</a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="bn-surface-card p-4">
            <h2 class="h4 mb-3">{{ $customer->name }}</h2>
            <dl class="mb-0 small">
                <dt class="bn-muted fw-normal">Email</dt>
                <dd class="fw-semibold mb-3">{{ $customer->email }}</dd>

                <dt class="bn-muted fw-normal">Nomor Telepon</dt>
                <dd class="fw-semibold mb-3">{{ $customer->phone ?? '-' }}</dd>

                <dt class="bn-muted fw-normal">Alamat</dt>
                <dd class="mb-3">{{ $customer->address ?? '-' }}</dd>

                <dt class="bn-muted fw-normal">Terdaftar Sejak</dt>
                <dd class="mb-0">{{ $customer->created_at->format('d M Y') }}</dd>
            </dl>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="bn-surface-card p-4">
            <h2 class="h4 mb-3">Riwayat Pesanan Pelanggan</h2>
            @if ($orders->isEmpty())
                <p class="bn-muted mb-0">Pelanggan ini belum memiliki pesanan.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nomor Pesanan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td class="fw-semibold">{{ $order->order_number }}</td>
                                    <td class="small bn-muted">{{ $order->created_at->format('d M Y') }}</td>
                                    <td class="fw-semibold">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                                    <td><x-status-badge type="order" :status="$order->order_status" /></td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-bn-outline">Lihat</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $orders->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
