
@extends('customer.layouts.app')

@section('title', 'Beranda')

@section('content')

<div class="customer-dashboard">

    <section class="dashboard-hero">
        <div class="hero-content">
            <p class="hero-label">WELCOME TO TOSTORE</p>
            <h1>Temukan Produk Favoritmu</h1>
            <p>Belanja berbagai produk pilihan dengan mudah dan nyaman hanya di ToStore.</p>
        </div>
    </section>

    <section class="dashboard-categories">
        <div class="section-heading">
            <div>
                <h2>Kategori Pilihan</h2>
                <p>Temukan produk berdasarkan kategorinya.</p>
            </div>
        </div>

        <div class="category-list">
            @forelse($categories as $category)
                <div class="category-item">
                    <span>{{ $category->name }}</span>
                </div>
            @empty
                <p>Belum ada kategori tersedia.</p>
            @endforelse
        </div>
    </section>

    <section class="dashboard-products">
        <div class="section-heading">
            <div>
                <h2>Produk Terbaru</h2>
                <p>Jelajahi produk pilihan dari ToStore.</p>
            </div>
        </div>

        <div class="product-grid">
            @forelse($products as $product)
                <div class="product-card">
                    <div class="product-image">
                        @if($product->images->isNotEmpty())
                            <img
                                src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                alt="{{ $product->name }}"
                            >
                        @else
                            <div class="product-no-image">
                                <span>Foto belum tersedia</span>
                            </div>
                        @endif
                    </div>

                    <div class="product-info">
                        @if($product->category)
                            <span class="product-category">
                                {{ $product->category->name }}
                            </span>
                        @endif

                        <h3>{{ $product->name }}</h3>

                        @if($product->brand)
                            <p class="product-brand">{{ $product->brand->name }}</p>
                        @endif

                        <p class="product-price">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            @empty
                <p class="empty-products">Belum ada produk yang tersedia.</p>
            @endforelse
        </div>
    </section>

</div>

@endsection
