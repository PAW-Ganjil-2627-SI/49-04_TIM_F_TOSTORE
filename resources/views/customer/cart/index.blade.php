
@extends('customer.layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="cart-container">

    <div class="cart-header">
        <h1>Keranjang Belanja</h1>
        <p>Periksa kembali produk yang ingin kamu beli.</p>
    </div>

    @if (session('success'))
        <div class="cart-alert">
            {{ session('success') }}
        </div>
    @endif

    @php
        $total = 0;
    @endphp

    @if ($products->isEmpty())
        <div class="cart-empty">
            <div class="cart-empty-icon">🛒</div>
            <h2>Keranjang Kamu Masih Kosong</h2>
            <p>Yuk, temukan produk menarik di katalog ToStore.</p>
            <a href="{{ route('customer.products.index') }}">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="cart-content">

            <div class="cart-items">
                @foreach ($products as $product)
                    @php
                        $quantity = $cart[$product->id]['quantity'];
                        $subtotal = $product->price * $quantity;
                        $total += $subtotal;
                    @endphp

                    <div class="cart-item">

                        <div class="cart-item-image">
                            @if ($product->images->isNotEmpty())
                                <img
                                    src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                    alt="{{ $product->name }}"
                                >
                            @else
                                <span>Tidak ada gambar</span>
                            @endif
                        </div>

                        <div class="cart-item-info">
                            <h3>{{ $product->name }}</h3>

                            <p class="cart-item-price">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </p>

                            <p>Jumlah: {{ $quantity }}</p>

                            <strong>
                                Subtotal:
                                Rp{{ number_format($subtotal, 0, ',', '.') }}
                            </strong>
                        </div>

                    </div>
                @endforeach
            </div>

            <div class="cart-summary">
                <h2>Ringkasan Belanja</h2>

                <div class="cart-total">
                    <span>Total Belanja</span>
                    <strong>
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </strong>
                </div>

                <button type="button" disabled>
                    Lanjut ke Checkout
                </button>

                <p>Fitur checkout akan dihubungkan pada tahap berikutnya.</p>
            </div>

        </div>
    @endif

</div>
@endsection
