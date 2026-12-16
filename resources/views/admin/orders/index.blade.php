@extends('layouts.admin')

@section('title', 'Manajemen Pesanan - BatikNusantara')
@section('page_title', 'Manajemen Pesanan')

@section('content')
<form method="GET" action="{{ route('admin.orders.index') }}" class="bn-surface-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="q" class="form-label small fw-semibold">Cari Pesanan / Pelanggan</label>
            <input id="q" type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nomor pesanan atau nama penerima...">
        </div>
        <div class="col-md-4">
            <label for="status" class="form-label small fw-semibold">Status Pesanan</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach (\App\Models\Order::ORDER_STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-bn-primary flex-grow-1">Filter</button>
            @if (request()->hasAny(['q', 'status']))
                <a href="{{ route('admin.orders.index') }}" class="btn btn-bn-outline">Reset</a>
            @endif
        </div>
    </div>
</form>

<div class="bn-surface-card p-4">
    @if ($orders->isEmpty())
        <p class="bn-muted text-center py-4 mb-0">Belum ada pesanan yang cocok dengan filter ini.</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nomor Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->order_number }}</td>
                            <td>
                                <div>{{ $order->user?->name ?? $order->recipient_name }}</div>
                                <span class="small bn-muted">{{ $order->recipient_phone }}</span>
                            </td>
                            <td class="small bn-muted">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td class="fw-semibold">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                            <td><x-status-badge type="payment" :status="$order->payment_status" /></td>
                            <td><x-status-badge type="order" :status="$order->order_status" /></td>
                            <td class="text-end">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-bn-outline">Kelola</a>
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
