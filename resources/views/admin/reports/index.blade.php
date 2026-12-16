@extends('layouts.admin')

@section('title', 'Laporan Penjualan - BatikNusantara')
@section('page_title', 'Laporan Penjualan')

@section('content')
<form method="GET" action="{{ route('admin.reports.index') }}" class="bn-surface-card p-3 p-md-4 mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <label for="start_date" class="form-label small fw-semibold">Tanggal Mulai</label>
            <input id="start_date" type="date" name="start_date" value="{{ $startDate }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label for="end_date" class="form-label small fw-semibold">Tanggal Akhir</label>
            <input id="end_date" type="date" name="end_date" value="{{ $endDate }}" class="form-control">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-bn-dark w-100">Tampilkan Rekap Periode</button>
        </div>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="bn-surface-card p-4">
            <div class="small bn-muted">Total Penjualan (Non-Batal)</div>
            <div class="display-6 fw-bold mt-1" style="color: var(--bn-brown);">
                Rp {{ number_format($totalSales, 0, ',', '.') }}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="bn-surface-card p-4">
            <div class="small bn-muted">Jumlah Transaksi</div>
            <div class="display-6 fw-bold mt-1">{{ $totalTransactions }} transaksi</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="bn-surface-card p-4 h-100">
            <h2 class="h4 mb-3">Produk Terlaris pada Periode Ini</h2>
            @if ($topProducts->isEmpty())
                <p class="bn-muted mb-0">Belum ada penjualan produk pada rentang tanggal yang dipilih.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th class="text-center">Terjual</th>
                                <th class="text-end">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($topProducts as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->product_name }}</td>
                                    <td class="text-center">{{ $item->total_qty }} unit</td>
                                    <td class="text-end fw-semibold">Rp {{ number_format((float) $item->total_revenue, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-6">
        <div class="bn-surface-card p-4 h-100">
            <h2 class="h4 mb-3">Rekap Penjualan Harian</h2>
            @if ($periodRecap->isEmpty())
                <p class="bn-muted mb-0">Belum ada transaksi pada rentang tanggal ini.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th class="text-center">Transaksi</th>
                                <th class="text-end">Total Penjualan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($periodRecap as $row)
                                <tr>
                                    <td class="fw-semibold">{{ \Carbon\Carbon::parse($row->period_date)->format('d M Y') }}</td>
                                    <td class="text-center">{{ $row->order_count }}</td>
                                    <td class="text-end fw-semibold">Rp {{ number_format((float) $row->revenue, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
