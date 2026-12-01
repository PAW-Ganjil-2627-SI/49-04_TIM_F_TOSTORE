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
                        alt="{{ $product->name }}">
                    @else
                    <span>Tidak ada gambar</span>
                    @endif
                </div>

                <div class="cart-item-info">
                    <h3>{{ $product->name }}</h3>

                    <p class="cart-item-price">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <div class="cart-quantity-control">
                        <form action="{{ route('customer.cart.update', $product->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="quantity" value="{{ max(1, $quantity - 1) }}">
                            <button type="submit" {{ $quantity <= 1 ? 'disabled' : '' }}>−</button>
                        </form>

                        <span>{{ $quantity }}</span>

                        <form action="{{ route('customer.cart.update', $product->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="quantity" value="{{ $quantity + 1 }}">
                            <button type="submit">+</button>
                        </form>
                    </div>

                    <form action="{{ route('customer.cart.destroy', $product->id) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cart-remove-button">Hapus Produk</button>
                    </form>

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

            <a href="{{ route('customer.checkout') }}" class="checkout-button">
                Lanjut ke Checkout
            </a>

            <p>Fitur checkout akan dihubungkan pada tahap berikutnya.</p>
        </div>

    </div>
    @endif

</div>
@endsection