@extends('layouts.app')

@section('content')
    <div class="dashboard-card welcome text-white mb-4 p-3">
        <h2>Halo, {{ auth()->user()->name }} 👋</h2>
        <p>Selamat datang di WARUNG-MADIL. Ayo lanjut belanja dan cek pesananmu!</p>
    </div>

    <div class="container">
        <form method="GET" action="{{ route('pelanggan.home') }}" class="row g-3 mb-4 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Cari nama produk..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-4">
                <select name="kategori" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    <option value="Makanan" {{ request('kategori') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                    <option value="Minuman" {{ request('kategori') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                    <option value="Obat" {{ request('kategori') == 'Obat' ? 'selected' : '' }}>Obat</option>
                    <option value="Bahan Dapur" {{ request('kategori') == 'Bahan Dapur' ? 'selected' : '' }}>Bahan Dapur</option>
                </select>
            </div>

            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    🔍 Cari
                </button>
            </div>
        </form>

        <h4 class="fw-bold mb-4">Produk Kami</h4>
        <div class="row">
            @forelse ($products as $product)
                <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-4">
                    <div class="card h-100 shadow-sm border-0 product-card"
                        data-bs-toggle="modal"
                        data-bs-target="#product-modal-{{ $product->id }}"
                        style="cursor: pointer">

                        <img src="{{ asset('/storage/public/products/' . $product->gambar) }}"
                             alt="{{ $product->nama_Produk }}"
                             class="card-img-top rounded-top"
                             style="object-fit: cover; height: 140px;">

                        <div class="card-body p-2">
                            <h6 class="card-title text-truncate mb-1 fw-semibold" style="font-size: 0.85rem;">
                                {{ $product->nama_Produk }}
                            </h6>
                            <p class="mb-1 text-success fw-bold" style="font-size: 0.8rem;">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </p>
                            <span class="badge bg-light text-dark border" style="font-size: 0.75rem;">
                                Stok: {{ $product->stok }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="product-modal-{{ $product->id }}" tabindex="-1"
                    aria-labelledby="productModalLabel-{{ $product->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content shadow-sm">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title">{{ $product->nama_Produk }}</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body row g-3">
                                <div class="col-md-5">
                                    <img src="{{ asset('/storage/public/products/' . $product->gambar) }}"
                                         class="img-fluid rounded shadow-sm">
                                </div>
                                <div class="col-md-7">
                                    <p><strong>Kategori:</strong> {{ $product->kategori_Produk }}</p>
                                    <p><strong>Harga:</strong> Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                                    <p><strong>Stok:</strong> {{ $product->stok }}</p>
                                    <p class="mt-3">{{ $product->deskripsi_Produk }}</p>

                                    <form action="{{ route('cart.store') }}" method="POST" class="mt-4">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <div class="mb-3">
                                            <label for="quantity" class="form-label">Jumlah</label>
                                            <input type="number" name="quantity" class="form-control"
                                                value="1" min="1" max="{{ $product->stok }}" required>
                                        </div>
                                        @if ($product->stok < 1)
                                            <button class="btn btn-secondary w-100" disabled>Stok Habis</button>
                                        @else
                                            <button type="submit" class="btn btn-success w-100">
                                                <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        Tidak ada produk ditemukan.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center">
            {{ $products->withQueryString()->links() }}
        </div>
    </div>

    <style>
        .dashboard-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .welcome {
            background: linear-gradient(135deg, #5177ff, #4fc3f7);
            color: white;
        }

        .product-card:hover {
            transform: translateY(-2px);
            transition: 0.2s ease;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
    </style>

@endsection
