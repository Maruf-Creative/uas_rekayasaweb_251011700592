@extends('layouts.storefront')

@section('title', 'Kontak - BatikNusantara')

@section('content')
<div class="mb-4">
    <h1 class="display-5 mb-2">Hubungi BatikNusantara</h1>
    <p class="bn-muted mb-0">Informasi alamat galeri, layanan pelanggan, dan jam operasional kami.</p>
</div>

<div class="row g-4">
    <div class="col-md-6 col-lg-4">
        <div class="bn-surface-card p-4 h-100">
            <h2 class="h4 mb-3">Galeri &amp; Alamat Usaha</h2>
            <p class="mb-2 fw-semibold">BatikNusantara Surakarta</p>
            <p class="bn-muted mb-0">
                Jl. Slamet Riyadi No. 214, Laweyan,<br>
                Kota Surakarta, Jawa Tengah 57142
            </p>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="bn-surface-card p-4 h-100">
            <h2 class="h4 mb-3">Layanan Pelanggan</h2>
            <p class="small bn-muted mb-2">Konsultasi ukuran, ketersediaan motif, atau konfirmasi transfer manual:</p>
            <ul class="list-unstyled mb-0">
                <li class="mb-2">
                    <span class="small bn-muted d-block">Email</span>
                    <a href="mailto:halo@batiknusantara.id" class="fw-semibold text-decoration-none" style="color: var(--bn-brown);">
                        halo@batiknusantara.id
                    </a>
                </li>
                <li>
                    <span class="small bn-muted d-block">Telepon &amp; WhatsApp</span>
                    <a href="tel:+62271712345" class="fw-semibold text-decoration-none" style="color: var(--bn-brown);">
                        +62 271 712 345
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="col-md-12 col-lg-4">
        <div class="bn-surface-card p-4 h-100">
            <h2 class="h4 mb-3">Jam Operasional</h2>
            <dl class="row mb-0 small">
                <dt class="col-6 bn-muted fw-normal">Senin - Jumat</dt>
                <dd class="col-6 fw-semibold">09.00 - 17.00 WIB</dd>
                <dt class="col-6 bn-muted fw-normal">Sabtu</dt>
                <dd class="col-6 fw-semibold">09.00 - 15.00 WIB</dd>
                <dt class="col-6 bn-muted fw-normal">Minggu &amp; Libur</dt>
                <dd class="col-6 fw-semibold">Tutup</dd>
            </dl>
        </div>
    </div>
</div>
@endsection
