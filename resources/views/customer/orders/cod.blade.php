@extends('customer.layouts.app')

@section('title', 'Pesanan COD')

@section('content')

<div class="checkout-page">

    <div class="checkout-heading">
        <h1>Pesanan COD</h1>
        <p>Pesanan kamu sedang dipersiapkan untuk pengiriman.</p>
    </div>

    <div class="checkout-card confirmation-card">

        <div class="confirmation-icon">
            <span>✓</span>
        </div>

        <h2>Pesanan Berhasil Dibuat!</h2>

        <p class="confirmation-description">
            Pesanan kamu sudah dikonfirmasi.
            Silakan lakukan pembayaran ketika barang diterima.
        </p>

        <div class="confirmation-details">

            <div class="summary-line">
                <span>Nomor Pesanan</span>
                <strong>{{ $order->nomor_pesanan }}</strong>
            </div>

            <div class="summary-line">
                <span>Metode Pembayaran</span>
                <strong>Cash on Delivery (COD)</strong>
            </div>

            <div class="summary-line">
                <span>Status Pesanan</span>
                <strong>Siap Diantar</strong>
            </div>

            <div class="summary-line">
                <span>Status Pembayaran</span>
                <strong>Belum Dibayar</strong>
            </div>

            <div class="summary-line total-line">
                <span>Total yang Dibayar</span>
                <strong>
                    Rp{{ number_format($order->total, 0, ',', '.') }}
                </strong>
            </div>

        </div>

        <div class="address-box">
            <strong>Informasi Pengiriman</strong>

            <p>{{ $order->nama_penerima }}</p>
            <p>{{ $order->telepon_penerima }}</p>
            <p>{{ $order->alamat_lengkap }}</p>

            <p>
                Ekspedisi: {{ $order->nama_ekspedisi }}
            </p>
        </div>

        <p class="simulation-note">
            Pembayaran dilakukan setelah pesanan diterima.
            Pesanan ini belum berstatus lunas.
        </p>

        <a href="{{ route('customer.dashboard') }}" class="checkout-button">
            Kembali ke Beranda
        </a>

    </div>

</div>

@endsection
