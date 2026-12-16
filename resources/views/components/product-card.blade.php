@props(['product'])

<article class="bn-product-card">
    <a href="{{ route('products.show', $product) }}" class="bn-product-thumb d-block">
        <img
            src="{{ $product->image_url ?? asset('images/hero-batik.jpg') }}"
            alt="{{ $product->name }}"
            width="400"
            height="500"
            loading="lazy"
        >
    </a>

    <div class="d-flex flex-column flex-grow-1 px-1">
        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
            <span class="small bn-muted">{{ $product->category?->name ?? 'Koleksi Batik' }}</span>
            @if ($product->stock <= 0)
                <span class="badge text-bg-danger">Stok Habis</span>
            @elseif ($product->stock <= 5)
                <span class="badge text-bg-warning text-dark">Sisa {{ $product->stock }}</span>
            @endif
        </div>

        <h3 class="h5 mb-2">
            <a href="{{ route('products.show', $product) }}" class="bn-product-title">
                {{ $product->name }}
            </a>
        </h3>

        <div class="mt-auto pt-2">
            <div class="bn-price mb-3">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</div>

            <div class="d-flex gap-2">
                @auth
                    @if (auth()->user()->isCustomer() && $product->stock > 0)
                        <form action="{{ route('cart.store') }}" method="POST" class="flex-grow-1">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-bn-dark w-100">
                                Tambah Keranjang
                            </button>
                        </form>
                    @else
                        <a href="{{ route('products.show', $product) }}" class="btn btn-bn-dark w-100">
                            Lihat Detail
                        </a>
                    @endif
                @else
                    <a href="{{ route('products.show', $product) }}" class="btn btn-bn-dark w-100">
                        Lihat Detail
                    </a>
                @endauth
            </div>
        </div>
    </div>
</article>
