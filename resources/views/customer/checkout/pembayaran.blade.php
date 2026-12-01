@extends('customer.layouts.app')

@section('title', 'Pembayaran')

@section('content')

<div class="checkout-page">

    <div class="checkout-heading">
        <h1>Pembayaran</h1>
        <p>Periksa rincian pesanan dan pilih metode pembayaran.</p>
    </div>

    <form action="{{ route('customer.pesanan.store') }}" method="POST">
        @csrf

        <div class="checkout-container">

            <div class="checkout-left">

                <div class="checkout-card">
                    <h2>Informasi Pengiriman</h2>

                    <div class="address-box">
                        @if ($alamat)
                        <strong>{{ $alamat->nama_penerima }}</strong>
                        <span>{{ $alamat->telepon_penerima }}</span>

                        <p>
                            {{ $alamat->alamat_lengkap }},
                            {{ $alamat->kota }},
                            {{ $alamat->provinsi }},
                            {{ $alamat->kode_pos }}
                        </p>

                        <span class="address-label">
                            {{ $alamat->label }}
                            @if ($alamat->is_default)
                            (Alamat Utama)
                            @endif
                        </span>
                        @else
                        <p>Belum ada alamat pengiriman.</p>
                        <a href="{{ route('alamat.index') }}">Tambah Alamat</a>
                        @endif
                    </div>

                    <div class="payment-shipping-info">
                        <p>Jasa Ekspedisi</p>
                        <strong>{{ $namaEkspedisi }}</strong>

                        <p>Ongkos Kirim</p>
                        <strong>Rp{{ number_format($ongkir, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="checkout-card">
                    <h2>Metode Pembayaran</h2>

                    <p class="card-description">
                        Pilih metode pembayaran yang tersedia.
                    </p>

                    <div class="payment-options">

                        <label class="payment-option">
                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="Transfer Bank"
                                required>
                            <div>
                                <strong>Transfer Bank</strong>
                                <p>Melalui transfer rekening bank.</p>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="E-Wallet">
                            <div>
                                <strong>E-Wallet</strong>
                                <p>Melalui dompet digital.</p>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="COD">
                            <div>
                                <strong>Cash on Delivery (COD)</strong>
                                <p>Bayar ketika pesanan diterima.</p>
                            </div>
                        </label>

                    </div>

                    @error('metode_pembayaran')
                    <p class="error-message">{{ $message }}</p>
                    @enderror

                    <p class="simulation-note">
                        Metode pembayaran ini merupakan simulasi untuk keperluan proyek.
                    </p>
                </div>

            </div>

            <div class="checkout-right">

                <div class="checkout-card order-summary">
                    <h2>Ringkasan Pembayaran</h2>

                    @php
                    $cart = session()->get('cart', []);
                    $productIds = array_keys($cart);

                    $products = \App\Models\Product::with('images')
                    ->whereIn('id', $productIds)
                    ->where('status', 'active')
                    ->get();
                    $diskon = 0;

                    if ($subtotal > 100000) {
                    $diskon = max($subtotal * 0.20, 20000);
                    }

                    $total = $subtotal - $diskon + $ongkir;
                    @endphp

                    @foreach ($products as $product)
                    @php
                    $quantity = $cart[$product->id]['quantity'] ?? 1;
                    $image = $product->images->first();
                    @endphp

                    <div class="product-summary">
                        <div class="product-placeholder">
                            @if ($image)
                            <img
                                src="{{ asset('storage/' . $image->image_path) }}"
                                alt="{{ $product->name }}">
                            @else
                            Produk
                            @endif
                        </div>

                        <div>
                            <strong>{{ $product->name }}</strong>
                            <p>Jumlah: {{ $quantity }}</p>
                            <span>
                                Rp{{ number_format($product->price * $quantity, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    @endforeach

                    <div class="summary-line">
                        <span>Subtotal Produk</span>
                        <strong>Rp{{ number_format($subtotal, 0, ',', '.') }}</strong>
                    </div>

                    <div class="summary-line">
                        <span>Diskon Otomatis</span>
                        <strong style="color: #16a34a;">
                            -Rp{{ number_format($diskon, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="summary-line">
                        <span>Ongkos Kirim</span>
                        <strong>Rp{{ number_format($ongkir, 0, ',', '.') }}</strong>
                    </div>

                    <div class="summary-line total-line">
                        <span>Total Pembayaran</span>
                        <strong>Rp{{ number_format($total, 0, ',', '.') }}</strong>
                    </div>

                    <button type="submit" class="checkout-button">
                        Konfirmasi Pembayaran
                    </button>

                    <p class="simulation-note">
                        Pembayaran ini masih berupa simulasi proyek.
                    </p>

                </div>

            </div>

        </div>
    </form>

</div>

@endsection