
@extends('customer.layouts.app')

@section('title', 'Pembayaran')

@section('content')

<div class="checkout-page">

    <div class="checkout-heading">
        <h1>Pembayaran</h1>
        <p>Periksa rincian pesanan dan pilih metode pembayaran.</p>
    </div>

    <form action="{{ route('customer.konfirmasi') }}" method="POST">
        @csrf

        <div class="checkout-container">

            <div class="checkout-left">

                <div class="checkout-card">
                    <h2>Informasi Pengiriman</h2>

                    <div class="address-box">
                        <strong>Naili Samrotul Masroh</strong>
                        <span>0812-3456-7890</span>

                        <p>
                            Jl. Telekomunikasi, Terusan Buahbatu,
                            Kabupaten Bandung, Jawa Barat.
                        </p>

                        <span class="address-label">Alamat Utama</span>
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
                            <input type="radio" name="metode_pembayaran" value="Transfer Bank" required>
                            <div>
                                <strong>Transfer Bank</strong>
                                <p>Melalui transfer rekening bank.</p>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="metode_pembayaran" value="E-Wallet">
                            <div>
                                <strong>E-Wallet</strong>
                                <p>Melalui dompet digital.</p>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="metode_pembayaran" value="COD">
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
                        <strong>Rp{{ number_format($subtotal, 0, ',', '.') }}</strong>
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

                </div>

            </div>

        </div>
    </form>

</div>

@endsection
