@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <h3 class="mb-4 fw-bold text-primary">Manajemen Produk</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 fw-semibold text-dark">Daftar Produk Sembako</h5>
                <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#mcreate">
                    + Tambah Produk
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Gambar</th>
                            <th>Deskripsi</th>
                            <th style="width: 20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>{{ $product->kode_Produk }}</td>
                                <td class="fw-semibold">{{ $product->nama_Produk }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $product->kategori_Produk }}</span>
                                </td>
                                <td class="text-success">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                <td>{{ $product->stok }}</td>
                                <td>
                                    <img src="{{ asset('/storage/public/products/' . $product->gambar) }}"
                                         class="img-fluid rounded" style="width: 80px; height: auto;">
                                </td>
                                <td>{{ Str::limit($product->deskripsi_Produk, 50) }}</td>
                                <td>
                                    <form onsubmit="return confirm('Yakin ingin menghapus produk ini?');"
                                          action="{{ route('produks.destroy', $product->id) }}" method="POST"
                                          class="d-flex justify-content-center flex-wrap gap-2">
                                        <button type="button" class="btn btn-sm btn-info"
                                                data-bs-toggle="modal" data-bs-target="#show-modal-{{ $product->id }}">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-warning"
                                                data-bs-toggle="modal" data-bs-target="#edit-modal-{{ $product->id }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                    @include('admin.produk.edit')
                                    @include('admin.produk.show')
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="alert alert-warning mb-0">Belum ada data produk.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

@include('admin.produk.create')

@if(session('success') || session('error'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: '{{ session("success") ? "success" : "error" }}',
            title: '{{ session("success") ? "BERHASIL" : "GAGAL" }}',
            text: '{{ session("success") ?? session("error") }}',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
@endif
@endsection
