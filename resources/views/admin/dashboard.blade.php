
@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

<div class="dashboard-page">

    <div class="dashboard-welcome">
        <div>
            <span class="dashboard-label">OVERVIEW</span>
            <h1>Selamat Datang, Admin!</h1>
            <p>Kelola dan pantau aktivitas toko ToStore melalui dashboard ini.</p>
        </div>
    </div>

    <div class="dashboard-stats">

        <div class="stat-card">
            <div class="stat-info">
                <p>Total Produk</p>
                <h2>{{ $productCount }}</h2>
            </div>
            <div class="stat-icon">P</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <p>Total Kategori</p>
                <h2>{{ $categoryCount }}</h2>
            </div>
            <div class="stat-icon">K</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <p>Total Merek</p>
                <h2>{{ $brandCount }}</h2>
            </div>
            <div class="stat-icon">M</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <p>Produk Aktif</p>
                <h2>{{ $activeProducts }}</h2>
            </div>
            <div class="stat-icon">A</div>
        </div>

    </div>

    <div class="dashboard-table">

        <div class="dashboard-table-header">
            <div>
                <h3>Produk Terbaru</h3>
                <p>Lima produk terakhir yang ditambahkan ke ToStore.</p>
            </div>
            <a href="{{ route('products.index') }}" class="dashboard-view-all">
                Lihat Semua
            </a>
        </div>

        <div class="dashboard-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Merek</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($latestProducts as $product)
                        <tr>
                            <td class="product-name">{{ $product->name }}</td>
                            <td>{{ $product->category?->name ?? '-' }}</td>
                            <td>{{ $product->brand?->name ?? '-' }}</td>
                            <td class="product-price">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="product-status {{ strtolower($product->status) }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-product">
                                Belum ada produk yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
