@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="fw-bold mb-4 ">Checkout</h4>

    @if ($carts->isEmpty())
        <div class="alert alert-warning text-center ">
            Keranjang Anda kosong. Silakan tambahkan produk terlebih dahulu.
        </div>
    @else
    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-primary text-white fw-bold">
                        Informasi Pengiriman
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Contoh: Ahmad Ramadhan" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat" rows="3" class="form-control" placeholder="Contoh: Jl. Merdeka No. 99, Jakarta" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="telepon" class="form-label">No. Telepon Aktif</label>
                            <input type="text" name="telepon" class="form-control" placeholder="Contoh: 08123456789" required>
                        </div>
                        <div class="mb-3">
                            <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                            <select name="method_bayar" class="form-select" required>
                                <option value="COD">Cash on Delivery</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm h-100 d-flex flex-column">
                    <div class="card-header bg-primary text-white fw-bold">
                        Ringkasan Belanja
                    </div>
                    <div class="card-body p-0 flex-grow-1">
                        <table class="table table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach ($carts as $cart)
                                    @php
                                        $subtotal = $cart->product->harga * $cart->quantity;
                                        $total += $subtotal;
                                    @endphp
                                    <tr>
                                        <td>{{ $cart->product->nama_Produk }}</td>
                                        <td>{{ $cart->quantity }}</td>
                                        <td>Rp {{ number_format($cart->product->harga, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                                <tr class="table-light fw-bold">
                                    <td colspan="3" class="text-end">Total</td>
                                    <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-cart-check"></i> Proses Checkout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    @endif
</div>
@if(session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
@endif
@if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session("error") }}',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
@endif
@endsection
