@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="fw-bold mb-4">Keranjang Belanja Anda</h4>

    @if ($carts->isEmpty())
        <div class="alert alert-warning text-center">Keranjang Anda kosong.</div>
    @else
        <div class="row">
            <div class="col-md-8">
                <div class="list-group">
                    @php $total = 0; @endphp
                    @foreach ($carts as $cart)
                        @php
                            $subtotal = $cart->product->harga * $cart->quantity;
                            $total += $subtotal;
                        @endphp
                        <div class="list-group-item mb-3 shadow-sm rounded border-0">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center">
                                    <img src="{{ asset('storage/public/products/' . $cart->product->gambar) }}" alt="{{ $cart->product->nama_Produk }}" class="img-fluid rounded" style="height: 70px; object-fit: cover;">
                                </div>
                                <div class="col-md-6">
                                    <h6 class="mb-1">{{ $cart->product->nama_Produk }}</h6>
                                    <small>Harga: Rp {{ number_format($cart->product->harga, 0, ',', '.') }}</small><br>
                                    <small>Jumlah: {{ $cart->quantity }}</small>
                                </div>
                                <div class="col-md-3">
                                    <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                                </div>
                                <div class="col-md-1 text-end">
                                    <form method="POST" action="{{ route('cart.destroy', $cart->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="mb-3">Ringkasan Belanja</h5>
                        <ul class="list-group mb-3">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Total</span>
                                <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                            </li>
                        </ul>
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary mt-3">Lanjut ke Checkout</a>

                    </div>
                </div>
            </div>
        </div>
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
