@extends('layouts.storefront')

@section('title', 'Lupa Kata Sandi - BatikNusantara')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-5">
        <div class="bn-surface-card p-4 p-md-5">
            <h1 class="h2 mb-2">Atur Ulang Kata Sandi</h1>
            <p class="bn-muted mb-4">Masukkan alamat email akun Anda untuk menerima tautan pembaruan kata sandi.</p>

            @if (session('status'))
                <div class="alert alert-success rounded-3 mb-3">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-4">
                    <label for="email" class="form-label fw-semibold">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-bn-dark w-100">Kirim Tautan Atur Ulang</button>
            </form>
        </div>
    </div>
</div>
@endsection
