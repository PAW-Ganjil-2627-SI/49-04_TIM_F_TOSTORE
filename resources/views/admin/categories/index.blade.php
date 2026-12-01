
@extends('admin.layouts.app')

@section('title', 'Kategori')
@section('page-heading', 'Manajemen Kategori')

@section('content')

<div class="admin-category-page">

    <div class="admin-category-header">
        <div>
            <span class="admin-section-label">MANAJEMEN KATALOG</span>
            <h1>Kategori Produk</h1>
            <p>Kelola pengelompokan produk yang tersedia di ToStore.</p>
        </div>

        <a href="{{ route('categories.create') }}" class="admin-category-add">
            + Tambah Kategori
        </a>
    </div>

    <div class="admin-category-summary">
        <div>
            <span>Total Kategori</span>
            <strong>{{ $categories->total() }}</strong>
        </div>
        <div>
            <span>Halaman</span>
            <strong>{{ $categories->currentPage() }}</strong>
        </div>
    </div>

    <div class="admin-category-table">

        <div class="admin-category-table-heading">
            <div>
                <h3>Data Kategori</h3>
                <p>Daftar kategori produk yang terdaftar di ToStore.</p>
            </div>
        </div>

        <div class="admin-category-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $categories->firstItem() + $loop->index }}</td>
                            <td class="admin-category-name">{{ $category->name }}</td>
                            <td>{{ $category->description ?: '-' }}</td>
                            <td>
                                @if($category->is_active)
                                    <span class="admin-category-status active">Aktif</span>
                                @else
                                    <span class="admin-category-status inactive">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="admin-category-actions">
                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="admin-category-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('categories.destroy', $category) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="admin-category-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="admin-category-empty">
                                Belum ada kategori yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-category-pagination">
            {{ $categories->links() }}
        </div>

    </div>

</div>

@endsection
