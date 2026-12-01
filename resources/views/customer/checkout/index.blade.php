@extends('customer.layouts.app')

@section('title', 'Checkout')

@section('content')

<div class="checkout-page">

    <div class="checkout-heading">
        <h1>Checkout</h1>
        <p>Periksa pesanan dan pilih jasa pengirimanmu.</p>
    </div>

    <form action="{{ route('customer.pembayaran') }}" method="POST">
        @csrf

        <div class="checkout-container">

            <div class="checkout-left">

                <div class="checkout-card">
                    <h2>Alamat Pengiriman</h2>

                    <div class="address-box">
                        @if ($alamat)
                        <div>
                            <strong>{{ $alamat->nama_penerima }}</strong>
                            <span>{{ $alamat->telepon_penerima }}</span>
                        </div>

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

                        <a href="{{ route('alamat.index') }}">
                            Tambahkan Alamat
                        </a>
                        @endif
                    </div>
                </div>

                <div class="checkout-card">
                    <h2>Pilih Jasa Pengiriman</h2>

                    <p class="card-description">
                        Pilih ekspedisi dan layanan pengiriman yang tersedia.
                    </p>

                    <div class="shipping-options">
                        @forelse ($ekspedisis as $ekspedisi)
                        <label class="shipping-option">
                            <input
                                type="radio"
                                name="ekspedisi_id"
                                value="{{ $ekspedisi->id }}"
                                required>

                            <div class="shipping-info">
                                <div>
                                    <strong>{{ $ekspedisi->nama_ekspedisi }}</strong>
                                    <span>{{ $ekspedisi->layanan }}</span>
                                </div>

                                <p>
                                    Zona: {{ $ekspedisi->zona }}
                                    | Estimasi: {{ $ekspedisi->estimasi }}
                                </p>
                            </div>

                            <strong class="shipping-price">
                                Rp{{ number_format($ekspedisi->tarif, 0, ',', '.') }}
                            </strong>
                        </label>
                        @empty
                        <p>Belum ada jasa ekspedisi yang tersedia.</p>
                        @endforelse
                    </div>

                    @error('ekspedisi_id')
                    <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="checkout-right">

                <div class="checkout-card order-summary">
                    <h2>Ringkasan Pesanan</h2>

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
                        <span>Ongkos Kirim</span>
                        <strong>Dihitung berikutnya</strong>
                    </div>

                    <div class="summary-line total-line">
                        <span>Total Pembayaran</span>
                        <strong>Dihitung berikutnya</strong>
                    </div>

                    <button
                        type="submit"
                        class="checkout-button"
                        @if ($ekspedisis->isEmpty()) disabled @endif
                        >
                        Lanjut ke Pembayaran
                    </button>

                    <p class="simulation-note">
                        Ongkos kirim dan total pembayaran akan dihitung setelah memilih ekspedisi.
                    </p>
                </div>

            </div>

        </div>
    </form>

</div>

@endsection