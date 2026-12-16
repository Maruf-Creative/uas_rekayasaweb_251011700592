@extends('layouts.admin')

@section('title', 'Dashboard Admin - BatikNusantara')
@section('page_title', 'Dashboard Admin')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-xl">
        <div class="bn-surface-card p-3 h-100">
            <div class="small bn-muted">Total Produk</div>
            <div class="fs-3 fw-bold mt-1" data-metric="total_products">{{ $totalProducts }}</div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="bn-surface-card p-3 h-100">
            <div class="small bn-muted">Total Kategori</div>
            <div class="fs-3 fw-bold mt-1">{{ $totalCategories }}</div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="bn-surface-card p-3 h-100">
            <div class="small bn-muted">Total Pelanggan</div>
            <div class="fs-3 fw-bold mt-1">{{ $totalCustomers }}</div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="bn-surface-card p-3 h-100">
            <div class="small bn-muted">Total Pesanan</div>
            <div class="fs-3 fw-bold mt-1" data-metric="total_orders">{{ $totalOrders }}</div>
        </div>
    </div>
    <div class="col-12 col-xl-3">
        <div class="bn-surface-card p-3 h-100" style="background-color: var(--bn-dark); color: var(--bn-white);">
            <div class="small" style="color: var(--bn-beige);">Total Pendapatan Aktif</div>
            <div class="fs-3 fw-bold mt-1" data-metric="total_revenue">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="bn-surface-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h4 mb-0">Pendapatan Harian (14 Hari Terakhir)</h2>
                <a href="{{ route('admin.reports.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--bn-brown);">
                    Buka Laporan Lengkap
                </a>
            </div>
            @if ($dailySales->isEmpty())
                <div class="py-5 text-center bn-muted">Belum ada data penjualan pada 14 hari terakhir.</div>
            @else
                <div style="position: relative; height: 280px;">
                    <canvas id="adminSalesChart" aria-label="Grafik pendapatan penjualan harian"></canvas>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="bn-surface-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h4 mb-0">Stok Menipis</h2>
                <a href="{{ route('admin.products.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--bn-brown);">
                    Kelola Produk
                </a>
            </div>

            @if ($lowStockProducts->isEmpty())
                <p class="bn-muted small mb-0">Seluruh produk memiliki stok di atas 5 unit.</p>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach ($lowStockProducts as $item)
                        <div class="d-flex justify-content-between align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--bn-border) !important;">
                            <div>
                                <a href="{{ route('admin.products.edit', $item) }}" class="fw-semibold text-decoration-none text-dark d-block">
                                    {{ $item->name }}
                                </a>
                                <span class="small bn-muted">{{ $item->sku }}</span>
                            </div>
                            <span class="badge {{ $item->stock === 0 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                Sisa {{ $item->stock }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<div class="bn-surface-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Pesanan Terbaru</h2>
        <a href="{{ route('admin.orders.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--bn-brown);">
            Lihat Semua Pesanan
        </a>
    </div>

    @if ($recentOrders->isEmpty())
        <p class="bn-muted mb-0">Belum ada pesanan masuk.</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nomor Pesanan</th>
                        <th>Pelanggan</th>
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
                            <td>{{ $order->user?->name ?? $order->recipient_name }}</td>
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
    @endif
</div>
<div class="bn-surface-card p-4 mt-4" data-api-dashboard data-api-endpoint="/api/v1/dashboard/summary" data-role="admin">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="h4 mb-0">Produk Terbaru (Live REST API)</h2>
            <p class="small bn-muted mb-0">Data diambil secara dinamis dari <code>/api/v1/dashboard/summary</code>.</p>
        </div>
        <button type="button" class="btn btn-sm btn-bn-outline" data-api-refresh>
            Segarkan Data API
        </button>
    </div>

    <div data-api-status class="mb-3"></div>
    <div class="row g-3" data-api-products></div>
</div>
@endsection

@push('scripts')
@if ($dailySales->isNotEmpty())
<script type="module">
    const canvas = document.getElementById('adminSalesChart');
    if (canvas && window.Chart) {
        const labels = @json($dailySales->pluck('date'));
        const revenues = @json($dailySales->pluck('revenue')->map(fn ($v) => (float) $v));

        new window.Chart(canvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: revenues,
                    backgroundColor: '#754A32',
                    borderRadius: 8,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                    },
                },
            },
        });
    }
</script>
@endif
@endpush
