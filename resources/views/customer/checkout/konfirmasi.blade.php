@extends('customer.layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@section('content')

<div class="checkout-page">

    <div class="checkout-heading">
        <h1>Konfirmasi Pembayaran</h1>
        <p>Pesanan kamu berhasil dibayar dan dikonfirmasi.</p>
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
                <span>Nomor Pesanan</span>
                <strong>{{ $order->nomor_pesanan }}</strong>
            </div>

            @foreach ($order->items as $item)
            <div class="summary-line">
                <span>{{ $item->nama_produk }} ({{ $item->jumlah }}x)</span>
                <strong>
                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                </strong>
            </div>
            @endforeach

            <div class="summary-line">
                <span>Jasa Ekspedisi</span>
                <strong>{{ $order->nama_ekspedisi }}</strong>
            </div>

            <div class="summary-line">
                <span>Metode Pembayaran</span>
                <strong>{{ $order->metode_pembayaran }}</strong>
            </div>

            <div class="summary-line">
                <span>Status Pembayaran</span>
                <strong>Berhasil Dibayar</strong>
            </div>

            <div class="summary-line">
                <span>Subtotal Produk</span>
                <strong>
                    Rp{{ number_format($order->subtotal, 0, ',', '.') }}
                </strong>
            </div>
            <div class="summary-line">
                <span>Diskon Otomatis</span>
                <strong style="color: #16a34a;">
                    -Rp{{number_format($order->diskon ?? 0, 0, ',', '.') }}
                </strong>
            </div>

            <div class="summary-line">
                <span>Ongkos Kirim</span>
                <strong>
                    Rp{{ number_format($order->ongkir, 0, ',', '.') }}
                </strong>
            </div>

            <div class="summary-line total-line">
                <span>Total Pembayaran</span>
                <strong>
                    Rp{{ number_format($order->total, 0, ',', '.') }}
                </strong>
            </div>

        </div>

        <p class="simulation-note">
            Pembayaran telah diverifikasi oleh sistem ToStore.
        </p>

        <a href="{{ route('customer.dashboard') }}" class="checkout-button">
            Kembali ke Beranda
        </a>

    </div>

</div>

@endsection