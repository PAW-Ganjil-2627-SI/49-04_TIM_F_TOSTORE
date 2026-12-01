
@extends('admin.layouts.app')

@section('title', 'Produk')
@section('page-heading', 'Manajemen Produk')

@section('content')

<div class="admin-product-page">

    <div class="admin-product-header">
        <div>
            <span class="admin-section-label">MANAJEMEN KATALOG</span>
            <h1>Daftar Produk</h1>
            <p>Kelola seluruh produk yang tersedia di ToStore.</p>
        </div>

        <a href="{{ route('products.create') }}" class="admin-product-add">
            + Tambah Produk
        </a>
    </div>

    <div class="admin-product-summary">
        <div>
            <span>Total Produk</span>
            <strong>{{ $products->total() }}</strong>
        </div>
        <div>
            <span>Halaman</span>
            <strong>{{ $products->currentPage() }}</strong>
        </div>
    </div>

    <div class="admin-product-table">

        <div class="admin-product-table-heading">
            <div>
                <h3>Data Produk</h3>
                <p>Informasi produk yang terdaftar di toko.</p>
            </div>
        </div>

        <div class="admin-product-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Brand</th>
                        <th>SKU</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $products->firstItem() + $loop->index }}</td>
                            <td class="admin-product-name">{{ $product->name }}</td>
                            <td>{{ $product->category?->name ?? '-' }}</td>
                            <td>{{ $product->brand?->name ?? '-' }}</td>
                            <td>{{ $product->sku }}</td>
                            <td class="admin-product-price">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="admin-product-status {{ strtolower($product->status) }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="admin-product-actions">
                                    <a href="{{ route('products.show', $product->id) }}" class="admin-action-detail">
                                        Detail
                                    </a>

                                    <a href="{{ route('products.edit', $product->id) }}" class="admin-action-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="admin-action-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="admin-product-empty">
                                Belum ada produk yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-product-pagination">
            {{ $products->links() }}
        </div>

    </div>

</div>

@endsection
