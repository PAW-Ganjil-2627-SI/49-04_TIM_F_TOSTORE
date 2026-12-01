@extends('customer.layouts.app')

@section('title', $product->name)

@section('content')
<div class="product-detail-container">

    <a href="{{ route('customer.products.index') }}" class="detail-back">
        &larr; Kembali ke Katalog
    </a>

    <div class="product-detail-card">

        <div class="detail-image">
            @if ($product->images->isNotEmpty())
            <img
                src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                alt="{{ $product->name }}">
            @else
            <div class="detail-no-image">
                Gambar Produk Belum Tersedia
            </div>
            @endif
        </div>

        <div class="detail-information">

            <p class="detail-category">
                {{ $product->category->name ?? 'Tanpa Kategori' }}
            </p>

            <h1>{{ $product->name }}</h1>

            <p class="detail-brand">
                Merek: {{ $product->brand->name ?? 'Tidak tersedia' }}
            </p>

            <div class="detail-price">
                Rp{{ number_format($product->price, 0, ',', '.') }}
            </div>

            <div class="detail-divider"></div>

            <h3>Deskripsi Produk</h3>

            <p class="detail-description">
                {{ $product->description ?: 'Belum ada deskripsi untuk produk ini.' }}
            </p>

            <div class="detail-divider"></div>

            <div class="detail-specification">
                <div>
                    <span>SKU</span>
                    <strong>{{ $product->sku ?: '-' }}</strong>
                </div>

                <div>
                    <span>Berat</span>
                    <strong>{{ $product->weight ? $product->weight . ' gram' : '-' }}</strong>
                </div>

                <div>
                    <span>Kategori</span>
                    <strong>{{ $product->category->name ?? '-' }}</strong>
                </div>

                <div>
                    <span>Merek</span>
                    <strong>{{ $product->brand->name ?? '-' }}</strong>
                </div>
            </div>

            <form action="{{ route('customer.cart.store') }}" method="POST">
                @csrf

                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div class="detail-quantity">
                    <label for="quantity">Jumlah:</label>
                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        value="1"
                        min="1"
                        required>
                </div>

                <button type="submit" class="detail-cart-button">
                    Tambah ke Keranjang
                </button>
            </form>

            <p class="detail-cart-note">
                Fitur keranjang akan diaktifkan pada tahap berikutnya.
            </p>

        </div>
    </div>
</div>
@endsection