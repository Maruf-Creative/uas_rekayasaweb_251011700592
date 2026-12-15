@extends('layouts.storefront')

@section('title', 'Konfirmasi Kata Sandi - BatikNusantara')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-5">
        <div class="bn-surface-card p-4 p-md-5">
            <h1 class="h2 mb-2">Konfirmasi Kata Sandi</h1>
            <p class="bn-muted mb-4">Masukkan kembali kata sandi Anda sebelum melanjutkan tindakan sensitif ini.</p>

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-bn-dark w-100">Konfirmasi</button>
            </form>
        </div>
    </div>
</div>
@endsection
