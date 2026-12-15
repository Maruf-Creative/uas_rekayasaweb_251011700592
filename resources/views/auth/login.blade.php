@extends('layouts.storefront')

@section('title', 'Masuk - BatikNusantara')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-5">
        <div class="bn-surface-card p-4 p-md-5">
            <h1 class="h2 mb-2">Masuk ke Akun Anda</h1>
            <p class="bn-muted mb-4">Silakan masuk untuk mengelola keranjang belanja, checkout, dan memantau pesanan batik Anda.</p>

            @if (session('status'))
                <div class="alert alert-success rounded-3 mb-3" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="email@example.com"
                        required
                        autofocus
                        autocomplete="username"
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        required
                        autocomplete="current-password"
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                        <label for="remember_me" class="form-check-label small">Ingat saya</label>
                    </div>

                    @if (Route::has('password.request'))
                        <a class="small text-decoration-none" style="color: var(--bn-brown);" href="{{ route('password.request') }}">
                            Lupa kata sandi?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn btn-bn-dark w-100 mb-3">Masuk Sekarang</button>

                <p class="text-center small bn-muted mb-0">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: var(--bn-brown);">
                        Daftar sebagai pelanggan
                    </a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
