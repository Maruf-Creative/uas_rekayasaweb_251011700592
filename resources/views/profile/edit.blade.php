@extends('layouts.storefront')

@section('title', 'Profil Saya - BatikNusantara')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="display-6 mb-1">Profil Saya</h1>
        <p class="bn-muted mb-0">Perbarui informasi akun, nomor telepon, alamat pengiriman, dan kata sandi Anda.</p>
    </div>
    @if (auth()->user()->isCustomer())
        <a href="{{ route('customer.dashboard') }}" class="btn btn-bn-outline">Kembali ke Dashboard</a>
    @else
        <a href="{{ route('admin.dashboard') }}" class="btn btn-bn-outline">Kembali ke Dashboard Admin</a>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="bn-surface-card p-4">
            <h2 class="h4 mb-3">Informasi Pribadi &amp; Alamat</h2>

            @if (session('status') === 'profile-updated')
                <div class="alert alert-success rounded-3 mb-3">Profil berhasil diperbarui.</div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                    <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat Email</label>
                    <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold">Nomor Telepon</label>
                    <input id="phone" name="phone" type="text" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="address" class="form-label fw-semibold">Alamat Pengiriman Utama</label>
                    <textarea id="address" name="address" rows="3" class="form-control @error('address') is-invalid @enderror" placeholder="Alamat lengkap pengiriman">{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-bn-dark">Simpan Perubahan Profil</button>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="bn-surface-card p-4 mb-4">
            <h2 class="h4 mb-3">Ubah Kata Sandi</h2>

            @if (session('status') === 'password-updated')
                <div class="alert alert-success rounded-3 mb-3">Kata sandi berhasil diperbarui.</div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('put')

                <div class="mb-3">
                    <label for="update_password_current_password" class="form-label fw-semibold">Kata Sandi Saat Ini</label>
                    <input id="update_password_current_password" name="current_password" type="password" class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif" autocomplete="current-password">
                    @if ($errors->updatePassword->has('current_password'))
                        <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="update_password_password" class="form-label fw-semibold">Kata Sandi Baru</label>
                    <input id="update_password_password" name="password" type="password" class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif" autocomplete="new-password">
                    @if ($errors->updatePassword->has('password'))
                        <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
                    @endif
                </div>

                <div class="mb-4">
                    <label for="update_password_password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                    <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-bn-primary w-100">Perbarui Kata Sandi</button>
            </form>
        </div>

        <div class="bn-surface-card p-4">
            <h2 class="h5 mb-2 text-danger">Hapus Akun</h2>
            <p class="small bn-muted mb-3">Menghapus akun akan menghilangkan akses login Anda secara permanen.</p>

            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')

                <div class="mb-3">
                    <label for="delete_account_password" class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                    <input id="delete_account_password" name="password" type="password" class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif" placeholder="Masukkan kata sandi Anda" required>
                    @if ($errors->userDeletion->has('password'))
                        <div class="invalid-feedback">{{ $errors->userDeletion->first('password') }}</div>
                    @endif
                </div>

                <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Yakin ingin menghapus akun Anda secara permanen?')">Hapus Akun Saya</button>
            </form>
        </div>
    </div>
</div>
@endsection
