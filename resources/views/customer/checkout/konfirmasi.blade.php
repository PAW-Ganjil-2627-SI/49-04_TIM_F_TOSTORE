
@extends('customer.layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@section('content')

<div class="checkout-page">

    <div class="checkout-heading">
        <h1>Konfirmasi Pembayaran</h1>
        <p>Pesanan kamu berhasil diproses dalam simulasi checkout.</p>
    </div>

    <div class="checkout-card confirmation-card">

        <div class="confirmation-icon">
            <span>✓</span>
        </div>

        <h2>Pembayaran Berhasil Dikonfirmasi!</h2>

        <p class="confirmation-description">
            Terima kasih telah berbelanja di ToStore.
            Berikut adalah rincian pesanan kamu.
        </p>

        <div class="confirmation-details">

            <div class="summary-line">
                <span>Produk</span>
                <strong>Wireless Headphone</strong>
            </div>

            <div class="summary-line">
                <span>Jasa Ekspedisi</span>
                <strong>{{ $checkout['namaEkspedisi'] }}</strong>
            </div>

            <div class="summary-line">
                <span>Metode Pembayaran</span>
                <strong>{{ $metodePembayaran }}</strong>
            </div>

            <div class="summary-line">
                <span>Subtotal Produk</span>
                <strong>Rp{{ number_format($checkout['subtotal'], 0, ',', '.') }}</strong>
            </div>

            <div class="summary-line">
                <span>Ongkos Kirim</span>
                <strong>Rp{{ number_format($checkout['ongkir'], 0, ',', '.') }}</strong>
            </div>

            <div class="summary-line total-line">
                <span>Total Pembayaran</span>
                <strong>Rp{{ number_format($checkout['total'], 0, ',', '.') }}</strong>
            </div>

        </div>

        <p class="simulation-note">
            Halaman ini merupakan simulasi konfirmasi pembayaran untuk keperluan proyek.
        </p>

        <a href="{{ route('customer.checkout') }}" class="checkout-button">
            Kembali ke Checkout
        </a>

    </div>

</div>

@endsection
