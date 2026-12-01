@extends('admin.layouts.app')

@section('title', 'Manajemen Brand')
@section('page-heading', 'Manajemen Brand')

@section('content')

<div class="admin-brand-page">

    <div class="admin-brand-header">
        <div>
            <span class="admin-section-label">MANAJEMEN KATALOG</span>
            <h1>Daftar Brand</h1>
            <p>Kelola seluruh brand yang tersedia di ToStore.</p>
        </div>

        <a href="{{ route('brands.create') }}" class="admin-brand-add">
            + Tambah Brand
        </a>
    </div>

    <div class="admin-brand-summary">
        <div>
            <span>Total Brand</span>
            <strong>{{ $brands->total() }}</strong>
        </div>
        <div>
            <span>Halaman</span>
            <strong>{{ $brands->currentPage() }}</strong>
        </div>
    </div>

    <div class="admin-brand-table">

        <div class="admin-brand-table-heading">
            <div>
                <h3>Data Brand</h3>
                <p>Daftar brand yang terdaftar dalam sistem ToStore.</p>
            </div>

            <span class="admin-brand-total">
                {{ $brands->total() }} Brand
            </span>
        </div>

        <div class="admin-brand-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Logo</th>
                        <th>Nama Brand</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($brands as $brand)
                        <tr>
                            <td>{{ $brands->firstItem() + $loop->index }}</td>

                            <td>
                                @if($brand->logo)
                                    <img
                                        src="{{ asset('storage/' . $brand->logo) }}"
                                        alt="{{ $brand->name }}"
                                        class="admin-brand-logo"
                                    >
                                @else
                                    <div class="admin-brand-logo-placeholder">
                                        {{ strtoupper(substr($brand->name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>

                            <td class="admin-brand-name">
                                {{ $brand->name }}
                            </td>

                            <td>{{ $brand->slug }}</td>

                            <td class="admin-brand-description">
                                {{ $brand->description ?: '-' }}
                            </td>

                            <td>
                                @if($brand->is_active)
                                    <span class="admin-brand-status active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="admin-brand-status inactive">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="admin-brand-actions">
                                    <a
                                        href="{{ route('brands.edit', $brand->id) }}"
                                        class="admin-brand-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('brands.destroy', $brand->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus brand ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="admin-brand-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="admin-brand-empty">
                                <h3>Belum Ada Brand</h3>
                                <p>Silakan tambahkan brand pertama kamu.</p>
                                <a href="{{ route('brands.create') }}" class="admin-brand-add">
                                    + Tambah Brand
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-brand-pagination">
            {{ $brands->links() }}
        </div>

    </div>

</div>

@endsection
