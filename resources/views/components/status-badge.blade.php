@props(['type' => 'order', 'status'])

@php
    if ($type === 'payment') {
        $map = [
            'pending' => ['label' => 'Menunggu Pembayaran', 'class' => 'bg-warning text-dark'],
            'paid' => ['label' => 'Lunas', 'class' => 'bg-success text-white'],
            'failed' => ['label' => 'Gagal', 'class' => 'bg-danger text-white'],
        ];
    } else {
        $map = [
            'pending' => ['label' => 'Menunggu Konfirmasi', 'class' => 'bg-warning text-dark'],
            'processing' => ['label' => 'Diproses', 'class' => 'bg-info text-dark'],
            'shipped' => ['label' => 'Dikirim', 'class' => 'bg-primary text-white'],
            'completed' => ['label' => 'Selesai', 'class' => 'bg-success text-white'],
            'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-danger text-white'],
        ];
    }

    $entry = $map[$status] ?? ['label' => ucfirst((string) $status), 'class' => 'bg-secondary text-white'];
@endphp

<span class="badge {{ $entry['class'] }} px-2 py-1">{{ $entry['label'] }}</span>
