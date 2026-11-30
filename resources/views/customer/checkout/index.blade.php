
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
                        <div>
                            <strong>Naili Samrotul Masroh</strong>
                            <span>0812-3456-7890</span>
                        </div>

                        <p>
                            Jl. Telekomunikasi, Terusan Buahbatu,
                            Kabupaten Bandung, Jawa Barat.
                        </p>

                        <span class="address-label">Alamat Utama</span>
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
                                    required
                                >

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

                    <div class="product-summary">
                        <div class="product-placeholder">Produk</div>

                        <div>
                            <strong>Wireless Headphone</strong>
                            <p>Jumlah: 1</p>
                            <span>Rp300.000</span>
                        </div>
                    </div>

                    <div class="summary-line">
                        <span>Subtotal Produk</span>
                        <strong>Rp300.000</strong>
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
