@extends('layouts.storefront')

@section('title', 'Verifikasi Email - BatikNusantara')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-6">
        <div class="bn-surface-card p-4 p-md-5">
            <h1 class="h2 mb-2">Verifikasi Alamat Email</h1>
            <p class="bn-muted mb-4">Silakan klik tautan verifikasi yang telah dikirim ke alamat email Anda. Jika belum menerima email, Anda dapat mengirim ulang tautan di bawah.</p>

            @if (session('status') === 'verification-link-sent')
                <div class="alert alert-success rounded-3 mb-3">
                    Tautan verifikasi baru telah dikirim ke alamat email Anda.
                </div>
            @endif

            <div class="d-flex flex-wrap justify-content-between gap-2">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-bn-dark">Kirim Ulang Email Verifikasi</button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-bn-outline">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
