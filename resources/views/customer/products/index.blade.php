@extends('customer.layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<div class="catalog-container">

    <div class="catalog-header">
        <div>
            <h1>Katalog Produk</h1>
            <p>Temukan produk yang kamu butuhkan di ToStore.</p>
        </div>
    </div>

    <form action="{{ route('customer.products.index') }}" method="GET" class="catalog-filter">
        <div class="catalog-search">
            <input
                type="text"
                name="search"
                placeholder="Cari nama produk atau SKU..."
                value="{{ request('search') }}">
            <button type="submit">Cari</button>
        </div>

        <div class="catalog-category">
            <select name="category" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="catalog-result">
        <h2>Semua Produk</h2>
        <p>{{ $products->total() }} produk ditemukan</p>
    </div>

    <div class="product-grid">

        @forelse ($products as $product)
        <a href="{{ route('customer.products.show', $product->slug) }}"
            class="product-card product-card-link">

            <div class="product-image">
                @if ($product->images->isNotEmpty())
                <img
                    src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                    alt="{{ $product->name }}">
                @else
                <div class="product-no-image">
                    Tidak ada gambar
                </div>
                @endif
            </div>

            <div class="product-info">
                <p class="product-category">
                    {{ $product->category->name ?? 'Tanpa kategori' }}
                </p>

                <h3>{{ $product->name }}</h3>

                <p class="product-price">
                    Rp{{ number_format($product->price, 0, ',', '.') }}
                </p>

                <p class="product-sku">
                    SKU: {{ $product->sku }}
                </p>
            </div>

        </a>
        @empty

        <div class="catalog-empty">
            <h3>Produk tidak ditemukan</h3>
            <p>Coba gunakan kata kunci atau kategori lainnya.</p>
        </div>
        @endforelse
    </div>

    <div class="catalog-pagination">
        {{ $products->links() }}
    </div>

</div>
@endsection