@extends('layouts.storefront')

@section('title', 'Tentang Kami - BatikNusantara')

@section('content')
<div class="row g-4 align-items-center mb-5">
    <div class="col-lg-6">
        <h1 class="display-5 mb-3">Tentang BatikNusantara</h1>
        <p class="lead bn-muted mb-3">
            BatikNusantara hadir untuk mempertemukan karya pengrajin batik lokal dengan kebutuhan busana modern masyarakat Indonesia.
        </p>
        <p class="mb-3">
            Berawal dari usaha keluarga di Surakarta, kami bekerja sama langsung dengan pembatik tulis dan cap dari Solo, Yogyakarta, Pekalongan, dan Cirebon. Setiap produk melalui pemeriksaan kerapian jahitan, kepekatan pewarnaan sogan, serta kenyamanan bahan katun primisima dan sutera.
        </p>
        <p class="mb-4">
            Seluruh koleksi tersedia mulai dari kemeja batik pria, dress wanita, set batik couple untuk acara keluarga, luaran kimono, hingga lembaran kain batik tulis.
        </p>
        <a href="{{ route('products.index') }}" class="btn btn-bn-dark">Lihat Seluruh Koleksi</a>
    </div>

    <div class="col-lg-6">
        <div class="rounded-4 overflow-hidden" style="aspect-ratio: 16 / 10;">
            <img
                src="{{ asset('images/hero-batik.jpg') }}"
                alt="Koleksi busana batik tulis dan cap BatikNusantara"
                class="w-100 h-100"
                style="object-fit: cover; object-position: center 20%;"
                width="1408"
                height="768"
                fetchpriority="high"
            >
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="bn-surface-card p-4 h-100">
            <h2 class="h4 mb-2">Bahan Katun Primisima</h2>
            <p class="bn-muted small mb-0">
                Menggunakan kain katun serat rapat yang halus, sejuk di kulit, dan menyerap keringat dengan baik untuk aktivitas sepanjang hari.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bn-surface-card p-4 h-100">
            <h2 class="h4 mb-2">Filosofi Motif Klasik</h2>
            <p class="bn-muted small mb-0">
                Menjaga pakem motif tradisional seperti Parang, Kawung, Sekar Jagad, Truntum, dan Sido Mukti dengan potongan busana masa kini.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bn-surface-card p-4 h-100">
            <h2 class="h4 mb-2">Dukungan UMKM Perajin</h2>
            <p class="bn-muted small mb-0">
                Setiap pembelian membantu keberlanjutan bengkel batik rumahan di Jawa Tengah agar regenerasi pembatik terus berjalan.
            </p>
        </div>
    </div>
</div>
@endsection
