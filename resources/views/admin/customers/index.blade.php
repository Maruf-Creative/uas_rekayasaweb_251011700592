@extends('layouts.admin')

@section('title', 'Manajemen Pelanggan - BatikNusantara')
@section('page_title', 'Manajemen Pelanggan')

@section('content')
<form method="GET" action="{{ route('admin.customers.index') }}" class="bn-surface-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-9">
            <label for="q" class="form-label small fw-semibold">Cari Pelanggan</label>
            <input id="q" type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama, email, atau nomor telepon...">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-bn-primary flex-grow-1">Cari</button>
            @if (request('q'))
                <a href="{{ route('admin.customers.index') }}" class="btn btn-bn-outline">Reset</a>
            @endif
        </div>
    </div>
</form>

<div class="bn-surface-card p-4">
    @if ($customers->isEmpty())
        <p class="bn-muted text-center py-4 mb-0">Belum ada pelanggan yang terdaftar atau sesuai pencarian.</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Jumlah Pesanan</th>
                        <th>Total Belanja</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $customer)
                        <tr>
                            <td class="fw-semibold">{{ $customer->name }}</td>
                            <td class="small">{{ $customer->email }}</td>
                            <td class="small bn-muted">{{ $customer->phone ?? '-' }}</td>
                            <td>{{ $customer->orders_count }} pesanan</td>
                            <td class="fw-semibold">Rp {{ number_format((float) ($customer->total_spent ?? 0), 0, ',', '.') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-bn-outline">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $customers->links() }}
        </div>
    @endif
</div>
@endsection
