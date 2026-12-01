@extends('customer.layouts.app')

@section('title', 'Pembayaran Pesanan')

@section('content')

@php
$deadline = $order->created_at->copy()->addMinutes(10);
$menit = intdiv($sisaDetik, 60);
$detik = $sisaDetik % 60;
@endphp

<div class="checkout-page">

    <div class="checkout-heading">
        <h1>Pembayaran Pesanan</h1>
        <p>Selesaikan pembayaran sebelum batas waktu berakhir.</p>
    </div>

    <div class="checkout-card">

        @if ($order->status_pembayaran === 'kedaluwarsa')

        <div class="confirmation-details" style="text-align: center; padding: 30px 10px;">

            <div class="confirmation-icon">
                <span>!</span>
            </div>

            <h2>Waktu Pembayaran Habis</h2>

            <p class="confirmation-description">
                Batas waktu pembayaran 10 menit telah berakhir.
                Pesanan kamu belum dibayar.
            </p>

            <div class="address-box">
                <strong>Status: Kedaluwarsa</strong>
                <p>Silakan buat pesanan baru jika masih ingin membeli produk ini.</p>
            </div>

            <a href="{{ route('customer.dashboard') }}" class="checkout-button">
                Kembali ke Beranda
            </a>

        </div>

        @else

        <div class="confirmation-details">

            <h2>Menunggu Pembayaran</h2>

            <div class="summary-line">
                <span>Nomor Pesanan</span>
                <strong>{{ $order->nomor_pesanan }}</strong>
            </div>

            <div class="summary-line">
                <span>Metode Pembayaran</span>
                <strong>{{ $order->metode_pembayaran }}</strong>
            </div>

            <div class="summary-line">
                <span>Status Pembayaran</span>
                <strong>Belum Dibayar</strong>
            </div>

            <div class="summary-line total-line">
                <span>Total Pembayaran</span>
                <strong>
                    Rp{{ number_format($order->total, 0, ',', '.') }}
                </strong>
            </div>

        </div>

        <div class="checkout-card">
            <h2>Batas Waktu Pembayaran</h2>

            <p>Selesaikan pembayaran sebelum waktu berikut berakhir.</p>

            <div style="font-size: 42px; font-weight: 700; color: #287bb8; text-align: center; padding: 20px;">
                {{ sprintf('%02d:%02d', $menit, $detik) }}
            </div>

            <p style="text-align: center;">
                Sisa waktu pembayaran
            </p>

            <p style="text-align: center;">
                Batas pembayaran: {{ $deadline->format('d/m/Y H:i:s') }}
            </p>
        </div>

        <div class="checkout-card">
            <h2>Instruksi Pembayaran</h2>

            @if ($order->metode_pembayaran === 'Transfer Bank')

            <div class="address-box">
                <strong>Bank BCA (Simulasi)</strong>
                <p>Nomor Rekening: 1234567890</p>
                <p>Atas Nama: ToStore</p>
            </div>

            <p>Transfer sesuai jumlah pembayaran berikut:</p>

            <h2 style="color: #287bb8;">
                Rp{{ number_format($order->total, 0, ',', '.') }}
            </h2>

            @elseif ($order->metode_pembayaran === 'E-Wallet')

            <div class="address-box">
                <strong>E-Wallet ToStore (Simulasi)</strong>
                <p>Nomor Tujuan: 081234567890</p>
                <p>Atas Nama: ToStore</p>
            </div>

            <p>Bayarkan sesuai jumlah berikut:</p>

            <h2 style="color: #287bb8;">
                Rp{{ number_format($order->total, 0, ',', '.') }}
            </h2>

            @endif

            <form action="{{ route('customer.pesanan.menunggu', $order->id) }}" method="GET">
                <button type="submit" class="checkout-button">
                    Cek Status Pembayaran
                </button>
            </form>

            <form action="{{ route('customer.pesanan.simulasi', $order->id) }}" method="POST">
                @csrf
                <button type="submit" class="checkout-button" style="margin-top: 12px;">
                    Simulasikan Pembayaran Berhasil
                </button>
            </form>

        </div>

        @endif

    </div>

</div>

@endsection